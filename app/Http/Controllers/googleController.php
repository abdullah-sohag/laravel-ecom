<?php
namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Socialite;
use Illuminate\Support\Facades\Log;


class googleController extends Controller
{
    public function redirectGoogle()
    {
        return Socialite::driver('google')->redirect();
        }
        
        public function callbackGoogle()
        {
            try {
                // dd(Socialite::driver('google')->stateless()->user());
                $googleUser = Socialite::driver('google')->stateless()->user();
            
            if (! User::where('email', $googleUser-> getEmail())->first()) {
                $user = User::updateOrCreate([
                    'google_id'         => $googleUser->id,
                    'email_verified_at' =>
                    strtotime(Carbon::now()->format('Y-m-dH:i:s')),
                ], [
                    'name'     => $googleUser->name,
                    'email'    => $googleUser-> email,
                    'password' => Hash::make($googleUser-> getName() . '@' . $googleUser->id),
                ]);
            } else if (User::where('email', $googleUser-> getEmail())->first() &&
                User::where('email', $googleUser-> getEmail())->first()->google_id == null) {
                $user = User::where('email', $googleUser-> getEmail())->first();
                $user->google_id = $googleUser->id;
                $user->save();
                
                
            }else{
                $user = User::where('email', $googleUser-> getEmail())->first();
            }
            Auth::login($user);
            // return redirect('/user');
            return redirect('/');
        } catch (\Exception $e) {
            Log::error('google socialate auth: ' . $e->getMessage());
        }
        catch (\Throwable $th) {            
            return $th;
        }
    }
}
