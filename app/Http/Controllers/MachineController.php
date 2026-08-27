<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Machine;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class MachineController extends Controller implements HasMiddleware
{
    use \App\Traits\HandlesDataTables;

    public static function middleware(): array
    {
        return [
            new Middleware('can:machine_viewAny', only: ['index', 'show']),
            new Middleware('can:machine_create', only: ['create', 'store']),
            new Middleware('can:machine_edit', only: ['edit', 'update']),
            new Middleware('can:machine_delete', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        $query = Machine::query();

        // Export column map
        $exportColumns = [
            'id' => 'ID',
            'machine_name' => 'Machine Name',
            'mac_address' => 'MAC Address',
            'ip_address' => 'IP Address',
            'subnet_mask' => 'Subnet Mask',
            'broadcast_address' => 'Broadcast Address',
            'status' => 'Status',
        ];

        // Server-Side Export requests
        if ($request->input('action') === 'export_csv') {
            return $this->exportToCsv($request, $query, $exportColumns, 'machines_export.csv');
        }
        if ($request->input('action') === 'export_excel') {
            return $this->exportToExcel($request, $query, $exportColumns, null, 'machines_export.xlsx');
        }
        if ($request->input('action') === 'export_pdf') {
            return $this->exportToPdf($request, $query, $exportColumns, 'machines_export.pdf');
        }

        if ($request->ajax() && $request->has('draw')) {
            return $this->dataTableResponse($request, $query, [
                1 => 'machine_name',
                2 => 'ip_address',
                3 => 'status',
            ]);
        }

        return view('machines.index');
    }

    public function create()
    {
        return view('machines.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'machine_name' => 'required|string|max:255',
            'mac_address' => ['required', 'string', 'max:255', 'regex:/^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$/i'],
            'ip_address' => 'required|ip',
            'subnet_mask' => 'required|ip',
            'broadcast_address' => 'required|ip',
        ], [
            'machine_name.required' => 'The machine name is required.',
            'mac_address.required' => 'The MAC address is required.',
            'mac_address.regex' => 'The MAC address format is invalid (e.g. 00:1A:2B:3C:4D:5E or 00-1A-2B-3C-4D-5E).',
            'ip_address.required' => 'The IP address is required.',
            'ip_address.ip' => 'Please provide a valid IPv4 address.',
            'subnet_mask.required' => 'The subnet mask is required.',
            'subnet_mask.ip' => 'Please provide a valid subnet mask (e.g. 255.255.255.0).',
            'broadcast_address.required' => 'The broadcast address is required.',
            'broadcast_address.ip' => 'Please provide a valid broadcast address (e.g. 192.168.1.255).',
        ]);

        Machine::create($validated);

        return redirect()->route('machines.index')->with('success', 'Machine added successfully.');
    }

    public function show(Machine $machine)
    {
        return view('machines.show', compact('machine'));
    }

    public function edit(Machine $machine)
    {
        return view('machines.edit', compact('machine'));
    }

    public function update(Request $request, Machine $machine)
    {
        $validated = $request->validate([
            'machine_name' => 'required|string|max:255',
            'mac_address' => ['required', 'string', 'max:255', 'regex:/^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$/i'],
            'ip_address' => 'required|ip',
            'subnet_mask' => 'required|ip',
            'broadcast_address' => 'required|ip',
        ], [
            'machine_name.required' => 'The machine name is required.',
            'mac_address.required' => 'The MAC address is required.',
            'mac_address.regex' => 'The MAC address format is invalid (e.g. 00:1A:2B:3C:4D:5E or 00-1A-2B-3C-4D-5E).',
            'ip_address.required' => 'The IP address is required.',
            'ip_address.ip' => 'Please provide a valid IPv4 address.',
            'subnet_mask.required' => 'The subnet mask is required.',
            'subnet_mask.ip' => 'Please provide a valid subnet mask (e.g. 255.255.255.0).',
            'broadcast_address.required' => 'The broadcast address is required.',
            'broadcast_address.ip' => 'Please provide a valid broadcast address (e.g. 192.168.1.255).',
        ]);

        $machine->update($validated);

        return redirect()->route('machines.index')->with('success', 'Machine updated successfully.');
    }

    public function destroy(Machine $machine)
    {
        $machine->delete();
        return redirect()->route('machines.index')->with('success', 'Machine deleted successfully.');
    }

    public function wake($id)
    {
        $machine = Machine::findOrFail($id);

        $mac = str_replace([':', '-'], '', $machine->mac_address);
        if (strlen($mac) !== 12 || !ctype_xdigit($mac)) {
            return redirect()->back()->with('error', 'Invalid MAC address format.');
        }

        $hwaddr = pack('H*', $mac);
        $magicPacket = str_repeat(chr(0xff), 6) . str_repeat($hwaddr, 16);

        $socket = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
        if ($socket) {
            socket_set_option($socket, SOL_SOCKET, SO_BROADCAST, 1);

            $targets = array_unique(array_filter([
                $machine->broadcast_address,
                $machine->ip_address,
                '255.255.255.255'
            ]));

            $ports = [7, 9];

            foreach ($targets as $target) {
                foreach ($ports as $port) {
                    @socket_sendto($socket, $magicPacket, strlen($magicPacket), 0, $target, $port);
                }
            }

            socket_close($socket);

            // WSL/Windows Fallback using PowerShell (since WSL drops UDP broadcasts to physical network)
            if (str_contains(php_uname('r'), 'microsoft') || str_contains(php_uname('s'), 'Windows')) {
                $psCommand = <<<'PS'
$mac = "MAC_PLACEHOLDER";
$macArray = $mac -split '(..)' | Where-Object { $_ }
$magicPacket = [byte[]](@(0xFF)*6 + ($macArray | ForEach-Object { [convert]::ToByte($_, 16) }) * 16)

# Get all active IP configs
$configs = Get-WmiObject Win32_NetworkAdapterConfiguration | Where-Object { $_.IPEnabled -eq $true }
foreach ($config in $configs) {
    try {
        $ipBytes = [System.Net.IPAddress]::Parse($config.IPAddress[0]).GetAddressBytes()
        $maskBytes = [System.Net.IPAddress]::Parse($config.IPSubnet[0]).GetAddressBytes()
        $bcastBytes = new-object byte[] 4
        for($i=0; $i -lt 4; $i++) {
            $bcastBytes[$i] = $ipBytes[$i] -bor (-bnot $maskBytes[$i] -band 255)
        }
        $bcastIp = [System.Net.IPAddress]::new($bcastBytes)

        $endpoint = New-Object System.Net.IPEndPoint([System.Net.IPAddress]::Parse($config.IPAddress[0]), 0)
        $udpClient = New-Object System.Net.Sockets.UdpClient($endpoint)
        $udpClient.EnableBroadcast = $true
        
        # Send to calculated Subnet Broadcast (Crucial for multi-homed Windows routing)
        $target = New-Object System.Net.IPEndPoint($bcastIp, 9)
        $udpClient.Send($magicPacket, $magicPacket.Length, $target) | Out-Null
        
        # Also send to global broadcast just in case
        $targetGlobal = New-Object System.Net.IPEndPoint([System.Net.IPAddress]::Broadcast, 9)
        $udpClient.Send($magicPacket, $magicPacket.Length, $targetGlobal) | Out-Null
        
        $udpClient.Close()
    } catch {}
}
PS;
                $psCommand = str_replace('MAC_PLACEHOLDER', $mac, $psCommand);
                $encodedCmd = base64_encode(mb_convert_encoding($psCommand, 'UTF-16LE', 'UTF-8'));
                $psExe = str_contains(php_uname('r'), 'microsoft') ? 'powershell.exe' : 'powershell';
                exec("$psExe -ExecutionPolicy Bypass -NoProfile -EncodedCommand " . escapeshellarg($encodedCmd));
            }

            return redirect()->back()->with('success', 'Wake-on-LAN magic packet sent to ' . $machine->machine_name);
        }

        return redirect()->back()->with('error', 'Failed to create UDP socket for Wake-on-LAN.');
    }

    public function restart($id)
    {
        $machine = Machine::findOrFail($id);
        if (!$machine->is_agent_connected) {
            return redirect()->back()->with('error', 'Cannot send restart command. Agent is disconnected.');
        }
        $machine->commands()->create([
            'command' => 'restart'
        ]);
        return redirect()->back()->with('success', 'Restart command queued for ' . $machine->machine_name);
    }

    public function shutdown($id)
    {
        $machine = Machine::findOrFail($id);
        if (!$machine->is_agent_connected) {
            return redirect()->back()->with('error', 'Cannot send shutdown command. Agent is disconnected.');
        }
        $machine->commands()->create([
            'command' => 'shutdown'
        ]);
        return redirect()->back()->with('success', 'Shutdown command queued for ' . $machine->machine_name);
    }

    public function requestScreenshot($id)
    {
        $machine = Machine::findOrFail($id);
        if (!$machine->is_agent_connected) {
            return response()->json(['error' => 'Agent is disconnected'], 400);
        }

        $command = $machine->commands()->create([
            'command' => 'screenshot',
            'status' => 'pending'
        ]);

        return response()->json(['success' => true, 'command_id' => $command->id]);
    }

    public function getLatestScreenshot(Request $request, $id)
    {
        $machine = Machine::findOrFail($id);
        
        $query = $machine->commands()
            ->where('command', 'screenshot')
            ->whereIn('status', ['executed', 'failed']);
            
        if ($request->has('after')) {
            // Only get screenshots taken after the requested time
            $query->where('updated_at', '>=', \Carbon\Carbon::createFromTimestampMs($request->input('after')));
        }
            
        $latestCommand = $query->latest()->first();

        if ($latestCommand) {
            if ($latestCommand->status === 'failed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Agent Error: ' . $latestCommand->output
                ], 400); // Bad request / Error
            }
            
            if (!empty($latestCommand->output)) {
                return response()->json([
                    'success' => true,
                    'image' => $latestCommand->output,
                    'timestamp' => $latestCommand->updated_at->diffForHumans()
                ]);
            }
        }

        return response()->json(['success' => false, 'message' => 'No screenshot available yet.']);
    }
}
