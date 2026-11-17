<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Str;
use ZipArchive;
use App\Models\Machine;

class AgentController extends Controller
{
    public function download()
    {
        // Generate a registration token
        $registrationToken = Str::uuid()->toString();

        $serverUrl = env('AGENT_BACKEND_URL');
        if (!$serverUrl) {
            $serverUrl = url('/');
            $host = request()->getHost();
            if ($host === '127.0.0.1' || $host === 'localhost') {
                if (str_contains(php_uname('r'), 'microsoft')) {
                    // WSL detected, use routing table to find the primary active Windows Host IP
                    $psCommand = '$route = Get-NetRoute -DestinationPrefix "0.0.0.0/0" | Sort-Object RouteMetric | Select-Object -First 1; if ($route) { (Get-NetIPAddress -InterfaceIndex $route.InterfaceIndex -AddressFamily IPv4).IPAddress }';
                    $serverIp = trim(shell_exec("powershell.exe -Command '$psCommand'") ?? '');
                } else {
                    // Standard Linux environment
                    $serverIp = trim(shell_exec("hostname -I | awk '{print $1}'") ?? '');
                }

                if ($serverIp) {
                    $port = request()->getPort();
                    $serverUrl = "http://{$serverIp}:{$port}";
                }
            }
        }

        $configData = json_encode([
            'BackendUrl' => $serverUrl,
            'AgentSharedKey' => $registrationToken,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        $ps1Script = <<<POWERSHELL
param (
    [string]\$ServerUrl = "$serverUrl",
    [string]\$ApiToken = "$registrationToken"
)

# Read from config.json if present
\$configPath = Join-Path \$PSScriptRoot "config.json"
if (Test-Path \$configPath) {
    try {
        \$json = Get-Content -Raw -Path \$configPath | ConvertFrom-Json
        if (\$json.BackendUrl) { \$ServerUrl = \$json.BackendUrl }
        if (\$json.AgentSharedKey) { \$ApiToken = \$json.AgentSharedKey }
    } catch {}
}

[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12 -bor [Net.SecurityProtocolType]::Tls11 -bor [Net.SecurityProtocolType]::Tls

\$HeartbeatInterval = 10 # seconds

if (-not \$ServerUrl.EndsWith("/")) {
    \$ServerUrl += "/"
}

# Get active MAC address
\$macAddress = (Get-NetAdapter | Where-Object { \$_.Status -eq 'Up' -and \$_.MacAddress } | Select-Object -First 1).MacAddress
if (-not \$macAddress) {
    \$macAddress = (Get-WmiObject Win32_NetworkAdapterConfiguration | Where-Object { \$_.IPEnabled -eq \$true } | Select-Object -First 1).MACAddress
}

# Make ApiToken uniquely tied to this machine's MAC address to prevent DB unique constraint violations
\$ApiToken = \$ApiToken + "-" + (\$macAddress -replace '[:-]','')

# Get active IP address
\$ipAddress = (Get-NetIPAddress -AddressFamily IPv4 | Where-Object { \$_.InterfaceAlias -notmatch 'Loopback' } | Select-Object -First 1).IPAddress

\$registered = \$false

while (\$true) {
    try {
        \$headers = @{
            "Authorization"              = "Bearer \$ApiToken"
            "Accept"                     = "application/json"
            "ngrok-skip-browser-warning" = "69420"
            "User-Agent"                 = "NodePilot-Agent/1.0"
        }

        if (-not \$registered) {
            \$registerUrl = \$ServerUrl + "api/agent/register"
            \$regBody = @{
                mac_address = \$macAddress
                api_token = \$ApiToken
                ip_address = \$ipAddress
            } | ConvertTo-Json
            
            \$regResponse = Invoke-RestMethod -Uri \$registerUrl -Method Post -Headers \$headers -Body \$regBody -ContentType "application/json" -ErrorAction Stop
            \$registered = \$true
            Write-Host "Registered successfully as: \$(\$regResponse.machine_name)"
        }

        \$heartbeatUrl = \$ServerUrl + "api/agent/heartbeat"
        \$heartbeatBody = @{ ip_address = \$ipAddress } | ConvertTo-Json
        Invoke-RestMethod -Uri \$heartbeatUrl -Method Post -Headers \$headers -Body \$heartbeatBody -ContentType "application/json" -ErrorAction Stop | Out-Null

        \$commandsUrl = \$ServerUrl + "api/agent/commands"
        \$cmdResponse = Invoke-RestMethod -Uri \$commandsUrl -Method Get -Headers \$headers -ErrorAction Stop

        if (\$cmdResponse.command) {
            \$commandToRun = \$cmdResponse.command
            \$commandId = \$cmdResponse.command_id

            \$output = ""
            \$status = "executed"
            
            try {
                if (\$commandToRun -eq "restart") {
                    \$output = "Restarting computer..."
                    Restart-Computer -Force
                } elseif (\$commandToRun -eq "shutdown") {
                    \$output = "Shutting down computer..."
                    Stop-Computer -Force
                } elseif (\$commandToRun -eq "screenshot") {
                    try {
                        Add-Type -AssemblyName System.Windows.Forms, System.Drawing
                        \$screen = [System.Windows.Forms.Screen]::PrimaryScreen
                        \$bounds = \$screen.Bounds
                        \$bitmap = New-Object System.Drawing.Bitmap(\$bounds.Width, \$bounds.Height)
                        \$graphics = [System.Drawing.Graphics]::FromImage(\$bitmap)
                        \$graphics.CopyFromScreen(\$bounds.X, \$bounds.Y, 0, 0, \$bitmap.Size)
                        \$memoryStream = New-Object System.IO.MemoryStream
                        \$bitmap.Save(\$memoryStream, [System.Drawing.Imaging.ImageFormat]::Jpeg)
                        \$output = [Convert]::ToBase64String(\$memoryStream.ToArray())
                        \$graphics.Dispose()
                        \$bitmap.Dispose()
                        \$memoryStream.Dispose()
                    } catch {
                        \$status = "failed"
                        \$output = \$_.Exception.Message
                    }
                } else {
                    \$output = "Unknown command: \$commandToRun"
                    \$status = "failed"
                }
            } catch {
                \$status = "failed"
                \$output = \$_.Exception.Message
            }

            \$resultUrl = \$ServerUrl + "api/agent/commands/\$commandId/result"
            \$body = @{
                status = \$status
                output = \$output
            } | ConvertTo-Json

            Invoke-RestMethod -Uri \$resultUrl -Method Post -Headers \$headers -Body \$body -ContentType "application/json" -ErrorAction SilentlyContinue | Out-Null
        }
    } catch {
        \$logMsg = "\$(Get-Date -Format 'yyyy-MM-dd HH:mm:ss') ERROR: \$(\$_.Exception.Message)"
        Add-Content -Path (Join-Path \$PSScriptRoot "agent.log") -Value \$logMsg -ErrorAction SilentlyContinue
        Write-Host \$logMsg
    }

    Start-Sleep -Seconds \$HeartbeatInterval
}
POWERSHELL;

        $installPs1 = <<<PS1
\$ScriptPath = Join-Path \$PSScriptRoot "agent.ps1"
Unblock-File -Path \$ScriptPath -ErrorAction SilentlyContinue

Write-Host "Registering Scheduled Task for Current User..."
\$currentUser = [System.Security.Principal.WindowsIdentity]::GetCurrent().Name
\$Action = New-ScheduledTaskAction -Execute 'powershell.exe' -Argument "-ExecutionPolicy Bypass -WindowStyle Hidden -File `"\$ScriptPath`""
\$Trigger = New-ScheduledTaskTrigger -AtLogon
Register-ScheduledTask -TaskName 'NodePilotAgent' -Trigger \$Trigger -User \$currentUser -Action \$Action -RunLevel Highest -Force

Write-Host "Configuring system for Wake-on-LAN..."
Set-ItemProperty -Path "HKLM:\SYSTEM\CurrentControlSet\Control\Session Manager\Power" -Name HiberbootEnabled -Value 0 -ErrorAction SilentlyContinue
Enable-NetAdapterPowerManagement -Name "*" -WakeOnMagicPacket Enabled -ErrorAction SilentlyContinue
Set-NetAdapterAdvancedProperty -Name "*" -DisplayName "Energy Efficient Ethernet" -DisplayValue "Disabled" -ErrorAction SilentlyContinue
Set-NetAdapterAdvancedProperty -Name "*" -DisplayName "Green Ethernet" -DisplayValue "Disabled" -ErrorAction SilentlyContinue
Set-NetAdapterAdvancedProperty -Name "*" -DisplayName "Wake on Magic Packet" -DisplayValue "Enabled" -ErrorAction SilentlyContinue
Set-NetAdapterAdvancedProperty -Name "*" -DisplayName "Wake on pattern match" -DisplayValue "Enabled" -ErrorAction SilentlyContinue

try {
    \$vendor = (Get-WmiObject -Class Win32_ComputerSystem).Manufacturer
    if (\$vendor -match "Dell") {
        Write-Host "Dell system detected. Attempting to enable Wake on LAN in BIOS via WMI..."
        \$bios = Get-WmiObject -Namespace root\dcim\sysman\bios -Class DCIM_BIOSService -ErrorAction Stop
        \$inParams = \$bios.GetMethodParameters("SetBIOSAttributes")
        \$inParams["AttributeName"] = @("WakeOnLAN")
        \$inParams["AttributeValue"] = @("LanOnly")
        \$bios.InvokeMethod("SetBIOSAttributes", \$inParams, \$null) | Out-Null
        Write-Host "Dell BIOS WOL command sent successfully."
    } elseif (\$vendor -match "HP") {
        Write-Host "HP system detected. Attempting to enable Wake on LAN in BIOS via WMI..."
        \$bios = Get-WmiObject -Namespace root\hp\instrumentedBIOS -Class hp_biosSettingInterface -ErrorAction Stop
        \$bios.SetBIOSSetting("Wake On LAN", "Enable") | Out-Null
        Write-Host "HP BIOS WOL command sent successfully."
    } elseif (\$vendor -match "Lenovo") {
        Write-Host "Lenovo system detected. Attempting to enable Wake on LAN in BIOS via WMI..."
        \$bios = Get-WmiObject -Namespace root\wmi -Class Lenovo_SetBiosSetting -ErrorAction Stop
        \$bios.SetBiosSetting("WakeOnLAN,Enable") | Out-Null
        \$save = Get-WmiObject -Namespace root\wmi -Class Lenovo_SaveBiosSettings -ErrorAction Stop
        \$save.SaveBiosSettings("") | Out-Null
        Write-Host "Lenovo BIOS WOL command sent successfully."
    }
} catch {
    Write-Host "WMI BIOS control not available or failed for this system."
}

Write-Host "Starting Agent Service..."
Start-ScheduledTask -TaskName 'NodePilotAgent' -ErrorAction SilentlyContinue
Start-Process -FilePath "powershell.exe" -ArgumentList "-ExecutionPolicy Bypass -WindowStyle Hidden -File `"\$ScriptPath`"" -WindowStyle Hidden
Write-Host "Agent installed and running in background successfully!"
PS1;

        $installBat = <<<BATCH
@echo off
net session >nul 2>&1
if %errorLevel% == 0 (
    goto :admin
) else (
    echo Requesting Administrative Privileges...
    powershell -Command "Start-Process '%~f0' -Verb RunAs"
    exit /b
)
:admin
echo Installing NodePilot Agent Service...
powershell -ExecutionPolicy Bypass -File "%~dp0install.ps1"
pause
BATCH;

        $testBat = <<<BATCH
@echo off
echo Running NodePilot Agent in Test Mode...
powershell -ExecutionPolicy Bypass -File "%~dp0agent.ps1"
pause
BATCH;

        $uninstallBat = <<<BATCH
@echo off
net session >nul 2>&1
if %errorLevel% == 0 (
    goto :admin
) else (
    echo Requesting Administrative Privileges...
    powershell -Command "Start-Process '%~f0' -Verb RunAs"
    exit /b
)
:admin
echo Uninstalling NodePilot Agent Service...
powershell -Command "Stop-ScheduledTask -TaskName 'NodePilotAgent' -ErrorAction SilentlyContinue; Unregister-ScheduledTask -TaskName 'NodePilotAgent' -Confirm:\$false -ErrorAction SilentlyContinue; Get-WmiObject Win32_Process | Where-Object { \$_.CommandLine -like '*agent.ps1*' } | ForEach-Object { Stop-Process -Id \$_.ProcessId -Force -ErrorAction SilentlyContinue }; Write-Host 'Agent uninstalled and stopped successfully.'"
pause
BATCH;

        $zipPath = storage_path('app/client-service-' . time() . '.zip');
        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            $zip->addFromString('config.json', $configData);
            $zip->addFromString('agent.ps1', $ps1Script);
            $zip->addFromString('install.ps1', $installPs1);
            $zip->addFromString('install.bat', $installBat);
            $zip->addFromString('test_agent.bat', $testBat);
            $zip->addFromString('uninstall.bat', $uninstallBat);
            $zip->addFromString('README.txt', "1. Edit config.json to change BackendUrl if needed.\n2. Run install.bat as Administrator to install.\n3. Run test_agent.bat for live console output.");
            $zip->close();
        }

        return response()->download($zipPath, 'client-service.zip')->deleteFileAfterSend(true);
    }
}
