<?php

namespace App\Http\Controllers;

use App\Models\notification;
use Illuminate\Http\Request;
use App\Notifications\WebPushNotification;

class sendnotif extends Controller
{
    public function savetoken($token){
        $notif = new notification();
        $notif->fcm_token = $token;
        $notif->save();
        return response()->json(['success' => false], 401);
    }

    public function sendnotification(){
        $notif = notification::find(6); 
        $notif->notify(new WebPushNotification('হ্যালো!', 'এটি একটি লাইভ টেস্ট নোটিফিকেশন।'));
    
        return 'নোটিফিকেশন পাঠানো হয়েছে!';
    }
}
