<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use KHQR\BakongKHQR;
use KHQR\Helpers\KHQRData;
use KHQR\Models\IndividualInfo;

class PaymentController extends Controller
{
    public function checkout($id)
    {
        $product = Product::findOrFail($id);

        // merchant info logic
        $merchant = new IndividualInfo(
            bakongAccountID: 'sokchheng_vang@aclb',
            merchantName: 'SOKCHHENG VANG',
            merchantCity: 'Phnom Penh',
            currency: KHQRData::CURRENCY_KHR,
            amount: $product->price
        );

        $qrResponse = \KHQR\BakongKHQR::generateIndividual($merchant);

        return view('products.checkout', [
            'product' => $product,
            'qr' => $qrResponse->data['qr'] ?? null,
            'md5' => $qrResponse->data['md5'] ?? null,
        ]);
    }

     public function verifyTransaction(Request $request)
    {
        $request->validate([
            'md5' => 'required|string',
        ]);

        try {
            $token = env('BAKONG_TOKEN');
            $bakong = new BakongKHQR($token);
            $result = $bakong->checkTransactionByMD5($request->md5);

            return response()->json($result);
        } catch (\Exception $e) {
            return back()->withErrors(['msg' => 'Error verifying transaction: ' . $e->getMessage()]);
        }
    }

    public function paymentResult()
    {
        return view('payments.result');
    }
}
