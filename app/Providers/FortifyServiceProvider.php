<?php

namespace App\Providers;

use App\Models\User;
use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;
use App\Listeners\SendTwoFactorCode;
use Illuminate\Support\Facades\Event; 
use Illuminate\Support\Facades\Hash;
use App\Observers\UserObserver;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Mail\TwoFactorCodeMail;
use Illuminate\Support\Facades\Redirect;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

  

        RateLimiter::for('login', function ($request) {
            return Limit::perMinute(5)->by($request->email . $request->ip());
        });


        RateLimiter::for('two-factor', function (Request $request) {
                return Limit::perMinute(5)->by($request->user()->id ?: $request->ip());

        });
        
        Fortify::authenticateUsing(function ($request) {
            $user = \App\Models\User::where('email', $request->email)->first();
            if ($user && Hash::check($request->password, $user->password)) {
                $this->sendTwoFactorCode($user);
                return $user;
            }
    
            return null;
        });
  

    }

    protected function sendTwoFactorCode($user)
    {

        $otp = Cache::get('otp_' . $user->id);
        if (!$otp) {
            $code = rand(100000, 999999);
            Cache::put('otp_' . $user->id, $code, now()->addMinutes(5));
            Mail::to($user->email)->send(new TwoFactorCodeMail($code));

        }

    }
}
