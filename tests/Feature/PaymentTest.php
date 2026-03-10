<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Product;
use App\Models\Gateway;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Testa se uma compra pode ser realizada
     */
    public function test_purchase_is_successful()
    {
        Gateway::create([
            'name' => 'gateway1',
            'is_active' => true,
            'priority' => 1
        ]);

        Gateway::create([
            'name' => 'gateway2',
            'is_active' => true,
            'priority' => 2
        ]);

        $product = Product::create([
            'name' => 'Mouse Gamer',
            'amount' => 15000
        ]);

        $response = $this->postJson('/api/purchase', [

            "name" => "Tester",
            "email" => "tester@email.com",

            "card" => "5569000000006063",
            "cvv" => "010",

            "products" => [
                [
                    "product_id" => $product->id,
                    "quantity" => 2
                ]
            ]

        ]);

        $response->assertStatus(200);

        $response->assertJsonStructure([
            'message',
            'transaction'
        ]);
    }
}