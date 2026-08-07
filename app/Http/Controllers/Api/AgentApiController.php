<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Machine;
use App\Models\MachineCommand;
use Carbon\Carbon;

class AgentApiController extends Controller
{
    /**
     * Agent registers with its MAC address and gets assigned the token.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'mac_address' => 'required|string',
            'api_token' => 'required|string'
        ]);

        // Normalize MAC
        $mac = strtolower(str_replace([':', '-'], '', $validated['mac_address']));

        // Find the machine by MAC
        $machines = Machine::all();
        $machine = $machines->first(function($m) use ($mac) {
            return strtolower(str_replace([':', '-'], '', $m->mac_address)) === $mac;
        });

        if (!$machine) {
            $providedIp = $request->input('ip_address');
            $ip = ($providedIp && filter_var($providedIp, FILTER_VALIDATE_IP)) ? $providedIp : $request->ip();

            // Auto-create the machine if it doesn't exist to prevent MAC address mismatch errors
            $machine = Machine::create([
                'machine_name' => 'Auto Registered Machine (' . substr($mac, -4) . ')',
                'mac_address' => $validated['mac_address'],
                'ip_address' => ($ip && $ip !== '127.0.0.1') ? $ip : '0.0.0.0',
                'subnet_mask' => '255.255.255.0',
                'broadcast_address' => '255.255.255.255',
                'agent_token' => $validated['api_token'],
                'status' => 'online',
                'last_heartbeat' => now(),
            ]);
        } else {
            $updateData = [
                'agent_token' => $validated['api_token'],
                'status' => 'online',
                'last_heartbeat' => now(),
            ];
            $providedIp = $request->input('ip_address');
            $ip = ($providedIp && filter_var($providedIp, FILTER_VALIDATE_IP)) ? $providedIp : $request->ip();

            if ($ip && $ip !== '127.0.0.1' && $ip !== '0.0.0.0') {
                $updateData['ip_address'] = $ip;
            }
            $machine->update($updateData);
        }

        return response()->json(['status' => 'registered', 'machine_name' => $machine->machine_name]);
    }

    /**
     * Agent pings every 10 seconds.
     */
    public function heartbeat(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $machine = Machine::where('agent_token', $token)->first();
        if (!$machine) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $updateData = [
            'status' => 'online',
            'last_heartbeat' => now(),
        ];
        $providedIp = $request->input('ip_address');
        $ip = ($providedIp && filter_var($providedIp, FILTER_VALIDATE_IP)) ? $providedIp : $request->ip();

        if ($ip && $ip !== '127.0.0.1' && $ip !== '0.0.0.0') {
            $updateData['ip_address'] = $ip;
        }

        $machine->update($updateData);

        return response()->json(['status' => 'ok']);
    }

    /**
     * Agent checks for pending commands.
     */
    public function commands(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $machine = Machine::where('agent_token', $token)->first();
        if (!$machine) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $command = $machine->commands()->where('status', 'pending')->first();

        if ($command) {
            return response()->json(['command' => $command->command, 'command_id' => $command->id]);
        }

        return response()->json(['command' => null]);
    }

    /**
     * Agent reports command execution result.
     */
    public function result(Request $request, $id)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $machine = Machine::where('agent_token', $token)->first();
        if (!$machine) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $command = MachineCommand::where('id', $id)->where('machine_id', $machine->id)->first();
        if (!$command) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $status = $request->input('status', 'executed'); // 'executed' or 'failed'
        $output = $request->input('output', '');

        $command->update([
            'status' => $status,
            'output' => $output
        ]);

        return response()->json(['status' => 'updated']);
    }
}
