<div x-ref="map">
    <div x-show="selectOption === 'reportC'" class="row">
        <template x-for="(type, index) in typeLayers" :key="index">
            <div>
                <div @click="openLayerGroup(index)"
                    class="cursor-pointer px-4 py-2 bg-gray-100 rounded-md mb-2 flex justify-between items-center">
                    <span x-text="type" class="text-sm font-medium text-slate-700"></span>
                    <i class="fa-solid fa-chevron-down ml-auto"></i>
                </div>
                <ul x-show="openLayersGroup[index]"
                    class="mt-2 mb-2 space-y-1 rounded-md border border-slate-300 bg-white p-2 overflow-y-auto max-h-[400px]">
                    <template x-for="(layer, _index) in wmsLayersBase" :key="_index">
                        <template
                            x-if="layer.get('typeLayer') === type && (layer.get('exist') === undefined || layer.get('exist'))">
                            <li class="flex items-center justify-between px-2 py-1">
                                <div class="flex items-center">
                                    <div x-id="['wms-layer-checkbox']">
                                        <label x-bind:for="$id('wms-layer-checkbox')" class="flex items-center">
                                            <input type="checkbox" x-bind:checked="layer.getVisible()"
                                                x-show="(layer.get('disabled') === undefined || !layer.get('disabled'))"
                                                x-bind:id="$id('wms-layer-checkbox')"
                                                x-on:change="toggleLayerVisibility(layer)"
                                                class="rounded border-slate-300 text-[#3369A1] shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                            <span class="ml-2 text-sm text-slate-600"
                                                x-text="layer.get('label')"></span>
                                        </label>
                                    </div>
                                </div>
                                <template
                                    x-if="layer?.get('image') && (layer.get('imagenVisible') === undefined || layer.get('imagenVisible'))">
                                    <img class="w-4"
                                        x-bind:src="`{{ asset('images/styles') }}/${layer.get('image')}`">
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
                    <template x-for="(layer, _index) in wmsLayers" :key="_index">
                        <template x-if="layer.typeLayer === type">
                            <li class="flex items-center justify-between px-2 py-1">
                                <div class="flex items-center">
                                    <label class="flex items-center">
                                        <x-button x-on:click="getDataModalSector(layer, _index)"
                                            x-bind:class="layer.isSelected ? 'bg-red-500 text-white' : 'bg-custom-green text-white'">
                                            <i class="fa-solid fa-location-arrow"></i>
                                        </x-button>
                                        <button x-on:click="getVisualizarPDF(layer, _index)"
                                            x-show="vectorLayerSelected && layer.isSelected"
                                            class="bg-white border border-gray-300 rounded ml-2 px-4 py-1 shadow">
                                            <i class="fa fa-search"></i>
                                        </button>
                                        <span class="ml-2 text-sm text-slate-600" x-text="layer.label"></span>
                                    </label>
                                </div>
                            </li>
                        </template>
                    </template>
                </ul>
            </div>
        </template>
    </div>
</div>
