<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Mail;
use App\Mail\TwoFactorCodeMail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Importar Auth facade al inicio del archivo
use App\Models\Permiso;
use App\Models\DetallePermiso;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'cargo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    // public function sendTwoFactorCode()
    // {
    //     $user = Auth::user();
        
    //     // Genera un código aleatorio de 6 dígitos
    //     $code = rand(100000, 999999);

    //     // Guarda el código en el caché o en la base de datos
    //     Cache::put('otp_' . $user->id, $code, now()->addMinutes(10));

    //     // Envía el correo electrónico con el código OTP
    //     Mail::to($user->email)->send(new TwoFactorCodeMail($user, $code));
    // }

    public function verifyNoTwoFactorCode(Request $request){
        $user = Auth::user();
        $redirectRoute = session('admin_redirect_route', 'dashboard');

        if ($user->cargo === 'Administrador') {
            // Redirigir a la página seleccionada por el administrador
           
            switch ($redirectRoute) {
                case 'administracion':
                    return redirect()->route('administracion');
                case 'consulta_comercial':
                    return redirect()->route('consulta_comercial');
                case 'consulta_operacional':
                    return redirect()->route('consulta_operacional');
                case 'visor':
                    return redirect()->route('visor');
                default:
                    return redirect()->route('dashboard');
            }
        } elseif($user->cargo === 'Privilegio'){
            switch ($redirectRoute) {
                case 'administracion':
                    return redirect()->route('no_permisos'); // Ruta para acceso denegado
                case 'consulta_comercial':
                    return redirect()->route('consulta_comercial');
                case 'consulta_operacional':
                    return redirect()->route('consulta_operacional');
                case 'visor':
                    return redirect()->route('visor');
                default:
                    return redirect()->route('no_permisos'); // Ruta para acceso denegado

            }
        }elseif($user->cargo === 'Comercial'){
            switch ($redirectRoute) {
                case 'administracion':
                    return redirect()->route('no_permisos'); // Ruta para acceso denegado
                case 'consulta_comercial':
                    return redirect()->route('consulta_comercial');
                case 'consulta_operacional':
                    return redirect()->route('no_permisos'); // Ruta para acceso denegado
                case 'visor':
                    return redirect()->route('visor');
                default:
                    return redirect()->route('no_permisos'); // Ruta para acceso denegado

            }
        }elseif($user->cargo === 'Operacional'){
            switch ($redirectRoute) {
                case 'administracion':
                    return redirect()->route('no_permisos'); // Ruta para acceso denegado
                case 'consulta_comercial':
                    return redirect()->route('no_permisos'); // Ruta para acceso denegado
                case 'consulta_operacional':
                    return redirect()->route('consulta_operacional');
                case 'visor':
                    return redirect()->route('visor');
                default:
                    return redirect()->route('no_permisos'); // Ruta para acceso denegado

            }
        }elseif($user->cargo === 'Consulta'){
            switch ($redirectRoute) {
                case 'administracion':
                    return redirect()->route('no_permisos'); // Ruta para acceso denegado
                case 'consulta_comercial':
                    return redirect()->route('no_permisos'); // Ruta para acceso denegado
                case 'consulta_operacional':
                    return redirect()->route('no_permisos'); // Ruta para acceso denegado
                case 'visor':
                    return redirect()->route('visor');
                default:
                    return redirect()->route('no_permisos'); // Ruta para acceso denegado

            }
        }else{
            // Verificar permisos del usuario
            $permisos = $user->permisos()->wherePivot('estado', 1)->pluck('permisos.descripcion');
            // Redirigir a la página permitida según los permisos
            if ($permisos->contains($redirectRoute)) {
                return redirect()->route($redirectRoute);
            } else {
                return redirect()->route('no_permisos'); // Ruta para acceso denegado
            }
        }
    }
    public function verifyTwoFactorCode(Request $request)
    {
        $user = Auth::user();
        $otp = Cache::get('otp_' . $user->id);
        if ($request->input('code') == $otp) {
            // OTP es correcto, procede con la autenticación
            Cache::forget('otp_' . $user->id); // Limpia el OTP almacenado
    
            // Obtener la ruta seleccionada antes de la autenticación
            $redirectRoute = session('admin_redirect_route', 'dashboard');

            if ($user->cargo === 'Administrador') {
                // Redirigir a la página seleccionada por el administrador
               
                switch ($redirectRoute) {
                    case 'administracion':
                        return redirect()->route('administracion');
                    case 'consulta_comercial':
                        return redirect()->route('consulta_comercial');
                    case 'consulta_operacional':
                        return redirect()->route('consulta_operacional');
                    case 'visor':
                        return redirect()->route('visor');
                    default:
                        return redirect()->route('dashboard');
                }
            } elseif($user->cargo === 'Privilegio'){
                switch ($redirectRoute) {
                    case 'administracion':
                        return redirect()->route('no_permisos'); // Ruta para acceso denegado
                    case 'consulta_comercial':
                        return redirect()->route('consulta_comercial');
                    case 'consulta_operacional':
                        return redirect()->route('consulta_operacional');
                    case 'visor':
                        return redirect()->route('visor');
                    default:
                        return redirect()->route('no_permisos'); // Ruta para acceso denegado
    
                }
            }elseif($user->cargo === 'Comercial'){
                switch ($redirectRoute) {
                    case 'administracion':
                        return redirect()->route('no_permisos'); // Ruta para acceso denegado
                    case 'consulta_comercial':
                        return redirect()->route('consulta_comercial');
                    case 'consulta_operacional':
                        return redirect()->route('no_permisos'); // Ruta para acceso denegado
                    case 'visor':
                        return redirect()->route('visor');
                    default:
                        return redirect()->route('no_permisos'); // Ruta para acceso denegado
    
                }
            }elseif($user->cargo === 'Operacional'){
                switch ($redirectRoute) {
                    case 'administracion':
                        return redirect()->route('no_permisos'); // Ruta para acceso denegado
                    case 'consulta_comercial':
                        return redirect()->route('no_permisos'); // Ruta para acceso denegado
                    case 'consulta_operacional':
                        return redirect()->route('consulta_operacional');
                    case 'visor':
                        return redirect()->route('visor');
                    default:
                        return redirect()->route('no_permisos'); // Ruta para acceso denegado
    
                }
            }elseif($user->cargo === 'Consulta'){
                switch ($redirectRoute) {
                    case 'administracion':
                        return redirect()->route('no_permisos'); // Ruta para acceso denegado
                    case 'consulta_comercial':
                        return redirect()->route('no_permisos'); // Ruta para acceso denegado
                    case 'consulta_operacional':
                        return redirect()->route('no_permisos'); // Ruta para acceso denegado
                    case 'visor':
                        return redirect()->route('visor');
                    default:
                        return redirect()->route('no_permisos'); // Ruta para acceso denegado
    
                }
            }else{
                // Verificar permisos del usuario
                $permisos = $user->permisos()->wherePivot('estado', 1)->pluck('permisos.descripcion');
                // Redirigir a la página permitida según los permisos
                if ($permisos->contains($redirectRoute)) {
                    return redirect()->route($redirectRoute);
                } else {
                    return redirect()->route('no_permisos'); // Ruta para acceso denegado
                }
            }
        } else {
            // OTP es incorrecto
            return redirect()->route('two-factor.login')->withErrors(['otp' => 'El codigo proporcionado es el incorrecto.']);
        }
    }
    public function permisos()
    {
        return $this->belongsToMany(Permiso::class, 'detalle_permiso', 'user_id', 'id_permiso')
                    ->withPivot('estado');
    }
}