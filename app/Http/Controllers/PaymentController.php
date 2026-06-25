<?php

namespace App\Http\Controllers;

use App\Models\order;
use App\Models\order_item;
use App\Models\shipping_address;
use App\Models\transaction;
use Illuminate\Http\Request;
use Soap\ShoppingCart\Facades\ShoppingCart;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\confirm_order;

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
                
        
        $order = order::where('id',$tranId)->with('orderItems')->first();
        
        $data=[
            'name'=>$order->name,
            'subtotal'=>$order->subtotal,
            'discount'=>$order->discount,
            'tax'=>$order->tax,
            'total'=>$order->total,
            'item'=>$order->orderItems,
            ];
            $sub='Order Invoice form Nandhonik';
            
            try {
                Mail::to([$order->email])->send(new confirm_order($data,$sub));
            } catch (\Throwable $e) {
                Log::error('Mail send problem: ' . $e->getMessage());
            }
            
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

             $order = order::where('id',$tranId)->with('orderItems')->first();
        
            $data=[
                'name'=>$order->name,
                'subtotal'=>$order->subtotal,
                'discount'=>$order->discount,
                'tax'=>$order->tax,
                'total'=>$order->total,
                'item'=>$order->orderItems,
                ];
            $sub='Order Invoice form Nandhonik';
            
            try {
                Mail::to([$order->email])->send(new confirm_order($data,$sub));
            } catch (\Throwable $e) {
                Log::error('Mail send problem: ' . $e->getMessage());
            }

            return response('IPN processed successfully', 200);
        }else{
            return response('IPN processed with errors', 200);
        }
        
    }

}
