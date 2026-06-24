<?php

namespace App\Http\Controllers;

use App\Models\order;
use App\Models\order_item;
use App\Models\shipping_address;
use App\Models\transaction;
use Illuminate\Http\Request;
use Soap\ShoppingCart\Facades\ShoppingCart;

class PaymentController extends Controller
{
    public function success(Request $request)
    {
        $data = $request->isMethod('post') ? $request->all() : $request->query();
        // পেমেন্ট থেকে ফেরত আসা ডাটা
        $tranId = $data['tran_id'] ?? null;
        $amount = $data['amount'] ?? null;
        $cardType = $data['card_type'] ?? null;
        $status = $data['status'] ?? null;
        $valId = $data['val_id'] ?? null;

        

        $transaction = transaction::where('order_id',$tranId)->first();
        
        if ($transaction) {
            # code...
            $transaction->card_type = $cardType;
            $transaction->status_ssl = $status;
            $transaction->val_id = $valId;
            $transaction->status = 'approved';
            $transaction->transaction_amount = $amount;
            $transaction->update();
        }
        

        ShoppingCart::instance('default')->destroy();
        session()->forget('shippingAddress_');
        session()->forget('coupon_');
        session()->flush();
        return redirect()->route('thenkyou');
        
    }


    public function fail(Request $request)
    {
        $data = $request->isMethod('post') ? $request->all() : $request->query();

        $tranId = $data['tran_id'] ?? null;

        $errorMessage = $request->error_message ?? 'Payment failed';

        $transaction = transaction::where('order_id',$tranId)->first();
        
        if ($transaction) {
            $transaction->status = 'fail';
            $transaction->update();
        }
        
        // ব্যর্থ পেজে রিডাইরেক্ট করুন
        return response('payment fail', 200);
    }


    public function cancel(Request $request)
    {
        $data = $request->isMethod('post') ? $request->all() : $request->query();

        $tranId = $data['tran_id'] ?? null;

        // ডাটাবেসে অর্ডার আপডেট করুন
        $transaction = transaction::where('order_id',$tranId)->first();
        
        if ($transaction) {
            $transaction->status = 'declined';
            $transaction->update();
        }

        // বাতিল পেজে রিডাইরেক্ট করুন
        return response('order cancle', 200);
    }

    public function ipn(Request $request)
    {
        $data = $request->isMethod('post') ? $request->all() : $request->query();
        // পেমেন্ট থেকে ফেরত আসা ডাটা
        $tranId = $data['tran_id'] ?? null;
        $amount = $data['amount'] ?? null;
        $cardType = $data['card_type'] ?? null;
        $status = $data['status'] ?? null;
        $valId = $data['val_id'] ?? null;

        
        if ($status == 'VALID' || $status == 'VALIDATED') {
            # code...
            $transaction = transaction::where('order_id',$tranId)->first();
            
            if ($transaction) {
                # code...
                $transaction->card_type = $cardType;
                $transaction->status_ssl = $status;
                $transaction->val_id = $valId;
                $transaction->status = 'approved';
                $transaction->transaction_amount = $amount;
                $transaction->update();
            }
            

            return response('IPN processed successfully', 200);
        }else{
            return response('IPN processed with errors', 200);
        }
        
    }

}
