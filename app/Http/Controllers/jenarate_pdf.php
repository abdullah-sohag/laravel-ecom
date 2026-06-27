<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\order;

class jenarate_pdf extends Controller
{
    public function invoice_pdf($id){


    $order = order::where('uuid',$id)->with('orderItems')->with('shipping')->with('transaction')->first();
        

        $pdf = pdf::loadView('pdf.invoice',['data'=>$order]);

        return $pdf->stream('invoice.pdf');
    }
}
