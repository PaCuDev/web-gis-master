<div class="mb-4 flex justify-center items-center bg-white rounded-[4.5rem] p-4">
    <img src="/images/logotransparente.png" alt="Logo Transparente" class="max-w-full max-h-20 object-contain">
</div>
@if ($errors->has('access'))
    <div class="font-medium text-sm text-red-600 bg-white rounded-lg text-center text-base p-2">
        {{ $errors->first('access') }}
    </div>
@endif
<h3 class="text-2xl lg:text-3xl text-white font-bold mt-4 mb-2 text-center">BIENVENIDO  {{ strtoupper(Auth::user()->name) }}</h3>
<h3 class="text-2xl lg:text-3xl text-white font-bold mt-2 mb-4 text-center">NUESTROS SERVICIOS</h3>
<div class="flex flex-wrap sm:px-8 md:px-8 lg:px-8 xl:px-28">
    <a href="{{route('set_admin_redirect', ['route' => 'visor']) }}" class="md:w-1/2 lg:w-1/2 h-60 sm:px-2 md:px-2 lg:px-4 w-full p-2">
        <div class="bg-slate-700 text-white p-4 rounded-lg shadow h-full flex flex-col items-center justify-center hover:bg-gray-600">
            <svg class="w-10 h-10 mb-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.72 13.16l-3.72 4.84L9.28 13.16M12 3.98l-.01.01M12 3.98a7.98 7.98 0 00-7.99 7.98c0 4.2 7.99 11 7.99 11s7.99-6.8 7.99-11a7.98 7.98 0 00-7.99-7.98z"></path>
            </svg>
            <div class="text-center">
                <h4 class="font-bold text-lg mb-2">GEOVISOR</h4>
                <p class="text-sm text-slate-300">Panel de visor cartográfico</p>
            </div>
        </div>
    </a>
    <a href="{{route('set_admin_redirect', ['route' => 'consulta_comercial']) }}" class="md:w-1/2 lg:w-1/2 h-60 sm:px-2 md:px-2 lg:px-4 w-full p-2">
        <div class="bg-white text-gray-800 p-4 rounded-lg shadow h-full flex flex-col items-center justify-center hover:bg-gray-600 hover:text-white">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/>
                <line x1="16.5" y1="16.5" x2="21" y2="21" stroke="currentColor" stroke-width="2"/>
            </svg>
            <div class="text-center">
                <h4 class="font-bold text-lg mb-2 ">CONSULTA COMERCIAL</h4>
                <p class="text-sm ">Consultas, reportes y mapas de actividades comerciales</p>
            </div>
        </div>
    </a>
    <a href="{{ route('set_admin_redirect', ['route' => 'consulta_operacional']) }}" class="md:w-1/2 lg:w-1/2 h-60 sm:px-2 md:px-2 lg:px-4 w-full p-2">
        <div class="bg-white text-gray-800 p-4 rounded-lg shadow h-full flex flex-col items-center justify-center hover:bg-gray-600 hover:text-white">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/>
                <line x1="16.5" y1="16.5" x2="21" y2="21" stroke="currentColor" stroke-width="2"/>
            </svg>
            <div class="text-center">
                <h4 class="font-bold text-lg mb-2">CONSULTA TÉCNICA OPERACIONAL</h4>
                <p class="text-sm ">Consultas, reportes y mapas de actividades operacionales</p>
            </div>
        </div>
    </a>
    <a href="{{ route('set_admin_redirect', ['route' => 'administracion']) }}" class="md:w-1/2 lg:w-1/2 h-60 sm:px-2 md:px-2 lg:px-4 w-full p-2">
        <div class="bg-slate-700 text-white p-4 rounded-lg shadow h-full flex flex-col items-center justify-center hover:bg-gray-600    ">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="50" height="50">
            <circle cx="46" cy="47" r="20" fill="white"></circle>
            <path d="M78.5,40.5l-5.2-3.1c-0.3-1.8-0.8-3.5-1.5-5.1l3.1-5.2c0.8-1.3,0.5-3-0.7-4.1l-4.3-4.3c-1.1-1.1-2.8-1.4-4.1-0.7
            l-5.2,3.1c-1.6-0.7-3.3-1.2-5.1-1.5l-3.1-5.2c-0.8-1.3-2.3-2-3.8-2h-6.1c-1.6,0-3,0.8-3.8,2l-3.1,5.2c-1.8,0.3-3.5,0.8-5.1,1.5
            l-5.2-3.1c-1.3-0.8-3-0.5-4.1,0.7l-4.3,4.3c-1.1,1.1-1.4,2.8-0.7,4.1l3.1,5.2c-0.7,1.6-1.2,3.3-1.5,5.1l-5.2,3.1
            c-1.3,0.8-2,2.3-2,3.8v6.1c0,1.6,0.8,3,2,3.8l5.2,3.1c0.3,1.8,0.8,3.5,1.5,5.1l-3.1,5.2c-0.8,1.3-0.5,3,0.7,4.1l4.3,4.3
            c1.1,1.1,2.8,1.4,4.1,0.7l5.2-3.1c1.6,0.7,3.3,1.2,5.1,1.5l3.1,5.2c0.8,1.3,2.3,2,3.8,2h6.1c1.6,0,3-0.8,3.8-2l3.1-5.2
            c1.20-0.3,3.5-0.8,5.1-1.5l5.2,3.1c1.3,0.8,3,0.5,4.1-0.7l4.3-4.3c1.1-1.1,1.4-2.8,0.7-4.1l-3.1-5.2c0.7-1.6,1.2-3.3,1.5-5.1
            l5.2-3.1c1.3-0.8,2-2.3,2-3.8v-6.1C89.5,62.8,88.7,61.3,87.5,60.5z M66.5,67.5c-11.3,11.3-29.6,11.3-40.9,0s-11.3-29.6,0-40.9
            s29.6-11.3,40.9,0C76.8,40.9,76.8,59.2,65.5,70.5z" fill="white"></path>
            </svg>
            <div class="text-center">
                <h4 class="font-bold text-lg mb-2">ADMINISTRACIÓN</h4>
                <p class="text-sm text-slate-300">Control de Usuarios y Privilegios</p>
            </div>
        </div>
    </a>
</div>