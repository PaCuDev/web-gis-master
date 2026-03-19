<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Mail\TwoFactorCodeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
class SystemController extends Controller
{
    public function getStatus2FA(){
        $parametro = '2FA';      // Parámetro opcional

        $sysjson = DB::select('SELECT public.obtener_parametro_system(?) AS sysjson', [$parametro]);
        
        // Decodifica el JSON para acceder al contenido
            $content = json_decode($sysjson[0]->sysjson, true);
            $parametroValue = $content['parametro'] ?? null;
            // dd($parametroValue);
            

            // Retorna el valor de 'parametro' directamente (0 o 1)
            return $parametroValue;
    }

    public function toggle2fa(Request $request)
    {
        // Obtener el valor actual del 2FA
        $parametro = '2FA';
        
        // Consulta para obtener el valor actual del sistema
        $sysjson = DB::select('SELECT public.obtener_parametro_system(?) AS sysjson', [$parametro]);

        if (!empty($sysjson)) {
            // Decodificar el JSON recibido desde la consulta
            $content = json_decode($sysjson[0]->sysjson, true);
            // Obtener el valor actual del campo 'valor'
            $valorActual = $content['parametro'] ?? "0"; // Por defecto, 0 si no existe
            // Cambiar el valor (si es "0", lo ponemos en "1"; si es "1", lo ponemos en "0")
            
            $nuevoValor = $valorActual == "1" ? "0" : "1";
            // Actualizar el valor en la base de datos
            DB::table('public.system')
                ->where('parametro', '2FA')
                ->update(['valor' => $nuevoValor]);

            // Devolver el nuevo valor en la respuesta
            return response()->json(['nuevoValor' => $nuevoValor]);
        }

        // Si no se encontró el parámetro, devolver un error
        return response()->json(['error' => 'No se encontró el parámetro 2FA.'], 404);
    }

    public function sendTwoFactorCode($user)
    {
        $otp = Cache::get('otp_' . $user->id);
        if (!$otp) {
            $code = rand(100000, 999999);
            Cache::put('otp_' . $user->id, $code, now()->addMinutes(5));
            Mail::to($user->email)->send(new TwoFactorCodeMail($code));
        }
    }
}