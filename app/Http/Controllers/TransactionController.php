<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductTransaction;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Nette\Utils\Random;
use Str;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::all();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::all();
        return view('transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        try {
            $totalPayment = 0;
            $idx = 0;
            foreach ($request->input('product') as $product) {
                $productData = Product::where('product_id', $product)->first();
                if ($productData) {
                    $totalPayment += $productData->price * $request->quantity[$idx];
                    $idx++;
                }
            }
            // dd($totalPayment);

            $request->validate([
                'nominal_payment' => 'required|integer|min:0|gte:' . $totalPayment,
            ]);

            $transaction = new Transaction();
            do {
                $transactionCode = Str::upper(Str::random(3)) . '-' . Str::random(6);
            } while (Transaction::where('transaction_code', $transactionCode)->exists());
            $transaction->transaction_code = $transactionCode;
            $transaction->total_payment = $totalPayment;
            $transaction->nominal_payment = $request->input('nominal_payment');
            $transaction->payment_method = $request->input('payment_method');
            $transaction->change = $request->input('nominal_payment') - $totalPayment;
            $transaction->save();
            // dd($transactionCode);

            $idx = 0;
            foreach ($request->input('product') as $product) {
                $productData = Product::where('product_id', $product)->first();
                if ($productData) {
                    $product_transaction = new ProductTransaction();
                    $product_transaction->transaction_id = $transaction->transaction_id;
                    $product_transaction->product_id = $productData->product_id;
                    $product_transaction->quantity = (int)$request->quantity[$idx];
                    $product_transaction->subtotal = $productData->price * $request->quantity[$idx];
                    $product_transaction->save();
                    $productData->stock -= $request->quantity[$idx];
                    $productData->save();
                    $idx++;
                }
            }

            return redirect()->route('transactions.index')->with('success', 'Transaction created successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while creating the transaction.')->withInput();
        }
    }
}
