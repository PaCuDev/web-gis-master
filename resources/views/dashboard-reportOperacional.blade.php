<x-app-layout>
    <div class="flex h-screen bg-gray-100" style="height: 93vh;" x-data="map" x-init="initComponent()">
        <div x-show="isLoading" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-20 flex flex-col justify-center items-center">
            <div class="sk-circle">
                <div class="sk-circle1 sk-child"></div>
                <div class="sk-circle2 sk-child"></div>
                <div class="sk-circle3 sk-child"></div>
                <div class="sk-circle4 sk-child"></div>
                <div class="sk-circle5 sk-child"></div>
                <div class="sk-circle6 sk-child"></div>
                <div class="sk-circle7 sk-child"></div>
                <div class="sk-circle8 sk-child"></div>
                <div class="sk-circle9 sk-child"></div>
                <div class="sk-circle10 sk-child"></div>
                <div class="sk-circle11 sk-child"></div>
                <div class="sk-circle12 sk-child"></div>
            </div>
            <p class="text-white text-lg text-center mt-4 w-full px-4">Cargando datos...</p>
        </div>
        <!-- Modal para la imagen en tamaño completo -->
        <template x-if="openImage">
            <div @click.self="openImage = false"
                @keydown.escape.window="openImage = false"
                class="fixed inset-0 bg-gray-900 bg-opacity-75 z-50 flex flex-col items-center justify-center p-4 transition-opacity duration-300 ease-in-out">
                
                <!-- Contenedor de la imagen y botones -->
                <div class="relative bg-white p-4 rounded-lg shadow-lg max-w-4xl mx-auto">
                    <!-- Botón de cierre -->
                    <button @click="openImage = false" class="absolute top-2 right-2 bg-red-500 text-white rounded-full w-8 h-8 flex items-center justify-center hover:bg-red-600 transition">
                        ✕
                    </button>

                    <!-- Imagen en tamaño completo -->
                    <img :src="imageSrc" :alt="imageName || 'Imagen completa'" class="max-w-full max-h-[80vh] object-contain rounded-md shadow">

                    <!-- Botón de descarga -->
                    <div class="mt-4 flex justify-center">
                        <a :href="imageSrc" :download="imageName"
                            class="px-4 py-2 bg-green-600 text-white font-semibold rounded-lg shadow hover:bg-green-700 focus:ring-2 focus:ring-green-400 focus:outline-none transition">
                            Descargar Imagen
                        </a>
                    </div>
                </div>
            </div>
        </template>
        <!-- Sidebar -->
        <div class="fixed right-0 sm:right-2 px-2 py-1 mt-4 z-10 text-right">
            <button x-ref="zoomIn" x-on:click="zoomIn"
            class="bg-white border border-gray-300 rounded px-3 py-2 shadow"
            x-init="initTooltip($refs.zoomIn, 'Acercar', { placement: 'bottom' })">
                <i class="fa-solid fa-plus"></i>
            </button>
            <button x-ref="zoomOut" x-on:click="zoomOut"
                class="bg-white border border-gray-300 rounded px-3 py-2 shadow"
                x-init="initTooltip($refs.zoomOut, 'Alejar', { placement: 'bottom' })">
                <i class="fa-solid fa-minus"></i>
            </button>
            <button x-ref="setDefaultPoint" x-on:click="setDefaultPoint"
                class="bg-white border border-gray-300 rounded px-3 py-2 shadow"
                x-init="initTooltip($refs.setDefaultPoint, 'Punto predeterminado', { placement: 'bottom' })">
                <i class="fa-regular fa-hand-point-up"></i>
            </button>
            <button x-ref="setGeolocalitationGPS" x-on:click="setGeolocalitationGPS"
                class="bg-white border border-gray-300 rounded px-3 py-2 shadow"
                x-init="initTooltip($refs.setGeolocalitationGPS, 'Punto Georeferencial de tu dispositivo', { placement: 'bottom' })">
                <i class="fa-solid fa-location-dot"></i>
            </button>
            <button x-ref="toggleMeasureTool" x-on:click="toggleMeasureTool" 
            :class="measureToolActive ? 'bg-gray-500 text-white' : 'bg-white text-gray-500'" class="px-2 py-2 border border-gray-300 rounded shadow"
            x-init="initTooltip($refs.toggleMeasureTool, 'Medir distancias(metros)', { placement: 'bottom' })">
                <i class="fa-solid fa-ruler-horizontal"></i>
            </button>

            <button x-ref="open" x-on:click="open = !open" 
            class="bg-white px-3 py-2 border border-gray-300 rounded shadow"
            x-init="initTooltip($refs.open, 'Mapas bases', { placement: 'bottom' })">
                <i class="fa-solid fa-layer-group"></i>
            </button>

            <button x-ref="showDetailData" x-on:click="showDetailData" 
            :class="openData ? 'bg-gray-500 text-white' : 'bg-white text-gray-500'" class="px-3 py-2 border border-gray-300 rounded shadow"
            x-init="initTooltip($refs.showDetailData, 'Información del elemento seleccionado', { placement: 'bottom' })">
                <i class="fa-solid fa-circle-info ml-auto"></i>
            </button>
                    
            <div x-show="open" x-on:click.outside="open = false" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform scale-95"
                    x-transition:enter-end="opacity-100 transform scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="opacity-100 transform scale-100"
                    x-transition:leave-end="opacity-0 transform scale-95"
                    class="absolute right-0 mt-2 w-56 bg-white border border-gray-300 rounded shadow-lg z-10">
                <div class="px-4 py-2">
                    <div class="space-y-2">
                        <template x-for="(baseMap, index) in baseMaps" :key="index">
                            <li class="flex items-center justify-between px-2 py-1">
                                <div class="flex items-center">
                                    <div>
                                        <label class="flex items-center">
                                            <input type="checkbox" x-bind:checked="baseMap.visible"
                                            x-on:change="changeBaseMap($event,baseMap)"
                                            class="rounded border-slate-300 text-[#3369A1] shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                            <span class="ml-2 text-sm text-slate-600" x-text="baseMap.label"></span>
                                        </label>
                                    </div>
                                </div>
                            </li>
                        </template>
                    </div>
                </div>
            </div>

            <div 
                x-show="openData" 
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 transform scale-95"
                x-transition:enter-end="opacity-100 transform scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-95"
                class="right-0 top-0 z-10 w-full sm:w-[550px] bg-white shadow-md"
            >
                <div class="mt-2">
                    <!-- Añadir desplazamiento horizontal en pantallas pequeñas -->
                    <div class="overflow-x-auto overflow-y-auto max-h-78" style="height: 500px;">
                        <table class="min-w-full table-auto text-sm text-left text-gray-500">
                            <tbody>
                                <!-- Mostrar mensaje si ListDataElement está vacío -->
                                <template x-if="Object.keys(ListDataElement).length === 0">
                                    <tr>
                                        <td colspan="2" class="p-0">
                                            <div class="flex items-center justify-center py-16">
                                                <p class="text-gray-500 italic text-lg">
                                                    No hay información registrada
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </template>

                                <!-- Iterar si hay datos -->
                                <template x-for="[property, value] in Object.entries(ListDataElement)" :key="property">
                                    <tr x-show="value" class="hover:bg-gray-50">
                                        <!-- Propiedad -->
                                        <td class="px-3 py-2 font-medium text-gray-900 break-words" x-text="property"></td>

                                        <!-- Imagen -->
                                        <template x-if="fieldsImg.includes(property)">
                                            <td class="px-3 py-2 text-right">
                                                <img x-show="value?.status" :src="value?.urlData" alt="Imagen"
                                                    class="w-12 h-12 object-cover rounded shadow cursor-pointer ml-auto"
                                                    @click="openImage = true; imageSrc = value?.urlData; imageName = value?.fileName">
                                                <p x-show="!value?.status" class="text-red-600 font-semibold">No disponible</p>
                                            </td>
                                        </template>

                                        <!-- Valores normales -->
                                        <template x-if="property !== 'Imagen Ficha Tecnica'">
                                            <td class="px-3 py-2 break-words text-right max-w-[200px] whitespace-normal" x-text="value"></td>
                                        </template>
                                    </tr>
                                </template>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
        
        <div  class="fixed flex-grow-0 flex-shrink-0 flex flex-col z-10 ml-2" style="margin-top:-1px;transform: translateY(50%);border-radius: 10px;" >   
             <aside id="default-sidebar">
                <div class="h-full px-1 overflow-y-auto dark:bg-gray-800" style="border-radius: 6px;">
                    <div>
                        <ul class="font-medium flex flex-col">
                            <template x-for="(option, index) in menuOptions" :key="index">
                                <li>
                                    <button :class="option.toogle ? 'bg-custom-green text-white' : 'text-dark bg-white'" 
                                    class="border border-gray-300 rounded px-3 py-2 shadow" 
                                    x-on:click.prevent="setOptionToggle(index)">
                                        <i x-bind:class="'fa-solid fa-'+ option.icon +' text-sm'"></i>
                                    </button>
                                    <div x-show="option.toogle" x-transition:enter="transition-opacity duration-300"
                                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                    x-transition:leave="transition-opacity duration-300" x-transition:leave-start="opacity-100"
                                    x-transition:leave-end="opacity-0">
                                    <div class="absolute rounded-md bg-white p-2 mt-2" style="position: fixed;box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1);width: 350px;">
                                            <div class="row"  >
                                                <div class="col-12" >
                                                    <x-content-option-reporte></x-content-option-reporte>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>
             </aside>
        </div>

        <div id="popup" class="ol-popup" style="display: none;">
            <a href="#" id="popup-closer" class="ol-popup-closer"></a>
            <div id="popup-content"></div>
        </div>

        <x-modal-customize :openModal="'openModalData'" title="Título del Modal">
            <div>
                <x-slot name="title">
                    <span><strong class="text-uppercase" x-text="labelModalData"></strong></span>
                </x-slot>
                <template x-if="modalFilter.diametro.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="diametro" class="font-medium text-md text-gray-700 w-1/2">DIAMETRO(mm)</label>
                        <select id="diametro" name="diametro" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.diametro.value">
                            <option value='' selected>Elige Diametro</option>
                            <template x-for="(layer, index) in diametroList" :key="layer.iddiametro">
                                <option :value='layer.iddiametro' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.tiponolineal.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="tiponolineal" class="font-medium text-md text-gray-700 w-1/2">TIPO</label>
                        <select id="tiponolineal" name="tiponolineal" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.tiponolineal.value">
                            <option value='' selected>Elige Tipo</option>
                            <template x-for="(layer, index) in TipoNoLinealList" :key="layer.codigo">
                                <option :value='layer.codigo' x-text='layer.valor'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.fecha_inicio.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="fecha_inicio" class="font-medium text-md text-gray-700 w-1/2">FECHA INICIO</label>
                        <x-input id="fecha_inicio" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" type="date" name="fecha_inicio" x-model="modalFilter.fecha_inicio.value"/>
                    </div>
                </template>
                <template x-if="modalFilter.fecha_fin.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="fecha_fin" class="font-medium text-md text-gray-700 w-1/2">FECHA FIN</label>
                        <x-input id="fecha_fin" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" type="date" name="fecha_fin" x-model="modalFilter.fecha_fin.value"/>
                    </div>
                </template>
                <template x-if="modalFilter.reporte.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="reporte" class="font-medium text-md text-gray-700 w-1/2">Reporte</label>
                        <select id="reporte" name="reporte" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.reporte.value">
                            <option value='' selected>Elige Reporte</option>
                            <template x-for="(layer, index) in ReportList" :key="layer.idreporte">
                                <option :value='layer.idreporte' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.ptar.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md  bg-white p-2 text-center">
                        <label for="ptar" class="font-medium text-md text-gray-700 w">A CONTINUACIÓN DAR LA OPCION BUSCAR</label>
                    </div>
                </template>
                <template x-if="modalFilter.material.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="material" class="font-medium text-md text-gray-700 w-1/2">MATERIAL</label>
                        <select id="material" name="material" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.material.value">
                            <option value='' selected>Elige Material</option>
                            <template x-for="(layer, index) in materialList" :key="layer.idmaterial">
                                <option :value='layer.idmaterial' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.tipoRed.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="tipoRed" class="font-medium text-md text-gray-700 w-1/2">TIPO DE RED</label>
                        <select id="tipoRed" name="tipoRed" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.tipoRed.value">
                            <option value='' selected>Elige tipo de red</option>
                            <template x-for="(layer, index) in tipoRedList" :key="layer.idtipored">
                                <option :value='layer.idtipored' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.tipoElemento.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="tipoElemento" class="font-medium text-md text-gray-700 w-1/2">TIPO DE ELEMENTO</label>
                        <select id="tipoElemento" name="tipoElemento" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.tipoElemento.value">
                            <option value='' selected>Elige Tipo de Elemento</option>
                            <template x-for="(layer, index) in tipoElementoList" :key="layer.codigotipo">
                                <option :value='layer.codigotipo' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.rangoAntiguedad.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="rangoAntiguedad" class="font-medium text-md text-gray-700 w-1/2">RANGO DE ANTIGÜEDAD(Años)</label>
                        <select id="rangoAntiguedad" name="rangoAntiguedad" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.rangoAntiguedad.value">
                            <option value='' selected>Elige Rango de Antigüedad</option>
                            <template x-for="(layer, index) in rangoProfundidadList" :key="layer.idrango">
                                <option :value='layer.idrango' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.rangoProfundidad.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="rangoProfundidad" class="font-medium text-md text-gray-700 w-1/2">RANGO DE PROFUNDIDAD(m)</label>
                        <select id="rangoProfundidad" name="rangoProfundidad" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.rangoProfundidad.value">
                            <option value='' selected>Elige Rango de Profundidad</option>
                            <template x-for="(layer, index) in rangoProfundidadList" :key="layer.idrango">
                                <option :value='layer.idrango' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.distritoCod.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="distritoCod" class="font-medium text-md text-gray-700 w-1/2">DISTRITO COD</label>
                        <select id="distritoCod" name="distritoCod" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.distritoCod.value" x-on:change="sectorCodLayers($event);">
                            <option value='' selected>Elige Distrito Cod</option>
                            <template x-for="(layer, index) in distritoCodList" :key="layer.distritocod">
                                <option :value='layer.distritocod' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.sectorCod.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="sectorCod" class="font-medium text-md text-gray-700 w-1/2">SECTOR COD</label>
                        <select id="sectorCod" name="sectorCod" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.sectorCod.value" x-on:change="manzanaCodLayers($event);">
                            <option value='' selected>Elige Sector Cod</option>
                            <template x-for="(layer, index) in sectorCodList" :key="layer.sectorcod">
                                <option :value='layer.sectorcod' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.manzanaCod.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="manzanaCod" class="font-medium text-md text-gray-700 w-1/2">MANZANA COD</label>
                        <select id="manzanaCod" name="manzanaCod" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.manzanaCod.value" x-on:change="cornerCodLayers($event);">
                            <option value='' selected>Elige Manzana Cod</option>
                            <template x-for="(layer, index) in manzanaCodList" :key="layer.manzanacod">
                                <option :value='layer.manzanacod' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.cornerCod.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="cornerCod" class="font-medium text-md text-gray-700 w-1/2">ESQUINA COD</label>
                        <select id="cornerCod" name="cornerCod" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.cornerCod.value">
                            <option value='' selected>Elige Esquina Cod</option>
                            <template x-for="(layer, index) in cornerCodList" :key="layer.cornercod">
                                <option :value='layer.cornercod' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.estado.show" class="relative overflow-x-auto">
                    <div class="w flex items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-center">
                        <label for="estado" class="font-medium text-md text-gray-700 w-1/2">ESTADO</label>
                        <select id="estado" name="estado" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm  mt-1 w-1/2 text-center" x-model="modalFilter.estado.value">
                            <option value='' selected>Elige Estado</option>
                            <template x-for="(layer, index) in estadoList" :key="layer.idestado">
                                <option :value='layer.idestado' x-text='layer.nombre'></option>
                            </template>
                        </select>
                    </div>
                </template>
                <template x-if="modalFilter.visualizarpdf.show" class="relative overflow-x-auto">
                    <div class="w items-center justify-between mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 text-right w-full min-h-[50vh]">
                        <button x-ref="generatePDF()" x-on:click="generatePDF" class="bg-red-500 border border-gray-500 rounded ml-2 px-4 py-1 shadow">
                            <i class="fa-regular fa-file-pdf text-white"></i>
                        </button>
                        <button x-ref="generarExcel()" x-on:click="generarExcel" class="bg-green-500 border border-gray-700 rounded ml-2 px-4 py-1 shadow">
                            <i class="fa-solid fa-file-csv text-white"></i>
                        </button>
                        <iframe id="pdfFrame" class="w-full min-h-[50vh]" frameborder="0"></iframe>
                    </div>
                </template>
                <x-slot name="footer_button">
                    <x-button class="ml-3" x-on:click="getDataToReport" x-show="shouldShowFooterButton">
                        {{ __('Buscar') }}
                    </x-button>
                </x-slot>
            </div>
        </x-modal-customize>

        <!-- Main Content -->
        <div class="flex-grow w-10/12">
            <div class="bg-white shadow-xl rounded-lg">
                <x-map />
            </div>
        </div>
        
    </div>
    @once
        @push('styles')
            @vite(['resources/css/components/map.css'])
        @endpush
        @push('scripts')
            @vite(['resources/js/components/map_report_operacional.js'])
        @endpush
    @endonce
</x-app-layout>
