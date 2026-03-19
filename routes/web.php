<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaCatastralController;
use App\Http\Controllers\ComercialController;
use App\Http\Controllers\OperacionalController;
use App\Http\Controllers\ManzanaController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\SystemController;
use App\Http\Controllers\Reports\ReportVisorController;
use Illuminate\Support\Facades\Auth;
use App\Providers\FortifyServiceProvider; // Asegúrate de tener esta línea

use Laravel\Fortify\Http\Controllers\TwoFactorChallengeController;
use App\Models\User;
use App\Models\Permiso;
use App\Models\DetallePermiso;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//INICIO
Route::get('/', function () {
    // return view('components.portal');
    return view('auth.login');
})->name('/');



//PESTAÑAS DE INICIO
Route::get('/load-inicio', function () {
    return view('portalpage.inicio');
});

Route::get('/load-acerca', function () {
    return view('portalpage.acercagis');
});

Route::get('/load-publicidad', function () {
    return view('portalpage.publicidad');
});
Route::get('/load-contacto', function () {
    return view('portalpage.contacto');
});

//COMERCIAL
Route::get('/categorias', [CategoriaCatastralController::class, 'index']);
Route::post('/reports-visor', [ReportVisorController::class, 'generate']);
Route::post('/reports-excel', [ReportVisorController::class, 'generateExcel']);
Route::post('/reports-visualizar-visor', [ReportVisorController::class, 'visualizarPDF']);
Route::get('/data-manzana-sector', [ManzanaController::class, 'getDataManzanaSector']);

//--Rutas API Sunass
Route::post('/data-ciclo', [ComercialController::class, 'getDataCycles']);
Route::post('/data-periodo', [ComercialController::class, 'getDataPeriods']);
Route::post('/data-categoria', [ComercialController::class, 'getDataCategory']);
Route::post('/data-sector', [ComercialController::class, 'getDataSectors']);
Route::post('/data-manzana', [ComercialController::class, 'getDataBlock']);
//---

Route::post('/data-atipicos', [ComercialController::class, 'getDataAtipics']);
Route::get('/data-usuario-manzana-lote', [LoteController::class, 'getDataUsuarioManzanaLote']);
Route::post('/data-predios-cortado-deuda', [ComercialController::class, 'getDataPrediosCortadoDeuda']);
Route::post('/data-user-atipic', [ComercialController::class, 'getDataAtipicUser']);
Route::post('/data-conexiones-nuevas', [ComercialController::class, 'getDataConexionNuevas']);
Route::post('/data-inventario-medidores', [ComercialController::class, 'getDataInventarioMedidores']);
Route::post('/data-usuario-con-deuda', [ComercialController::class, 'getDataUsuarioConDeuda']);
Route::post('/data-usuario-no-facturado', [ComercialController::class, 'getDataUsuarioNoFacturado']);
Route::post('/data-usuario-atipicos', [ComercialController::class, 'getDataUsuarioAtipicos']);
Route::post('/data-analisis-deuda', [ComercialController::class, 'getDataAnalisisDeuda']);
Route::post('/data-analisis-deuda-recibo', [ComercialController::class, 'getDataAnalisisDeudaRecibo']);
Route::post('/data-medidores-menos-3000', [ComercialController::class, 'getDataMedidoresMenos3000']);
Route::post('/data-medidores-mas-3000', [ComercialController::class, 'getDataMedidoresMas3000']);
Route::post('/data-predios-sin-medidor', [ComercialController::class, 'getDataPrediosSinMedidor']);
Route::post('/data-causa-no-lectura', [ComercialController::class, 'getDataCausaNoLectura']);
Route::post('/data-grandes-consumidores', [ComercialController::class, 'getDataGrandeConsumidores']);
Route::post('/data-predios-a-corte', [ComercialController::class, 'getDataPrediosACorte']);
Route::post('/data-rutas-lectura', [ComercialController::class, 'getDataRutasLectura']);
Route::post('/data-cambio-de-medidor', [ComercialController::class, 'getDataCambioDeMedidores']);
Route::post('/data-incidentes-tecnicos', [ComercialController::class, 'getDataIncidentesTecnicos']);
Route::post('/data-atipicos-persistentes', [ComercialController::class, 'getDataAtipicosPersistentes']);
Route::post('/data-clasificacion-de-predios', [ComercialController::class, 'getDataClasificacionDePredios']);
Route::post('/data-atipicos-premedio-categoria', [ComercialController::class, 'getDataAtipicosPromedioCategoria']);
Route::post('/data-potenciales-consumidores-fraudulentos', [ComercialController::class, 'getDataPotencialesConsumidoresFraudulentos']);
Route::post('/data-catastro-comercial', [ComercialController::class, 'getDataCatrastroComercial']);
Route::get('/data-localidades', [ComercialController::class, 'getLocalidades']);
Route::post('/data-periodos', [ComercialController::class, 'getPeriodos']);
Route::get('/data-provincias', [ComercialController::class, 'getProvincias']);
Route::post('/data-distritos', [ComercialController::class, 'getDistritos']);
Route::post('/data-localidad', [ComercialController::class, 'getLocalidad']);
Route::post('/data-sectores', [ComercialController::class, 'getSectores']);
Route::post('/data-rutas', [ComercialController::class, 'getRutas']);
Route::post('/data-api-sunass', [ComercialController::class, 'getDataSunassAPI']);
Route::post('/data-ficha-comercial', [ComercialController::class, 'getGenerarFichaComercial']);
Route::post('/data-ficha-general', [ComercialController::class, 'getDataFichaGeneral']);

//OPERACIONAL
Route::post('/data-red-diametro', [OperacionalController::class, 'getDataRedDiametro']);
Route::post('/data-red-material', [OperacionalController::class, 'getDataRedMaterial']);
Route::post('/data-tipo-red', [OperacionalController::class, 'getDataTipoRed']);
Route::post('/data-tuberia-diametro', [OperacionalController::class, 'getDataTuberiaDiametro']);
Route::post('/data-dato-elemento', [OperacionalController::class, 'getDataDatoElemento']);
Route::post('/data-tuberia-material', [OperacionalController::class, 'getDataTuberiaMaterial']);
Route::post('/data-buzon-profundidad', [OperacionalController::class, 'getDataBuzonProfundidad']);
Route::post('/data-esquinero', [OperacionalController::class, 'getDataEsquinero']);
Route::post('/data-buzon-estado', [OperacionalController::class, 'getDataBuzonEstado']);
Route::post('/data-estructura-no-lineales', [OperacionalController::class, 'getDataEstructuraNoLineales']);
Route::post('/data-ptar', [OperacionalController::class, 'getDataPTAR']);
Route::post('/data-buzon-antiguedad', [OperacionalController::class, 'getDataBuzonAntiguedad']);
Route::post('/data-incidencia-en-tuberias', [OperacionalController::class, 'getDataIncidenciaTuberias']);
Route::post('/data-incidencia-pozo-estacion', [OperacionalController::class, 'getDataIncidenciaPozoEstaciones']);
Route::post('/data-atencion-de-incidencia', [OperacionalController::class, 'getDataAtencionIncidencia']);
Route::post('/data-topologia-urbanismo', [OperacionalController::class, 'getDataTopologiaUrbanismo']);

Route::get('/data-diametro', [OperacionalController::class, 'getDataDiametro']);
Route::get('/data-tiponolineales', [OperacionalController::class, 'getDataTipoNoLineales']);
Route::get('/data-repincidentes', [OperacionalController::class, 'getDataReporteIncidente']);
Route::get('/data-material', [OperacionalController::class, 'getDataMaterial']);
Route::get('/data-listar-tipo-red', [OperacionalController::class, 'getDataListaTipoRed']);
Route::get('/data-tipo-elemento', [OperacionalController::class, 'getDataTipoElemento']);
Route::get('/data-rango-profundidad', [OperacionalController::class, 'getDataRangoProfundidad']);
Route::get('/data-distrito-cod', [OperacionalController::class, 'getDataDistritoCod']);
Route::post('/data-sector-cod', [OperacionalController::class, 'getDataSectorCod']);
Route::post('/data-manzana-cod', [OperacionalController::class, 'getDataManzanaCod']);
Route::post('/data-corner-cod', [OperacionalController::class, 'getDataCornerCod']);
Route::get('/data-estado', [OperacionalController::class, 'getDataEstado']);

//VISTA DE CREACION DE USUARIO
Route::get('/register', function () {
    return view('auth.register');
})->name('register');


//REDIRECCIONAMIENTO A LOS 4 MODULOS DE INICIO Y LUEGO ENVIAR
Route::get('set-admin-redirect', function (Request $request) {
    $route = $request->query('route');
    if (in_array($route, ['visor', 'consulta_comercial', 'consulta_operacional', 'administracion'])) {
        session(['admin_redirect_route' => $route]);
    }
    $user = Auth::user();
    if ($user) {
        return (new User)->verifyNoTwoFactorCode($request);
    }
})->name('set_admin_redirect');

//MODULO DE GEOVISOR - VISTA PARA EL PUBLICO

//MODULO DE LOGIN

Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');
    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        $status2FA = app()->call('App\Http\Controllers\SystemController@getStatus2FA');
        if ($status2FA == "1") {
            app()->call('App\Http\Controllers\SystemController@sendTwoFactorCode', ['user' => $user]);


            return redirect()->route('two-factor.login');
        } else {
            return redirect()->route('portal');
        }
    } else {
        // Si las credenciales no son válidas, redirigir de vuelta con un error
        return redirect()->route('/')->withErrors([
            'login_error' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ]);
    }
})->name('login');
Route::get('/portal', function () {
    if (Auth::user()) {
        $user = Auth::user();
        $detallePermisos = \DB::table('comercial.version')
            ->where('estado', 1)
            ->select('nombre')
            ->orderBy('id', 'desc')
            ->first();
        return view('components.portal', compact('detallePermisos'));
    } else {
        return redirect()->route('/');
    }

    // return view('auth.login');
})->name('portal');
// MODULO DE AUTENTICACION - VISTA
Route::get('/two-factor-challenge', function () {

    return view('auth.two-factor-challenge');
})->middleware(['auth'])->name('two-factor.login');

Route::post('/two-factor/cancel', function () {
    Auth::logout(); // Cerrar la sesión del usuario
    return redirect('/login'); // Redirigir al formulario de login
})->name('two-factor.cancel');

//SEGURIDAD Y MODULOS CON SEGURIDAD
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {

    //VALIDADOR DE TWO AUTENTICATION - CORREO
    Route::post('two-factor', function (Request $request) {

        $user = Auth::user();
        if ($user) {
            return redirect()->route('portal');
        }

        return redirect()->route('login')->withErrors(['two_factor' => 'User not authenticated']);
    })->name('two-factor.verify');


    Route::post('/portal', function (Request $request) {
        $user = Auth::user();
        $detallePermisos = \DB::table('comercial.version')
            ->where('estado', 1)
            ->select('nombre')
            ->orderBy('id', 'desc')
            ->first();
        return view('components.portal', compact('detallePermisos'));
        // return view('auth.login');
    })->name('portal.logout');

    //GEOSERVER CON LOGIN - VISTA
    Route::get('/dashboard', function (Request $request) {
        $status2FA = app()->call('App\Http\Controllers\SystemController@getStatus2FA');
        if (Auth::check() && Cache::has('otp_' . Auth::id()) && $status2FA == "1") {
            return redirect()->route('two-factor.login');
        }
        $user = Auth::user();
        if ($user) {
            return (new User)->verifyTwoFactorCode($request);
        }
    })->name('dashboard');

    Route::get('/visor', function () {
        return view('dashboard');
    })->name('visor');


    Route::get('/dashboard-report-comercial', function () {
        return view('dashboard-reportComercial'); // Vista para Consulta Comercial
    })->name('consulta_comercial');

    Route::get('/dashboard-report-operacional', function () {
        return view('dashboard-reportOperacional'); // Vista para Consulta Técnica Operacional
    })->name('consulta_operacional');

    Route::get('/no-permisos', function () {
        return redirect()->route('portal', ['#seccion-especifica'])->withErrors(['access' => 'No tienes permiso para acceder a esta área.']);
    })->name('no_permisos');

    Route::post('/toggle-2fa', [SystemController::class, 'toggle2fa'])->name('toggle2fa');

    Route::get('/status-2fa', function () {
        $parametro = '2FA';
        $sysjson = DB::select('SELECT public.obtener_parametro_system(?) AS sysjson', [$parametro]);

        $content = json_decode($sysjson[0]->sysjson, true);
        $valor = $content['valor'] ?? "0";

        return response()->json(['valor' => $valor]);
    })->name('status2fa');
    // FUNCIONES DEL GEOSERVER

    //SALIR DEL MODULO - CERRAR SESION
    Route::post('/logout', function () {
        Auth::guard('web')->logout();
        return redirect()->route('/');
    })->name('logout');


    //MODULO DE ADMINISTRACION - VISTA USUARIO - PERMISOS
    Route::get('/administracion', function () {
        $users = User::with(['permisos' => function ($query) {
            $query->where('detalle_permiso.estado', 1);  // Especifica la tabla detalle_permiso
        }])->get();
        // Obtener solo los permisos que tienen estado = 1
        $permisos = Permiso::where('estado', 1)->get();
        return view('auth.list-user', compact('users', 'permisos'));
    })->name('administracion');

    //FUNCION DE CREACION DE USUARIO
    Route::post('/usuarios', function (Request $request) {
        User::create($request->all());
        return redirect()->route('administracion')->with('success', 'Usuario actualizado correctamente.');
    })->name('usuarios.store');

    //VISTA DE EDICION DE USUARIO
    Route::get('/usuarios/{user}/edit', function (User $user) {
        return view('auth.edit', compact('user'));
    })->name('usuarios.edit');

    //FUNCION DE EDICION DE USUARIO
    Route::post('usuarios/{user}/update', function (Request $request, User $user) {
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->cargo = $request->input('cargo');
        $user->save();

        return redirect()->route('administracion')->with('success', 'Usuario actualizado correctamente.');
    })->name('usuarios.update');

    //FUNCION DE ELIMINAR USUARIO
    Route::delete('/usuarios/{user}', function (User $user) {
        $user->delete();
        return redirect()->route('administracion')->with('success', 'Usuario eliminado correctamente.');
    })->name('usuarios.destroy');

    //FUNCIONES DE PERMISO - ADMINISTRACION

    //VISTA DE CREACION PERMISO
    Route::get('/permisos/create', function () {
        return view('permisos.create'); // Asegúrate de tener la vista permisos.create.blade.php
    })->name('permisos.create');

    //FUNCION PARA LA CREACION DE PERMISO
    Route::post('/permisos', function (Request $request) {
        $request->validate([
            'descripcion' => 'required|string|max:255',
        ]);

        // Crear un nuevo permiso con el valor 'estado' por defecto
        $permiso = new Permiso();
        $permiso->descripcion = $request->input('descripcion');
        $permiso->estado = 1; // Asigna un valor predeterminado de 1 al campo 'estado'
        $permiso->save();

        return response()->json(['success' => true, 'permiso' => $permiso]);
    })->name('permisos.store');

    Route::post('permisos/{permiso}/delete', function (Request $request, Permiso $permiso) {
        $permiso->estado = 0; // Cambia el estado a 1 para "eliminar" lógicamente
        $permiso->save();

        return response()->json(['success' => true, 'id_permiso' => $permiso->id_permiso]);
    })->name('permisos.delete');

    Route::post('permisos/{permiso}/update', function (Request $request, Permiso $permiso) {
        $permiso->descripcion = $request->input('descripcionEdit');
        $permiso->save();

        return response()->json(['success' => true, 'permiso' => $permiso]);
    })->name('permisos.update');

    //FUNCIONES DE CATEGORIA - ADMINISTRACION
    //VISTA DE CREACION DE CATEGORIA
    Route::post('/detalle-permisos', function (Illuminate\Http\Request $request) {
        DetallePermiso::create($request->all());
        return redirect()->route('administracion')->with('success', 'Usuario actualizado correctamente.');
    })->name('detalle_permisos.store');

    Route::post('/detalle-permiso/{id_permiso}/{id_user}', function ($id_permiso, $id_user) {
        $detallePermiso = DetallePermiso::where('id_permiso', $id_permiso)->where('user_id', $id_user)->first();
        if ($detallePermiso) {
            $detallePermiso->update(['estado' => 0]);
            return redirect()->route('administracion')->with('success', 'Permiso eliminado correctamente.');
        }
        return redirect()->route('administracion')->with('error', 'Permiso no encontrado.');
    })->name('detalle_permiso.delete');
});
