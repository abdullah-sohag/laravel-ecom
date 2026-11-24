<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class profile_edit extends Controller
{
    public function index(){
        return view('auth.change-profile');
    }

    public function store(Request $request){
        $request->validate([
            'profile_name' => 'nullable',
            'username' => [
                'nullable',Rule::unique('users')->ignore(auth()->user()->id)
            ],
            'email' => [
                'nullable','email',Rule::unique('users')->ignore(auth()->user()->id)
            ],
            'phone' => [
                'nullable',Rule::unique('users')->ignore(auth()->user()->id)
            ],
            'profile_img' => 'nullable',
        ]);

        $user = $request->user();

        if($request->filled('profile_name')){
            $user->name = $request->input('profile_name');
        }

        if ($request->filled('username')) {
            $user->username = $request->input('username');
        }

        if ($request->filled('email')) {
            $user->email = $request->input('email');
            
            if ($user->email_verified_at) {
                $user->email_verified_at = null;
            }
        }
        if ($request->filled('phone')) {
            $user->phone = $request->input('phone');
        }

        if (isset($request->profile_img)) {
            // dd('ok');
            // if( $user->image && Storage::exists("/images/".$user->image)){
            //     unlink(base_path("storage/app/private/images/".$user->image));
            // }

            // $image = 'profile-'.$user->username.'_'.time().'.'.$request->profile_img->extension();
            // $request->profile_img->storeAs('images',$image);
            // $user->image = $image;

            if ($user->image && Storage::disk('public')->exists($user->image)) {
                    Storage::disk('public')->delete($user->image);
                }

                $img_path = $request->file('profile_img')->store('images','public');
            $user->image = $img_path;
        }

        $user->save();

        return redirect()->back();

    }
}
