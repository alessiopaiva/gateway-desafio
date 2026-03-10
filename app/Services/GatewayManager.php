<?php

namespace App\Services;

use App\Models\Gateway;
use App\Gateways\GatewayOne;
use App\Gateways\GatewayTwo;

class GatewayManager
{
    public function getActiveGateways()
    {
        $gateways = Gateway::where('is_active', true)
            ->orderBy('priority')
            ->get();

        $instances = [];

        foreach ($gateways as $gateway) {

            switch ($gateway->name) {

                case 'gateway1':
                    $instances[] = new GatewayOne();
                    break;

                case 'gateway2':
                    $instances[] = new GatewayTwo();
                    break;

            }
        }

        return $instances;
    }
}