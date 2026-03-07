<?php

namespace App\Http\Controllers;

use App\Mail\welcomeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class mailController extends Controller
{
    function sendEmail(){
    $to=['abdullahsohag74@gmail.com','md.abdullah.sohag.bd@gmail.com'];
    $data=['name'=>'LARAVEL'];
    $sub='Hellow Maill';
    Mail::to($to)->send(new welcomeMail($data,$sub));
    return 'mail sent success';
    }
}
