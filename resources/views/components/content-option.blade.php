<div x-ref="map">
    <div x-show="selectOption === 'layers'" class="row">
        <template x-for="(type, index) in typeLayers" :key="index">
                <div>
                    <div @click="openLayerGroup(index)" class="cursor-pointer px-4 py-2 bg-gray-100 rounded-md mb-2 flex justify-between items-center">
                        <span x-text="type" class="text-sm font-medium text-slate-700"></span>
                        <i class="fa-solid fa-chevron-down ml-auto"></i>
                    </div>
                    <ul x-show="openLayersGroup[index]" class="mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2  overflow-y-auto max-h-[400px]">
                        <template x-for="(layer, _index) in wmsLayers" :key="_index">
                                <template x-if="layer.get('typeLayer') === type && (layer.get('exist') === undefined || layer.get('exist'))">
                                    <li class="flex items-center justify-between px-2 py-1">
                                        <div class="flex items-center">
                                            <div x-id="['wms-layer-checkbox']">
                                                <label x-bind:for="$id('wms-layer-checkbox')" class="flex items-center">
                                                    <input type="checkbox" x-bind:checked="layer.getVisible()"
                                                    x-show="(layer.get('disabled') === undefined || !layer.get('disabled'))"
                                                    x-bind:id="$id('wms-layer-checkbox')"
                                                    x-on:change="toggleLayerVisibility(layer)"
                                                    class="rounded border-slate-300 text-[#3369A1] shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                                    <span class="ml-2 text-sm text-slate-600" x-text="layer.get('label')"></span>
                                                </label>
                                            </div>
                                        </div>
                                        <template x-if="layer?.get('image') && (layer.get('imagenVisible') === undefined || layer.get('imagenVisible'))">
                                            <img class="w-4" x-bind:src="`{{ asset('images/styles') }}/${layer.get('image')}`">
                                        </template>
                                        <div x-show="!layer.get('image')">
                                            <input type="color" name="colorPicker" id="colorPicker"  
                                            x-model="layerColors[_index]"
                                            @change="toogleChangeColor(layerColors[_index],layer)"
                                            x-bind:class="'w-4 ' + layer.get('styleRounded')" 
                                            x-bind:style="'cursor: pointer'">
                                        </div>
                                    </li>
                                </template>
                        </template>
                    </ul>
                </div>
        </template>
    </div>
    <div x-show="selectOption === 'search'" class="row">
        <ul class="mt-2 rounded-md border border-slate-300 bg-white p-2 space-y-2">
            <div class="space-y-2">
                <!-- Categoría -->
                <div class="flex items-center">
                    <div class="w-full">
                        <x-label for="category" :value="__('Capas')" />
                        <select id="category" name="category" 
                        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" 
                        x-bind:class="errors.category_name ? 'border-red-500' : ''"
                        x-model="category_name" x-on:change="changeCategory">
                            <option value='' selected>Elige Categoría</option>
                            <template x-for="layer in categoryList" :key="layer.layer">
                                <option :value='layer.layer' x-text='layer.label'></option>
                            </template>
                        </select>
                        <p x-show="errors.category_name" class="text-red-500 text-xs mt-1" x-text="errors.category_name"></p>
                    </div>
                </div>
                    
                <!-- Código Comercial -->
                <template x-if="searchData.codigo_comercial.show">
                    <div>
                        <x-label for="codigo_comercial" x-text="searchData.codigo_comercial.label" />
                        <x-input id="codigo_comercial" class="block mt-1 w-full" 
                        x-bind:class="errors?.codigo_comercial ? 'border-red-500' : ''" 
                        type="text" name="codigo_comercial" x-model="searchData.codigo_comercial.value"  maxlength="12" x-on:input="searchData.codigo_comercial.value = searchData.codigo_comercial.value.replace(/[^0-9]/g, '').slice(0, 12)"
                        placeholder="Ingrese solo números (12 dígitos)"/>
                        <p x-show="errors.codigo_comercial" class="text-red-500 text-xs mt-1" x-text="errors.codigo_comercial"></p>
                    </div>
                </template>
                    
                <!-- Suministro Comercial -->
                <template x-if="searchData.suministro_comercial.show">
                    <div>
                        <x-label for="suministro" x-text="searchData.suministro_comercial.label" />
                        <x-input id="suministro" class="block mt-1 w-full"
                            x-bind:class="errors.suministro_comercial ? 'border-red-500' : ''"
                            type="text" name="suministro" x-model="searchData.suministro_comercial.value" maxlength="8" x-on:input="searchData.suministro_comercial.value = searchData.suministro_comercial.value.replace(/[^0-9]/g, '').slice(0, 8)" placeholder="Ingrese solo números" />
                            <p x-show="errors.suministro_comercial" class="text-red-500 text-xs mt-1" x-text="errors.suministro_comercial"></p>
                    </div>
                </template>
                    
                <!-- Nombre Via -->
                <template x-if="searchData.nombre_comercial.show">
                    <div>
                        <x-label for="street_type"  x-text="searchData.tipo_calle.label" />
                        <select 
                            id="street_type" 
                            name="street_type" 
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" 
                            x-bind:class="errors.tipo_calle ? 'border-red-500' : ''"
                            x-model="searchData.tipo_calle.value"
                        >
                            <option value="">Todos</option>
                            <template x-for="type in streetTypeValues" :key="type.codigo">
                                <option :value="type.codigo" x-text="type.valor"></option>
                            </template>
                        </select>
                        <p x-show="errors.tipo_calle" class="text-red-500 text-xs mt-1" x-text="errors.tipo_calle"></p>
                        <x-label for="nombre" x-text="searchData.nombre_comercial.label" />
                        <x-input id="nombre" class="block mt-1 w-full"
                            x-bind:class="errors.nombre_comercial ? 'border-red-500' : ''"
                            type="text" name="nombre" x-model="searchData.nombre_comercial.value" maxlength="48"  x-on:input="searchData.nombre_comercial.value = searchData.nombre_comercial.value.toUpperCase()"  placeholder="Ingrese el nombre de la vía"/>
                        <p x-show="errors.nombre_comercial" class="text-red-500 text-xs mt-1" x-text="errors.nombre_comercial"></p>
                        <x-label for="street_type"  x-text="searchData.tipo_calle.label" />
                        <!-- <select 
                            id="street_type" 
                            name="street_type" 
                            class="block mt-1 w-full" 
                            x-model="searchData.tipo_calle.value"
                        >
                            <option value="">Seleccione un tipo de vía</option>
                            <template x-for="type in streetTypeValues" :key="type.codigo">
                                <option :value="type.codigo" x-text="type.valor"></option>
                            </template>
                        </select> -->
                    </div>
                </template>
                    
                <!-- Número de Medidor -->
                <template x-if="searchData.numero_medidor_comercial.show">
                    <div>
                        <x-label for="numero_medidor" x-text="searchData.numero_medidor_comercial.label" />
                        <x-input id="numero_medidor" class="block mt-1 w-full" 
                        x-bind:class="errors.numero_medidor_comercial ? 'border-red-500' : ''"
                        type="text" name="numero_medidor" x-model="searchData.numero_medidor_comercial.value"  maxlength="8" x-on:input="searchData.numero_medidor_comercial.value = searchData.numero_medidor_comercial.value.replace(/[^0-9]/g, '').slice(0, 8)" placeholder="Ingrese solo números (8 dígitos)"/>
                        <p x-show="errors.numero_medidor_comercial" class="text-red-500 text-xs mt-1" x-text="errors.numero_medidor_comercial"></p>
                    </div>
                </template>
                    
                <!-- Botón Buscar -->
                <template x-if="category_name">
                    <div class="w-full">
                        <label for="search" class="mr-1">Buscar en la tabla</label>
                        <span x-on:click="fetchData()" 
                        style="height:42px;" 
                        class="cursor-pointer text-red-500">
                            <i class="fa-solid fa-search"></i>
                        </span>
                    </div>
                </template>
                
                <div class="flex justify-end">
                    <x-button class="ml-3" x-on:click="getFeatureById(null, true)">
                        {{ __('Buscar') }}
                    </x-button>
                </div>
            </div>
        </ul>
    </div>
    
    <div x-show="selectOption === 'print'" class="row">
        <ul class="mt-2 rounded-md border border-slate-300 bg-white p-2 space-y-2">
            <div>
                <div>
                    <select id="paper-size" class="block mt-1 w-full" x-model="printSize" x-on:change="handleSizeChange">
                        <option value="A4">A4</option>
                        <option value="A3">A3</option>
                        <option value="A2">A2</option>
                        <option value="A1">A1</option>
                        <option value="A0">A0</option>
                    </select>
                </div>
                <div>
                    <select id="scale" class="block mt-1 w-full" x-model="printScale" x-on:change="handleScaleChange">
                        <template x-for="scale in scaleList" :key="scale.key">
                            <option :value='scale.key' x-text='scale.value'></option>
                        </template>
                    </select>
                </div>
            </div>
            <div class="flex justify-end">
                <x-button class="ml-3" x-on:click="capturePrintAreaAndGeneratePDF">
                    {{ __('Imprimir') }}
                </x-button>
            </div>
        </ul>
    </div>
</div>
