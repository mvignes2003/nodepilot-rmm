<?php

namespace App\Http\Controllers;

use App\Models\Cluster;
use App\Models\Machine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ClusterController extends Controller implements HasMiddleware
{
    use \App\Traits\HandlesDataTables;

    public static function middleware(): array
    {
        return [
            new Middleware('can:cluster_viewAny', only: ['index', 'show']),
            new Middleware('can:cluster_create', only: ['create', 'store']),
            new Middleware('can:cluster_edit', only: ['edit', 'update']),
            new Middleware('can:cluster_delete', only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        $query = Cluster::with('machines');

        $exportColumns = [
            'id' => 'ID',
            'name' => 'Cluster Name',
            'description' => 'Description',
            'machines.machine_name' => 'Assigned Machines',
        ];

        // Server-Side Export requests
        if ($request->input('action') === 'export_csv') {
            return $this->exportToCsv($request, $query, $exportColumns, 'clusters_export.csv');
        }
        if ($request->input('action') === 'export_excel') {
            return $this->exportToExcel($request, $query, $exportColumns, null, 'clusters_export.xlsx');
        }
        if ($request->input('action') === 'export_pdf') {
            return $this->exportToPdf($request, $query, $exportColumns, 'clusters_export.pdf');
        }

        $clusters = Cluster::with('machines')->latest()->get();
        $machines = Machine::all();

        return view('clusters.index', compact('clusters', 'machines'));
    }

    public function create()
    {
        $machines = Machine::all();
        return view('clusters.create', compact('machines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:clusters,name',
            'description' => 'nullable|string|max:1000',
            'machine_ids' => 'nullable|array',
            'machine_ids.*' => 'exists:machines,id',
        ], [
            'name.required' => 'The cluster group name is required.',
            'name.unique' => 'A cluster group with this name already exists.',
            'name.max' => 'The cluster name cannot exceed 255 characters.',
            'description.max' => 'The description cannot exceed 1000 characters.',
            'machine_ids.array' => 'Selected machines must be provided as a list.',
            'machine_ids.*.exists' => 'One or more selected machines do not exist in the system.',
        ]);

        $cluster = Cluster::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'created_by' => Auth::id(),
        ]);

        if (!empty($validated['machine_ids'])) {
            $cluster->machines()->sync($validated['machine_ids']);
        }

        return redirect()->route('clusters.index')->with('success', 'Cluster "' . $cluster->name . '" created successfully.');
    }

    public function show($id)
    {
        $cluster = Cluster::with('machines')->findOrFail($id);
        
        if (request()->wantsJson()) {
            return response()->json($cluster);
        }

        return view('clusters.show', compact('cluster'));
    }

    public function edit($id)
    {
        $cluster = Cluster::with('machines')->findOrFail($id);
        $machines = Machine::all();

        return view('clusters.edit', compact('cluster', 'machines'));
    }

    public function update(Request $request, $id)
    {
        $cluster = Cluster::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:clusters,name,' . $cluster->id,
            'description' => 'nullable|string|max:1000',
            'machine_ids' => 'nullable|array',
            'machine_ids.*' => 'exists:machines,id',
        ], [
            'name.required' => 'The cluster group name is required.',
            'name.unique' => 'A cluster group with this name already exists.',
            'name.max' => 'The cluster name cannot exceed 255 characters.',
            'description.max' => 'The description cannot exceed 1000 characters.',
            'machine_ids.array' => 'Selected machines must be provided as a list.',
            'machine_ids.*.exists' => 'One or more selected machines do not exist in the system.',
        ]);

        $cluster->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        $cluster->machines()->sync($validated['machine_ids'] ?? []);

        return redirect()->route('clusters.index')->with('success', 'Cluster "' . $cluster->name . '" updated successfully.');
    }

    public function destroy($id)
    {
        $cluster = Cluster::findOrFail($id);
        $name = $cluster->name;
        $cluster->delete();

        return redirect()->route('clusters.index')->with('success', 'Cluster "' . $name . '" deleted successfully.');
    }

    public function wake($id)
    {
        $cluster = Cluster::with('machines')->findOrFail($id);

        if ($cluster->machines->isEmpty()) {
            return redirect()->back()->with('error', 'Cannot send Wake command. Cluster "' . $cluster->name . '" has no machines assigned.');
        }

        $sentCount = 0;
        $failedCount = 0;

        foreach ($cluster->machines as $machine) {
            if ($this->sendWakeOnLan($machine)) {
                $sentCount++;
            } else {
                $failedCount++;
            }
        }

        if ($sentCount === 0) {
            return redirect()->back()->with('error', 'Failed to send Wake packets. None of the machines in cluster "' . $cluster->name . '" have a valid MAC address.');
        }

        $message = "Wake-on-LAN packets sent to {$sentCount} machine(s) in cluster {$cluster->name}.";
        if ($failedCount > 0) {
            $message .= " ({$failedCount} skipped due to invalid MAC address format).";
        }

        return redirect()->back()->with('success', $message);
    }

    public function restart($id)
    {
        $cluster = Cluster::with('machines')->findOrFail($id);

        if ($cluster->machines->isEmpty()) {
            return redirect()->back()->with('error', 'Cannot restart machines. Cluster "' . $cluster->name . '" has no machines assigned.');
        }

        $queuedCount = 0;
        $skippedCount = 0;

        foreach ($cluster->machines as $machine) {
            if ($machine->is_agent_connected) {
                $machine->commands()->create([
                    'command' => 'restart'
                ]);
                $queuedCount++;
            } else {
                $skippedCount++;
            }
        }

        if ($queuedCount === 0) {
            return redirect()->back()->with('error', 'Cannot restart machines. None of the machines in cluster "' . $cluster->name . '" have an active connected agent.');
        }

        $message = "Restart command queued for {$queuedCount} connected machine(s) in cluster {$cluster->name}.";
        if ($skippedCount > 0) {
            $message .= " ({$skippedCount} machine(s) skipped because Agent is disconnected).";
        }

        return redirect()->back()->with('success', $message);
    }

    public function shutdown($id)
    {
        $cluster = Cluster::with('machines')->findOrFail($id);

        if ($cluster->machines->isEmpty()) {
            return redirect()->back()->with('error', 'Cannot shutdown machines. Cluster "' . $cluster->name . '" has no machines assigned.');
        }

        $queuedCount = 0;
        $skippedCount = 0;

        foreach ($cluster->machines as $machine) {
            if ($machine->is_agent_connected) {
                $machine->commands()->create([
                    'command' => 'shutdown'
                ]);
                $queuedCount++;
            } else {
                $skippedCount++;
            }
        }

        if ($queuedCount === 0) {
            return redirect()->back()->with('error', 'Cannot shutdown machines. None of the machines in cluster "' . $cluster->name . '" have an active connected agent.');
        }

        $message = "Shutdown command queued for {$queuedCount} connected machine(s) in cluster {$cluster->name}.";
        if ($skippedCount > 0) {
            $message .= " ({$skippedCount} machine(s) skipped because Agent is disconnected).";
        }

        return redirect()->back()->with('success', $message);
    }

    protected function sendWakeOnLan(Machine $machine): bool
    {
        $mac = str_replace([':', '-'], '', $machine->mac_address);
        if (strlen($mac) !== 12 || !ctype_xdigit($mac)) {
            return false;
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

            // WSL/Windows Fallback using PowerShell
            if (str_contains(php_uname('r'), 'microsoft') || str_contains(php_uname('s'), 'Windows')) {
                $psCommand = <<<'PS'
$mac = "MAC_PLACEHOLDER";
$macArray = $mac -split '(..)' | Where-Object { $_ }
$magicPacket = [byte[]](@(0xFF)*6 + ($macArray | ForEach-Object { [convert]::ToByte($_, 16) }) * 16)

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
        
        $target = New-Object System.Net.IPEndPoint($bcastIp, 9)
        $udpClient.Send($magicPacket, $magicPacket.Length, $target) | Out-Null
        
        $targetGlobal = New-Object System.Net.IPEndPoint([System.Net.IPAddress]::Broadcast, 9)
        $udpClient.Send($magicPacket, $magicPacket.Length, $targetGlobal) | Out-Null
        
        $udpClient.Close()
    } catch {}
}
PS;
                $psCommand = str_replace('MAC_PLACEHOLDER', $mac, $psCommand);
                $encodedCmd = base64_encode(mb_convert_encoding($psCommand, 'UTF-16LE', 'UTF-8'));
                $psExe = str_contains(php_uname('r'), 'microsoft') ? 'powershell.exe' : 'powershell';
                @exec("$psExe -ExecutionPolicy Bypass -NoProfile -EncodedCommand " . escapeshellarg($encodedCmd));
            }

            return true;
        }

        return false;
    }
}
