<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gateway;

class GatewayController extends Controller
{
    /**
     * Listar gateways
     */
    public function index()
    {
        $gateways = Gateway::orderBy('priority')->get();

        return response()->json($gateways);
    }

    /**
     * Ativar / Desativar gateway
     */
    public function toggle($id)
    {
        $gateway = Gateway::findOrFail($id);

        $gateway->update([
            'is_active' => !$gateway->is_active
        ]);

        return response()->json([
            'message' => 'Gateway status updated',
            'gateway' => $gateway
        ]);
    }

    /**
     * Alterar prioridade
     */
    public function updatePriority(Request $request, $id)
    {
        $request->validate([
            'priority' => 'required|integer|min:1'
        ]);

        $gateway = Gateway::findOrFail($id);

        $gateway->update([
            'priority' => $request->priority
        ]);

        return response()->json([
            'message' => 'Gateway priority updated',
            'gateway' => $gateway
        ]);
    }
}