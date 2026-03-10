<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Client;
use App\Models\Transaction;
use App\Models\TransactionProduct;
use App\Services\PaymentService;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Realizar compra
     */
    public function purchase(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'card' => 'required|string|size:16',
            'cvv' => 'required|string|min:3|max:4',
            'products' => 'required|array'
        ]);

        DB::beginTransaction();

        try {

            $amount = 0;

            foreach ($request->products as $item) {

                $product = Product::findOrFail($item['product_id']);

                $amount += $product->amount * $item['quantity'];
            }

            $client = Client::firstOrCreate([
                'email' => $request->email
            ],[
                'name' => $request->name
            ]);

            $payment = (new PaymentService())->process([
                "amount" => $amount,
                "name" => $request->name,
                "email" => $request->email,
                "card" => $request->card,
                "cvv" => $request->cvv
            ]);

            foreach ($request->products as $item) {

                TransactionProduct::create([
                    'transaction_id' => $payment->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity']
                ]);
            }

            DB::commit();

            return response()->json([
                "message" => "Payment successful",
                "transaction" => $payment
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                "message" => "Payment failed",
                "error" => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Listar todas compras
     */
    public function index()
    {
        $transactions = Transaction::with('products')->paginate(10);

        return response()->json($transactions);
    }

    /**
     * Detalhe da compra
     */
    public function show($id)
    {
        $transaction = Transaction::with('products')->findOrFail($id);

        return response()->json($transaction);
    }

    /**
     * Reembolso
     */
    public function refund($id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->status == 'refunded') {
            return response()->json([
                "message" => "Transaction already refunded"
            ], 400);
        }

        try {

            $service = new PaymentService();

            $service->refund($transaction);

            $transaction->update([
                "status" => "refunded"
            ]);

            return response()->json([
                "message" => "Refund successful"
            ]);

        } catch (\Exception $e) {

            return response()->json([
                "message" => "Refund failed",
                "error" => $e->getMessage()
            ], 500);
        }
    }
}