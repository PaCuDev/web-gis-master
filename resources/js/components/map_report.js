import Map from "ol/Map.js";
import View from "ol/View.js";
import {
    Tile as TileLayer,
    Vector as VectorLayer
} from 'ol/layer.js';
import TileJSON from "ol/source/TileJSON";
import XYZ from "ol/source/XYZ";
import OSM from "ol/source/OSM.js";
import Vector from "ol/source/Vector.js";
import { Draw, Modify, Translate } from 'ol/interaction'
import Collection from 'ol/Collection'
import Overlay from "ol/Overlay.js";
import { Style, Fill, Stroke, Circle } from 'ol/style.js'
import { getLength } from 'ol/sphere'
import { LineString, Polygon } from 'ol/geom'
import { defaults } from 'ol/control'
import {fromLonLat} from 'ol/proj';
import {all} from 'ol/loadingstrategy'
import { GeoJSON } from 'ol/format'
import { ZARUMILLA_POINT, ZOOM, GROUP_REP_COMERCIAL, GROUP_MAP_COMERCIAL, DEFAULT_SCALE_DPI, INCHES_PER_METER, SIZE_DIMENSION_SHEET, ZOOM_LEVEL_RESOLUTION, GROUP_GEOREFERENCIA } from '../const/map';
import { ALL_LAYER_BASE_REPORT_COMERCIAL, KEY_API_MAPTILE, LAYER_LOTES, LAYER_MANZANAS } from '../utils/layers'
import { parseSectorList, calculateResolution, setFileName, setFileNameExcel, hexToRgba, getPriorityData, getFieldsProperties, getContentData, getScaleList, getParseForId, getParseForIdCycle, getFiltersFieldsReport, removeZFromFeatureCollection, resetModalFilter } from '../utils/parse'
import { TileWMS } from "ol/source";
import Feature from 'ol/Feature'
import { getLayerData, postDataApiList, getStyleData, getDataApiSunass } from '../services/layers'
import { POLYGON, POINT } from '../services/const'
import { changeLayerColor } from '../utils/styles'

document.addEventListener("alpine:init", () => {

    const zarumillaPoint_ = fromLonLat(ZARUMILLA_POINT);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Definir el store global
    Alpine.store("navbar", {
        title: "Consulta Comercial", // Valor inicial
    });
    
    Alpine.data("map", function () {
        return {
            selectOption: 'layers',
            open: false,
            navbarTitler: 'Consulta Comercial',
            map: {},
            view: {},
            baseLayers: {},
            baseMap: 'mapTiler',
            vectorLayer: null,
            vectorLayerArea: null,
            draw: null,
            measureToolActive: false,
            showPrintActive: false,
            lastElementLayer: null,
            tooltip: null,
            tooltipElement: null,
            wmsLayers: [],
            wmsLayersBase: [],
            wmsLayersInfo: [],
            categoryList: [],
            layerActive : [],
            layerColors: [],
            typeLayers: [
                GROUP_REP_COMERCIAL,
                GROUP_MAP_COMERCIAL,
                GROUP_GEOREFERENCIA
            ],
            openLayersGroup: [],
            menuOptions: [
                {
                    option: 'reportC',
                    toogle: false,
                    icon: 'list-alt',
                    label: 'Reporte Comercial'
                }
            ],
            showTooltip: false,
            tooltipX: 0,
            tooltipY: 0,
            tooltipText: '',
            featureId: '',
            categoria_catastral: '',
            sector_catastral: '',
            headerTable: [],
            contentTable: [],
            labelModalData: '',
            openModalData: false,
            openReportAtipic: false,
            ListDataElement: {},
            styleColor: '',
            openData: false,
            printScale: 500,
            printSize: 'A4', 
            scaleList: [],
            baseMaps: [
                {value: 'mapTiler', label: 'Map Tiler', visible: true},
                {value: 'worldImagery', label: 'World Imagery', visible: false},
                {value: 'osm', label: 'Open Street Map', visible: false},
                {value: 'topo', label: 'Topo', visible: false},
            ],
            modalFilter: {
                province: {
                    value: '',
                    show: false
                },
                district: {
                    value: '',
                    show: false
                },
                sector: {
                    value: '',
                    show: false
                },
                manzana: {
                    value: '',
                    show: false
                },
                ciclo: {
                    value: '',
                    show: false
                },
                periodo: {
                    value: '',
                    show: false
                },
                categoria: {
                    value: '',
                    show: false
                },
                categorias: {
                    value: '',
                    show: false
                },
                porcentaje: {
                    value: '',
                    show: false
                },
                sucursal: {
                    value: '',
                    show: false
                },
                localidad: {
                    value: '',
                    show: false
                },
                fecha_inicio: {
                    value: '',
                    show: false
                },
                fecha_fin: {
                    value: '',
                    show: false
                },
                nro_meses: {
                    value: '',
                    show: false
                },
                rango_mayor: {
                    value: '',
                    show: false
                },
                rango_menor: {
                    value: '',
                    show: false
                },
                ruta: {
                    value: '',
                    show: false
                },
                visualizarpdf: {
                    value: '',
                    show: false
                }
            },
            endPoint: '',
            provinceList: [],
            districtList: [],
            localeList: [],
            rutaList: [],
            sectorList: [],
            ManzanaList: [],
            cycleList: [],
            categoryList: [],
            sucursalList: [
            ],
            periodList: [],
            vectorLayerSelected: null,
            vectorSourceSelected: null,
            filterFields: [],
            usedFilterFields: false,
            uriReport: {},
            indexReport: null,
            typeFeature: '',
            changeLocale: '',
            withoutPdfTable: false,
            defaultStyle: null,
            isLoading: false,
            shouldShowFooterButton: true,
            mapBaseSelected: null,
            initComponent() {
                const targetScale = 5000;
                const targetResolution = calculateResolution(targetScale);
                console.log({targetResolution});
                this.view = new View({
                    center: zarumillaPoint_,
                    zoom: ZOOM
                });

                this.baseLayers = {
                    mapTiler: new TileLayer({
                        source: new TileJSON({
                            url: `https://api.maptiler.com/maps/streets-v2/tiles.json?key=${KEY_API_MAPTILE}`,
                            attributions: '@mapTiler',
                            crossOrigin: 'anonymous'
                        })
                    }),
                    topo: new TileLayer({
                        source: new TileJSON({
                            url: `https://api.maptiler.com/maps/topo-v2/tiles.json?key=${KEY_API_MAPTILE}`,
                            attributions: '@Topo',
                            crossOrigin: 'anonymous'
                        })
                    }),
                    worldImagery: new TileLayer({
                        source: new TileJSON({
                            url: `https://api.maptiler.com/maps/satellite/tiles.json?key=${KEY_API_MAPTILE}`,
                            attributions: '@Satellite',
                            crossOrigin: 'anonymous'
                        })
                    }),
                    osm: new TileLayer({
                        source: new TileJSON({
                            url: `https://api.maptiler.com/maps/openstreetmap/tiles.json?key=${KEY_API_MAPTILE}`,
                            attributions: '@OpenStreetMap',
                            crossOrigin: 'anonymous'
                        })
                    })
                };

                this.mapBaseSelected = this.baseLayers[this.baseMap];

                this.map = new Map({
                    target: this.$refs.map,
                    layers: [this.mapBaseSelected],
                    view: this.view,
                    overlays: [
                        new Overlay({
                            id: 'info',
                            element: this.$refs.popup,
                            stopEvent: true,
                        }),
                    ],
                    controls: defaults({
                        zoom: false,
                    }),
                });

                this.wmsLayers = ALL_LAYER_BASE_REPORT_COMERCIAL
                this.wmsLayers.map((layer) => layer.isSelected = false)
                // --- Agregando capas bases
                this.map.addLayer(LAYER_LOTES)
                this.map.addLayer(LAYER_MANZANAS)
                // ---
                this.wmsLayersBase = this.map.getLayers().getArray()
                .filter(layer => layer.getSource() instanceof TileWMS)
                .map(layer => {
                    this.layerColors.push(layer.get('styleColor') || '#fff');
                    layer.setVisible(true)
                    return layer;
                });
                this.map.getView().setResolution(targetResolution);
                this.initShowLabelElement();
                this.scaleList = getScaleList();
            },
            initDrawVector(){
                //Add measure rule
                const source = new Vector();
                this.vectorLayer = new VectorLayer({
                    source: source,
                    visible: true,
                    style: new Style({
                        fill: new Fill({
                            color: 'rgba(255, 255, 255, 0.5)'
                        }),
                        stroke: new Stroke({
                            color: '#ffcc33',
                            width: 2
                        }),
                        image: new Circle({
                            radius: 7,
                            fill: new Fill({
                                color: '#ffcc33'
                            })
                        })
                    })
                });
                this.map.addLayer(this.vectorLayer);
            },
            handleScaleChange() {
                this.updatePrintArea();
            },
            handleSizeChange() {
                this.updatePrintArea();
            },
            updatePrintArea() {
                const [width, height] = SIZE_DIMENSION_SHEET[this.printSize];
                if(this.vectorLayerArea?.getSource()) this.vectorLayerArea.getSource().clear(); 
                this.initDrawInteractionArea(this.printScale, width, height);
            },
            openLayerGroup(index){
                if(this.openLayersGroup[index]) {
                    this.openLayersGroup[index] = !this.openLayersGroup[index]
                    return
                }
                this.openLayersGroup = Array(this.typeLayers.length).fill(false);
                this.openLayersGroup[index] = !this.openLayersGroup[index]
            },
            setDefaultPoint() {                   
                 this.view.animate({
                     center: zarumillaPoint_,
                     duration: 500,
                     zoom: ZOOM,
                 });
            },
            zoomIn() {
                let zoom = this.view.getZoom();
                this.view.animate({ zoom: zoom + 1, duration: 300 })
            },
            zoomOut() {
                let zoom = this.view.getZoom();
                this.view.animate({ zoom: zoom - 1, duration: 300 })
            },
            setGeolocalitationGPS() {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition((position) => {
                        const userCoords = fromLonLat([position.coords.longitude, position.coords.latitude]);
                        this.view.setCenter(userCoords);
                        this.view.setZoom(ZOOM);
                    }, (error) => {
                        console.error("Error al obtener la ubicación", error);
                    });
                } else {
                    alert("La geolocalización no es soportada por este navegador.");
                }
            },
            changeBaseMap(event,baseMap) {
                
                const {target : {checked}} = event
                const { value } = baseMap;

                this.baseMaps.filter((baseMap) => baseMap.value === value).map((element) => { element.visible = checked })
                const mapBlank = this.baseMaps.filter((baseMap) => baseMap?.visible)

                const layerVisible = this.wmsLayersBase

                if(!mapBlank.length) {
                    this.map.getLayers().removeAt(0); 
                    return;
                }

                this.baseMaps.map((baseMap) => {
                    baseMap.visible = baseMap.value == value
                })

                this.map.getLayers().removeAt(0); 
                this.baseMaps.map((baseMap) => {
                    baseMap.visible = baseMap.value == value
                })

                this.map.getLayers().setAt(0, this.baseLayers[value]); 

                if (layerVisible.length >= 1) {
                    this.map.getLayers().setAt(1, layerVisible[0]);
                    if (layerVisible.length > 1) this.map.getLayers().setAt(2, layerVisible[1]);
                }
                

            },

            initDrawInteraction() {
                this.draw = new Draw({
                    source: this.vectorLayer.getSource(),
                    type: 'LineString',
                    style: new Style({
                        stroke: new Stroke({
                            color: 'rgb(132, 25, 137, 1)',
                            lineDash: [10, 10],
                            width: 3
                        })
                    })
                });

                this.draw.on('drawstart', (event) => {
                    this.vectorLayer.getSource().clear(); 
                    let geometry = event.feature.getGeometry();
                    geometry.on('change', () => {
                        let coordinates = geometry.getCoordinates();
                        let length = getLength(new LineString(coordinates));
                        this.tooltipElement.innerHTML = `<span class="text-violet-950 text-bold text-2xl">${length.toFixed(2)} m</span>`;
                        this.tooltip.setPosition(coordinates[coordinates.length - 1]);
                    });
                });

                this.draw.on('drawend', () => {
                    this.removeTooltip();
                    this.createTooltip(); 
                });
            },

            initDrawInteractionArea(scale = 500, width = 210, height = 297) {

                const resolution = scale / (DEFAULT_SCALE_DPI * INCHES_PER_METER);
                const baseZoomLevel = Math.log2(ZOOM_LEVEL_RESOLUTION / resolution);
                const zoomLevel = baseZoomLevel + 1;
                const view = this.map.getView();
                view.animate({
                    zoom: zoomLevel,
                    duration: 1000, 
                });
                const source = new Vector();
                this.vectorLayerArea = new VectorLayer({
                    source: source,
                    style: new Style({
                        fill: new Fill({
                            color: 'rgba(255, 255, 255, 0)'
                        }),
                        stroke: new Stroke({
                            color: '#ffcc33',
                            width: 4
                        }),
                        image: new Circle({
                            radius: 7,
                            fill: new Fill({
                                color: '#ffcc33'
                            })
                        })
                    })
                });

                this.map.addLayer(this.vectorLayerArea);

                const center = fromLonLat(ZARUMILLA_POINT);
                const halfWidth = (resolution * width) / 2; 
                const halfHeight = (resolution * height) / 2;

                const coordinates = [
                    [center[0] - halfWidth, center[1] - halfHeight],
                    [center[0] + halfWidth, center[1] - halfHeight],
                    [center[0] + halfWidth, center[1] + halfHeight],
                    [center[0] - halfWidth, center[1] + halfHeight],
                    [center[0] - halfWidth, center[1] - halfHeight],
                ];

                const printArea = new Polygon([coordinates]);

                const printAreaFeature = new Feature({
                    geometry: printArea,
                });

                source.addFeature(printAreaFeature);

                const modify = new Modify({ source });
                this.map.addInteraction(modify);

                const translate = new Translate({
                    features: new Collection([printAreaFeature])
                });

                this.map.addInteraction(translate);
            },

            getVisibleLayerPriority(){
                this.wmsLayersInfo = this.wmsLayers.map(layer => {
                    return {
                        source: layer?.getSource ? layer.getSource() : null,
                        showFields: layer?.get ? layer?.get('showFields') : [],
                        priority: 0
                    }
                });
                return this.wmsLayersInfo;
            },

            initShowLabelElement(){

                const popupContainer = document.getElementById('popup');
                const popupContent = document.getElementById('popup-content');
                const popupCloser = document.getElementById('popup-closer');

                const overlay = new Overlay({
                    element: document.getElementById('popup'),
                    autoPan: true,
                    autoPanAnimation: {
                        duration: 250,
                    },
                });

                this.map.addOverlay(overlay);

                popupCloser.onclick = function () {
                    overlay.setPosition(undefined);
                    popupCloser.blur();
                    popupContainer.style.display = 'none';
                    return false;
                };

                this.map.on('singleclick', async (event) => {
                    let arrayDataResponse = []
                    if(this.showPrintActive) return
                    const visibleLayers = this.getVisibleLayerPriority();
                    const viewResolution = (event.map.getView().getResolution())
                    for (const layer of visibleLayers) {
                        const {source, showFields, priority} = layer
                        const url = source?.getFeatureInfoUrl(
                            event.coordinate,
                            viewResolution,
                            'EPSG:3857', {
                                'INFO_FORMAT': 'application/json'
                            })
                        if (url) {
                            await fetch(url)
                                .then((response) => response.json())
                                .then((json) => {
                                    if(json.features?.length) arrayDataResponse.push(
                                        {features:json.features, showFields, priority})
                            });
                        }
                    }

                    const showInfoElement = getPriorityData(arrayDataResponse) 

                    if (showInfoElement && showInfoElement.features) {
                            
                        const { features, showFields }= showInfoElement;
                        const { properties } = features[0];
                        const parseProperties = getFieldsProperties(properties,showFields)
                        popupContent.innerHTML = getContentData(parseProperties)
                        overlay.setPosition(event.coordinate);
                        popupContainer.style.display = 'block';
                       
                    } else {
                        popupContainer.style.display = 'none';
                    }
                  });

            },

            createTooltip() {
                this.tooltipElement = document.createElement('div');
                this.tooltipElement.className = 'ol-tooltip';
                this.tooltip = new Overlay({
                    id : 'tooltip-measure',
                    element: this.tooltipElement,
                    offset: [15, 0],
                    positioning: 'center-left'
                });
                this.map.addOverlay(this.tooltip);
            },

            toggleMeasureTool() {
                if (this.measureToolActive) {
                    this.map.removeInteraction(this.draw);
                    this.measureToolActive = false;
                    this.vectorLayer.getSource().clear(); 
                } else {
                    this.initDrawVector();
                    this.initDrawInteraction();
                    this.map.addInteraction(this.draw);
                    this.createTooltip(); 
                    this.measureToolActive = true;
                }
            },

            removeTooltip(){
                const overlay = this.map.getOverlayById('tooltip-measure');
                if (overlay) {
                    overlay.getElement().style.display = 'none';
                }
            },

            toggleLayerVisibility(layer) {
                const popupContainer = document.getElementById('popup');
                popupContainer.style.display = 'none';
                this.getVisibleLayerPriority();
                layer.setVisible(!layer.getVisible());
            },

            setOptionToggle(index){
                this.menuOptions[index].toogle = !this.menuOptions[index].toogle
                this.menuOptions.map((option,indexList) => {
                    if(index !== indexList) option.toogle = false
                })
                this.selectOption =  this.menuOptions[index].option
                this.openData = false

                if(this.selectOption === 'print' && !this.showPrintActive) {
                    this.showPrintActive = true;
                    this.initDrawInteractionArea();
                }else{
                    this.showPrintActive = false;
                    if(this.vectorLayerArea?.getSource()) {
                        this.vectorLayerArea.getSource().clear(); 
                    }
                    if(this.lastElementLayer) {
                        this.map.removeLayer(this.lastElementLayer);
                    }
                }
            },

            async capturePrintAreaAndGeneratePDF() {
                const mapCanvas = document.createElement('canvas');
                const mapContext = mapCanvas.getContext('2d');
            
                const size = this.map.getSize();
                mapCanvas.width = size[0];
                mapCanvas.height = size[1];
            
                // Obtener las coordenadas del área de impresión
                const extent = this.vectorLayerArea.getSource().getExtent();
                //x0,y0
                const pixelExtentA = this.map.getPixelFromCoordinate([extent[0], extent[1]]);
                //x1,y1
                const pixelExtentB = this.map.getPixelFromCoordinate([extent[2], extent[3]]);
                
                const layers = document.querySelectorAll('.ol-layer canvas')
                // Dibujar las capas del mapa en el canvas
                Array.prototype.forEach.call(
                    layers,
                    function (canvas) {
                        if (canvas.width > 0) {
                            mapContext.drawImage(canvas, 0, 0);
                        }
                    }
                );
            
                const scaleFactor = 2; // Aumenta este valor para mejorar la calidad
                const clippedCanvas = document.createElement('canvas');
                const clippedContext = clippedCanvas.getContext('2d');

                clippedCanvas.width = (pixelExtentB[0] - pixelExtentA[0]) * scaleFactor;
                clippedCanvas.height = (pixelExtentA[1] - pixelExtentB[1]) * scaleFactor;

                clippedContext.scale(scaleFactor, scaleFactor);

                // Recortar la parte que está dentro del área de impresión
                clippedContext.drawImage(
                    mapCanvas,
                    pixelExtentA[0], pixelExtentB[1], clippedCanvas.width / scaleFactor, clippedCanvas.height / scaleFactor,
                    0, 0, clippedCanvas.width / scaleFactor, clippedCanvas.height / scaleFactor
                );

                // Convertir el canvas recortado a imagen
                const mapImage = clippedCanvas.toDataURL('image/png');

                // Enviar los datos al backend para generar el reporte
                await fetch('/reports-visor', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        mapImage
                    })
                })
                .then(response => response.blob())
                .then(blob => {
                    const link = document.createElement('a');
                    link.href = URL.createObjectURL(blob);
                    link.download = `report-visor-${Date.now()}.pdf`;
                    link.click();
                })
                .catch(error => console.error('Error al generar el reporte:', error));
            },
    
            async getDataModalSector(layer, index) {
            
                const label = layer.label
                const modalValue = layer.modalValue
                const typeFeature = layer.typeFeature
                const withoutPdfTable = layer?.withoutPdfTable ?? null

                if(!modalValue) {
                    Swal.fire({
                        title: 'Mensaje del Sistema',
                        html: `<b>${label}</b> aún no está disponible. Estamos trabajando para habilitarla pronto `,
                        icon: 'info',
                        timer: 3000
                    })
                    return;
                };
                this.shouldShowFooterButton = true;
                this.modalFilter = resetModalFilter(this.modalFilter)
                this.openModalData = true;
                this.labelModalData = label;
                this.changeLocale = ''
                this.withoutPdfTable = withoutPdfTable

                const loadFieldsReport = {
                    'CONEXIONES_NUEVAS': async () => {
                        this.modalFilter.localidad.show = true
                        this.modalFilter.fecha_inicio.show = true
                        this.modalFilter.fecha_fin.show = true
                        this.uriReport = '/data-conexiones-nuevas'
                        this.typeFeature = typeFeature
                        this.endPoint = 'conexiones_nuevas'
                        await this.LocaleLayers();
                    },
                    'ATIPICOS': async () => {
                        this.modalFilter.localidad.show = true
                        this.modalFilter.ciclo.show = true
                        this.modalFilter.periodo.show = true
                        this.uriReport = '/data-usuario-atipicos'
                        this.endPoint = 'atipicosv2'
                        this.typeFeature = typeFeature
                        await this.LocaleLayers();
                    },
                    'USUARIOS_NO_FACTURADOS': async () => {
                        this.modalFilter.localidad.show = true
                        this.modalFilter.ciclo.show = true
                        this.modalFilter.periodo.show = true
                        this.uriReport = '/data-usuario-no-facturado'
                        this.typeFeature = typeFeature
                        this.endPoint = 'no_facturadosv2'
                        await this.LocaleLayers();
                    },
                    'USUARIOS_CON_DEUDA': async () => {
                        this.modalFilter.localidad.show = true
                        this.modalFilter.nro_meses.show = true
                        this.uriReport = '/data-usuario-con-deuda'
                        this.typeFeature = typeFeature
                        this.endPoint = 'deuda_vencida'
                        await this.LocaleLayers();
                    },
                    'PREDIOS_CORTADO_DEUDA': async () => {
                        this.modalFilter.localidad.show = true
                        this.uriReport = '/data-predios-cortado-deuda'
                        this.typeFeature = typeFeature
                        this.endPoint = 'cortado_con_deuda'
                        await this.LocaleLayers();
                    },
                    'INVENTARIO_MEDIDORES': async () => {
                        this.modalFilter.localidad.show = true
                        this.uriReport = '/data-inventario-medidores'
                        this.typeFeature = typeFeature
                        this.endPoint = 'inventario_medidores'
                        await this.LocaleLayers();
                    },
                    'CATASTRO_COMERCIAL': async () => {
                        this.modalFilter.province.show = true
                        this.modalFilter.district.show = true
                        this.modalFilter.localidad.show = true
                        this.modalFilter.sector.show = true
                        this.modalFilter.manzana.show = true
                        this.uriReport = '/data-catastro-comercial'
                        this.typeFeature = typeFeature
                        this.changeLocale = 'SECTOR' 
                        this.endPoint = 'predios_catastro'  
                        await this.provinceLayers();
                    },
                    'ANALISIS_DEUDA': async () => {
                        this.modalFilter.localidad.show = true
                        this.modalFilter.rango_menor.show = true
                        this.modalFilter.rango_mayor.show = true
                        this.uriReport = '/data-analisis-deuda'
                        this.typeFeature = typeFeature
                        this.endPoint = 'deuda_mayor_menor'      
                        await this.LocaleLayers();
                    },
                    'ANALISIS_DEUDA_RECIBO': async () => {
                        this.modalFilter.localidad.show = true
                        this.modalFilter.ciclo.show = true
                        this.modalFilter.periodo.show = true
                        this.modalFilter.rango_menor.show = true
                        this.modalFilter.rango_mayor.show = true
                        this.uriReport = '/data-analisis-deuda-recibo'
                        this.typeFeature = typeFeature
                        this.endPoint = 'recibo_mayor_menorv2'  
                        await this.LocaleLayers();
                    },
                    'CAUSA_NO_LECTURA': async () => {
                        this.modalFilter.localidad.show = true
                        this.modalFilter.ciclo.show = true
                        this.modalFilter.periodo.show = true
                        this.uriReport = '/data-causa-no-lectura'
                        this.typeFeature = typeFeature
                        this.endPoint = 'predios_no_lecturav2'  
                        await this.LocaleLayers();
                    },
                    'GRANDES_CONSUMIDORES': async () => {
                        this.modalFilter.localidad.show = true
                        this.uriReport = '/data-grandes-consumidores'
                        this.typeFeature = typeFeature
                        this.endPoint = 'grandes_consumidores'  
                        await this.LocaleLayers();
                    },
                    'MEDIDORES_MAS_3000': async () => {
                        this.modalFilter.localidad.show = true
                        this.uriReport = '/data-medidores-mas-3000'
                        this.typeFeature = typeFeature
                        this.endPoint = 'medidores_mas_3000'  
                        await this.LocaleLayers();
                    },
                    'MEDIDORES_MENOS_3000': async () => {
                        this.modalFilter.localidad.show = true
                        this.uriReport = '/data-medidores-menos-3000'
                        this.typeFeature = typeFeature
                        this.endPoint = 'medidores_menos_3000'  
                        await this.LocaleLayers();
                    },
                    'PREDIOS_A_CORTE': async () => {
                        this.modalFilter.localidad.show = true
                        this.uriReport = '/data-predios-a-corte'
                        this.typeFeature = typeFeature
                        this.endPoint = 'predios_a_corte'  
                        await this.LocaleLayers();
                    },
                    'PREDIOS_SIN_MEDIDOR': async () => {
                        this.modalFilter.localidad.show = true
                        this.uriReport = '/data-predios-sin-medidor'
                        this.typeFeature = typeFeature
                        this.endPoint = 'carece_medidor'  
                        await this.LocaleLayers();
                    },
                    'RUTAS_LECTURAS': async () => {
                        this.modalFilter.localidad.show = true
                        this.modalFilter.ruta.show = true
                        this.uriReport = '/data-rutas-lectura'
                        this.typeFeature = typeFeature
                        this.changeLocale = 'RUTAS'    
                        this.endPoint = 'mapa_predio_rutas'  
                        await this.LocaleLayers();
                    },
                    'CAMBIO_DE_MEDIDORES': async () => {
                        this.modalFilter.localidad.show = true
                        this.modalFilter.fecha_inicio.show = true
                        this.modalFilter.fecha_fin.show = true
                        this.uriReport = '/data-cambio-de-medidor'
                        this.typeFeature = typeFeature
                        await this.LocaleLayers();
                    },
                    'INCIDENTES_TECNICOS': async () => {
                        this.modalFilter.localidad.show = true
                        this.modalFilter.fecha_inicio.show = true
                        this.modalFilter.fecha_fin.show = true
                        this.uriReport = '/data-incidentes-tecnicos'
                        this.typeFeature = typeFeature
                        await this.LocaleLayers();
                    },
                    'ATIPICOS_PERSISTENTES': async () => {
                        this.modalFilter.localidad.show = true
                        this.modalFilter.ciclo.show = true
                        this.modalFilter.periodo.show = true
                        this.modalFilter.nro_meses.show = true
                        this.uriReport = '/data-atipicos-persistentes'
                        this.typeFeature = typeFeature
                        await this.LocaleLayers();
                    },
                    'CLASIFICACION_DE_PREDIOS': async () => {
                        this.modalFilter.localidad.show = true
                        this.uriReport = '/data-clasificacion-de-predios'
                        this.typeFeature = typeFeature
                        await this.LocaleLayers();
                    },
                    'ATIPICOS_PROMEDIO_CATEGORIA': async () => {
                        this.modalFilter.localidad.show = true
                        this.modalFilter.ciclo.show = true
                        this.modalFilter.periodo.show = true
                        this.modalFilter.categoria.show = true
                        this.modalFilter.porcentaje.show = true
                        this.uriReport = '/data-atipicos-premedio-categoria'
                        this.typeFeature = typeFeature
                        this.endPoint = 'atipicos_promedio_categoriav2'  
                        await this.LocaleLayers();
                    },
                    'POTENCIALES_COSNUMIDORES_FRAUDULENTOS': async () => {
                        this.modalFilter.localidad.show = true
                        this.modalFilter.ciclo.show = true
                        this.modalFilter.periodo.show = true
                        this.modalFilter.categorias.show = true
                        this.uriReport = '/data-potenciales-consumidores-fraudulentos'  
                        this.typeFeature = typeFeature
                        this.endPoint = 'potenciales_fraudulentosv2'  
                        await this.LocaleLayers();
                    }
                }

                loadFieldsReport[modalValue]()
                this.indexReport = index
                
                // await this.disctrictLayers();
                // const { label, filterFields, usedFilterFields } = layer
                // this.filterFields = filterFields
                // this.usedFilterFields = usedFilterFields
            },
            async getVisualizarPDF(layer, index) {
                const label = layer.label
                const modalValue = layer.modalValue
                const withoutPdfTable = layer?.withoutPdfTable ?? null
                if(!modalValue) {
                    Swal.fire({
                        title: 'Mensaje del Sistema',
                        html: `<b>${label}</b> aún no está disponible. Estamos trabajando para habilitarla pronto `,
                        icon: 'info',
                        timer: 3000
                    })
                    return;
                };

                this.modalFilter = resetModalFilter(this.modalFilter)
                this.openModalData = true;
                this.shouldShowFooterButton = false;
                this.labelModalData = label;
                this.changeLocale = ''
                this.withoutPdfTable = withoutPdfTable
                
                this.modalFilter.visualizarpdf.show = true
                this.isLoading = true
                const featuresToPdf = this.adjustmentViewBox(true)

                setTimeout(async () => {
                    // Crear un canvas para capturar el mapa
                    const mapCanvas = document.createElement('canvas');
                    const size = this.map.getSize();
                    mapCanvas.width = size[0];
                    mapCanvas.height = size[1];
                    const mapContext = mapCanvas.getContext('2d');

                    // Dibujar las capas de mapa en el canvas
                    Array.prototype.forEach.call(document.querySelectorAll('.ol-layer canvas'), function (canvas) {
                        if (canvas.width > 0) {
                            const opacity = canvas.parentNode.style.opacity;
                            mapContext.globalAlpha = opacity === '' ? 1 : Number(opacity);
                            const transform = canvas.style.transform;
                            const matrix = transform.match(/^matrix\(([^\(]*)\)$/)[1].split(',').map(Number);
                            mapContext.setTransform(matrix[0], matrix[1], matrix[2], matrix[3], matrix[4], matrix[5]);
                            mapContext.drawImage(canvas, 0, 0);
                        }
                    });

                    // Obtener la imagen del mapa como Base64
                    const mapImage = mapCanvas.toDataURL('image/png');
                    const titlePdf =  this.labelModalData
                    const withoutPdfTable = this.withoutPdfTable
                    const fileName = setFileName(titlePdf,withoutPdfTable)
                    // Enviar la imagen del mapa por POST al controlador de Laravel
                    await fetch('/reports-visualizar-visor', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            mapImage, // Puedes enviar la imagen en Base64 aquí
                            titlePdf,
                            featuresToPdf,
                            withoutPdfTable
                        })
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Error en la respuesta del servidor');
                        }
                        return response.blob();
                    })
                    .then(blob => {
                        if (blob.size === 0) {
                            throw new Error('El archivo generado está vacío');
                        }
                        // const link = document.createElement('a');
                        // link.href = URL.createObjectURL(blob);
                        const pdfUrl = URL.createObjectURL(blob);
                        const iframe = document.getElementById('pdfFrame');
                        iframe.src = pdfUrl+'#toolbar=0';
                        // link.download = fileName;
                        // link.click();
                    }).catch(error => {
                        console.error(error);
                        Swal.fire({
                            title: 'Error al cargar el reporte',
                            text: `Hubo un problema al obtener los datos. Por favor, inténtalo nuevamente.`,
                            icon: 'info',
                            confirmButtonText: 'Aceptar'
                        });
                        document.getElementById('pdfFrame').src = 'about:blank';
                    })                        
                    .finally(() => this.isLoading = false);
                },1000)
            },
            async generarExcel() {
                this.isLoading = true
                const titlePdf =  this.labelModalData
                // Enviar la imagen del mapa por POST al controlador de Laravel
                const featuresToPdf = this.adjustmentViewBox(true)
                setTimeout(async () => {
                    const withoutPdfTable = this.withoutPdfTable
                    const fileName = setFileNameExcel(titlePdf,withoutPdfTable)

                    fetch('/reports-excel', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            titlePdf,
                            featuresToPdf
                        })
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Error en la respuesta del servidor');
                        }
                        return response.blob();
                    })
                    .then(blob => {
                        if (blob.size === 0) {
                            throw new Error('El archivo generado está vacío');
                        }
                        // Crear un enlace temporal para descargar el archivo
                        const link = document.createElement('a');
                        link.href = URL.createObjectURL(blob);  // Crear una URL temporal para el archivo Blob
                        link.download = fileName;  // Nombre del archivo Excel a descargar
                        link.click();  // Simular el clic en el enlace para iniciar la descarga
                    })               
                    .catch(error => {
                        console.error(error);
                        Swal.fire({
                            title: 'Error al generar el reporte',
                            text: 'No se pudo generar el archivo. Por favor, inténtalo nuevamente.',
                            icon: 'error',
                            confirmButtonText: 'Aceptar'
                        });
                    })                        
                    .finally(() => this.isLoading = false);
                },1000)
            },
            async provinceLayers() {
                let result = null
                try {
                    const response = await fetch(`/data-provincias`); 
                    result = await response.json();
                } catch (error) {
                    console.error(error)
                    result = []
                }
                this.provinceList = result
            },


            async disctrictLayers(event) {
                const provincia = this.modalFilter.province.value
                const params = { provincia }
                const url = '/data-distritos'
                let result = null
                try {
                    this.isLoading = true
                    result = await postDataApiList({url, params})
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.districtList = result
            },

            async LocaleLayers(event) {
                const distrito = this.modalFilter.district.value
                let result = null
                try {
                    this.isLoading = true
                    if(distrito){
                        const params = { distrito }
                        const url = '/data-localidad'
                        result = await postDataApiList({url, params})
                    }else{
                        const response = await fetch(`/data-localidades`); 
                        result = await response.json();
                    }
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.localeList = result
            },

            async sectorLayers(event){
                let result = []
                const codsuc = this.modalFilter.localidad.value
                const params = { codsuc, "limit": 10000, "offset": 0 }
                const url = '/data-sector'
                try {
                    this.isLoading = true
                    const responseDataAPi = await postDataApiList({url, params})
                    const arrayResult = responseDataAPi?.data?.sectores || []
                    result = arrayResult
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.sectorList = result
            },

            async ManzanaLayers(event) {
                let result = []
                const codsuc = this.modalFilter.localidad.value
                const codsec = this.modalFilter.sector.value
                const params = { codsuc, codsec, "limit": 10000, "offset": 0 }
                const url = '/data-manzana'
                try {
                    this.isLoading = true
                    const responseDataAPi = await postDataApiList({url, params})
                    const arrayResult = responseDataAPi?.data?.manzanas || []
                    result = arrayResult
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.ManzanaList = result
            },

            async cycleLayers(event){
                const localidad = this.modalFilter.localidad.value
                let result = null
                const {target : {value}} = event
                const params = { localidad, "limit": 10000, "offset": 0 }
                const url = '/data-ciclo'
                try {
                    this.isLoading = true
                    const result2 = await postDataApiList({url, params})
                    const arrayResult = result2?.data?.ciclos_norte || []
                    this.cycleList = getParseForId(arrayResult, value, 'NombreCiclo');
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
            },

            async periodLayers(event){
                const ciclo = this.modalFilter.ciclo.value
                let result = null
                const {target : {value}} = event
                const params = { ciclo, "limit": 10000, "offset": 0  }

                const url = '/data-periodo'

                try {
                    this.isLoading = true
                    const result2  = await postDataApiList({url, params})
                    const arrayResult = result2?.data?.periodos_norte || []

                    this.periodList = getParseForIdCycle(arrayResult, value, 'nombre',this.cycleList);
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }

            },
            async categoryLayers(event){
                let result = null
                const {target : {value}} = event
                const params = { "limit": 10, "offset": 0 }
                const url = '/data-categoria'
                try {
                    this.isLoading = true
                    const result = await postDataApiList({url, params})
                    const arrayResult = result?.data?.categorias || []
                    this.categoryList = arrayResult;
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
            },
            async getDataToReport(){
                let valorvalidar = this.validatorLaber();
                if(valorvalidar == 0)return;
                if(this.vectorLayerSelected) {
                    this.map.removeLayer(this.vectorLayerSelected)
                    this.openData = false;
                }

                const visibleFilters = getFiltersFieldsReport(this.modalFilter);
                const renameParams = this.renameFilterKeys(visibleFilters)
                const params = { ...renameParams }
                try {
                    this.isLoading = true

                    if(this.uriReport == '/data-atipicos-persistentes' || this.uriReport == '/data-cambio-de-medidor' || this.uriReport == '/data-incidentes-tecnicos' || this.uriReport == '/data-clasificacion-de-predios'){
                        const url = this.uriReport
                        const resultData = await postDataApiList({url, params})
                        const features = resultData.features;

                        if(!!features?.length){
                            //result data API Sunass        
                            const paramsAPISunass = {
                                "limit": 15000,
                                "offset": 0,
                                ...params,
                                uri: this.endPoint 
                            }
                            const resultDataSunass = []
    
                            const newFeatures = removeZFromFeatureCollection(resultData)
                            
                            const mergeDataFeaturesSunass = newFeatures?.features.map(property => {
                                let findDataSunass = resultDataSunass.find(rowDataSunass => parseInt(rowDataSunass?.suministro) === parseInt(property?.properties?.nroinscripcion_v2))
                                if(!findDataSunass) findDataSunass = {}
                                return {...property,...findDataSunass}
                            }) || []
                            const parsingFeatures = {
                                type:"FeatureCollection",
                                features:mergeDataFeaturesSunass
                            }
                            const vectorSource = new Vector({
                                features: new GeoJSON().readFeatures(parsingFeatures, {
                                    featureProjection: 'EPSG:3857' 
                                })
                            });
    
                            const paramsStyle = {
                                strokeColor : 'blue'
                            }
        
                            const styleVectorSource = getStyleData(this.typeFeature, paramsStyle)
                            this.defaultStyle = new Style(styleVectorSource)
                            const vectorLayer = new VectorLayer({
                                source: vectorSource,
                                style: this.defaultStyle
                            });
        
                            this.vectorLayerSelected = vectorLayer
                            this.vectorSourceSelected = vectorSource
                            this.map.addLayer(this.vectorLayerSelected);
                            this.wmsLayers.map((layer) => layer.isSelected = false)
                            this.wmsLayers[this.indexReport].isSelected = true
                            this.setClickFeatureStyle();
                            this.setPointerMove();
                            this.adjustmentViewBox();
                        }else{
                            Swal.fire({
                                title: 'Mensaje del Sistema',
                                html: 'No hay resultado en el sistema.',
                                icon: 'info'
                            });
                            return 0;
                        }
                    }else{
                        const url = 'data-ficha-general'
                        const paramsAPISunass = {
                            "limit": 15000,
                            "offset": 0,
                            ...params,
                            uri: this.endPoint 
                        }
    
                        const resultValueData = (this.endPoint) ? await getDataApiSunass(paramsAPISunass) : []
    
                        if(!!resultValueData?.length){
    
                            const suministros = resultValueData.map(row => (row.suministro)?row.suministro:row.nroinscripcion); 
    
                            const params = { suministros }; 
    
    
                            const resultData = await postDataApiList({ url, params });
    
    
                            if (!resultData?.features) {
                                Swal.fire({
                                    title: 'Mensaje del Sistema',
                                    html: 'No hay resultado en el sistema.',
                                    icon: 'info'
                                });
                                return 0;
                            }
                            const features = resultData.features;
    
                            const mergeDataFeatures = features.map((feature, index) => {
                                return {
                                    properties: { ...resultValueData[index] }, 
                                    ...feature 
                                };
                            });
    
                            
                            const parsingFeatures = {
                                type: "FeatureCollection",
                                features: mergeDataFeatures 
                            };
                            
                            const vectorSource = new Vector({
                                features: new GeoJSON().readFeatures(parsingFeatures, {
                                    featureProjection: 'EPSG:3857' 
                                })
                            });
    
                            const paramsStyle = {
                                strokeColor : 'blue'
                            }
        
                            const styleVectorSource = getStyleData(this.typeFeature, paramsStyle)
                            this.defaultStyle = new Style(styleVectorSource)
                            const vectorLayer = new VectorLayer({
                                source: vectorSource,
                                style: this.defaultStyle
                            });
        
                            this.vectorLayerSelected = vectorLayer
                            this.vectorSourceSelected = vectorSource
                            this.map.addLayer(this.vectorLayerSelected);
                            this.wmsLayers.map((layer) => layer.isSelected = false)
                            this.wmsLayers[this.indexReport].isSelected = true
                            this.setClickFeatureStyle();
                            this.setPointerMove();
                            this.adjustmentViewBox();
    
                        }else{
                            Swal.fire({
                                title: 'Mensaje del Sistema',
                                html: 'No hay resultado en los servicios.',
                                icon: 'info'
                            });
                            return 0;
                        }
                    }
                   
                } catch (error) {
                    console.log(error)
                    this.wmsLayers[this.indexReport].isSelected = false
                } finally {
                    this.isLoading = false
                    // if(valorvalidar != 0){
                    this.openModalData = false
                    // }
                }
            },
            renameFilterKeys(filter) {
                if(this.endPoint !== 'mapa_predio_rutas') return filter;
                const { localidad, ruta, ...rest } = filter;
                return {
                  codsuc: localidad,
                  codruta: ruta,
                  ...rest
                };
            },
            validatorLaber(){   
                //SELECT DE PRONVINCIA
                if(this.modalFilter.province.show == true){
                    if(this.modalFilter.province.value == ''){
                        Swal.fire({
                            title: 'Mensaje del Sistema',
                            html: `Por favor, seleccionar provincia.`,
                            icon: 'info'
                        });
                        return 0;
                    }
                }
                //SELECT DE LOCALIDAD
                if(this.modalFilter.province.show == false){
                    if(this.modalFilter.localidad.show == true){
                        if(this.modalFilter.localidad.value == ''){
                            Swal.fire({
                                title: 'Mensaje del Sistema',
                                html: `Por favor, seleccionar localidad.`,
                                icon: 'info'
                            });
                            return 0;
                        }
                    }
                }

                //LABEL DE RANGO FECHA INICIO Y FIN
                let fechainicio = (this.modalFilter.fecha_inicio.value != '')?new Date(this.modalFilter.fecha_inicio.value) : null;
                let fechafin = (this.modalFilter.fecha_fin.value != '')?new Date(this.modalFilter.fecha_fin.value) : null;
                 if (fechainicio == null && this.modalFilter.fecha_inicio.show == true) {
                    Swal.fire({
                        title: 'Mensaje del Sistema',
                        html: `Por favor, ingrese <b>Fecha Inicio</b>.`,
                           icon: 'info'
                    });
                    return 0;
                }
                if (fechafin  == null && this.modalFilter.fecha_fin.show == true) {
                    Swal.fire({
                        title: 'Mensaje del Sistema',
                        html: `Por favor, ingrese <b>Fecha Fin</b>`,
                        icon: 'info'
                    });
                    return 0;
                }
                if (fechainicio && fechafin && fechainicio > fechafin) {
                    Swal.fire({
                        title: 'Mensaje del Sistema',
                        html: `El valor de <b>Fecha Inicio</b> es mayor al valor de <b>Fecha Fin</b>. Por favor, ingrese datos correctos.`,
                        icon: 'info'
                    });
                    return 0;
                }
                //LABEL NUMERO DE MENOS NO DEBE SER MENOR DE 0
                let meses = (this.modalFilter.nro_meses.value != '')?this.modalFilter.nro_meses.value:0;
                if (meses < 0) {
                    Swal.fire({
                        title: 'Mensaje del Sistema',
                        html: `El valor de <b>Número de meses</b> a Cero (0). Por favor, ingrese datos correctos.`,
                        icon: 'info'
                    });
                    return 0;
                }
                //LABEL DE RANGO MENOR Y MAYOR
                let rangomenor = (this.modalFilter.rango_menor.value != '')?this.modalFilter.rango_menor.value:0;
                let rangomayor= (this.modalFilter.rango_mayor.value != '')?this.modalFilter.rango_mayor.value:0;

                if (rangomenor == 0 && this.modalFilter.rango_menor.show == true) {
                    Swal.fire({
                        title: 'Mensaje del Sistema',
                        html: `Por favor, ingrese <b>Rango Menor</b>.`,
                           icon: 'info'
                    });
                    return 0;
                }
                if (rangomayor  == 0 && this.modalFilter.rango_mayor.show == true) {
                    Swal.fire({
                        title: 'Mensaje del Sistema',
                        html: `Por favor, ingrese <b>Rango Mayor</b>`,
                        icon: 'info'
                    });
                    return 0;
                }
                let comparacion = (Number(rangomenor)>Number(rangomayor))?true:false;
                if(comparacion) {
                    Swal.fire({
                        title: 'Mensaje del Sistema',
                        html: `El valor de <b>Rango Menor</b> es mayor al valor de <b>Rango Mayor</b>. Por favor, ingrese datos correctos. `,
                        icon: 'info'
                    })
                    return 0;
                };
                return 1;
            },
            setClickFeatureStyle() {
                // Guardamos una referencia del feature seleccionado previamente para restaurar su estilo si es necesario
                let selectedFeature = null;
            
                this.map.on('click', (event) => {
                    // Restaurar el estilo del feature previamente seleccionado, si existe
                    if (selectedFeature) {
                        selectedFeature.setStyle(this.defaultStyle); // Regresa al estilo inicial (azul)
                        selectedFeature = null;
                    }
            
                    // Detecta si hay un feature en la posición del clic
                    this.map.forEachFeatureAtPixel(event.pixel, (feature) => {

                        const styleFeature = {
                            point : () => {
                                return {
                                    image: new Circle({
                                        radius: 6, // Radio del punto (tamaño)
                                        stroke: new Stroke({
                                            color: 'red', // Color del borde del punto
                                            width: 2 // Ancho del borde
                                        }),
                                        fill: new Fill({
                                            color: 'rgba(255, 0, 0, 0.4)' // Color rojo con transparencia
                                        })
                                    })
                                }
                            },
                            polygon: () => {
                                return {
                                    stroke: new Stroke({
                                        color: 'red',
                                        width: 2
                                    }),
                                    fill: new Fill({
                                        color: 'rgba(255, 0, 0, 0.4)' // Color rojo con transparencia
                                    })
                                }
                            }
                        }
                        
                        const newStyle = styleFeature[this.typeFeature]()

                        // Cambia el estilo del feature seleccionado a rojo
                        feature.setStyle(new Style(newStyle));
            
                        // Guardar referencia del feature seleccionado
                        selectedFeature = feature;

                         // Obtener las propiedades del feature y almacenarlas en ListDataElement
                        const properties = feature.getProperties();

                         // Eliminar la geometría de las propiedades para evitar sobrecarga de datos
                        const { geometry, ...featureProperties } = properties;

                        this.openData = true;
                         // Almacenar las propiedades en una variable
                        this.ListDataElement = featureProperties;
                    });
                });
            },

            async generatePDF(){
 
                this.isLoading = true;
                const featuresToPdf = this.adjustmentViewBox(true)

                    // Crear un canvas para capturar el mapa
                    const mapCanvas = document.createElement('canvas');
                    const size = this.map.getSize();
                    mapCanvas.width = size[0];
                    mapCanvas.height = size[1];
                    const mapContext = mapCanvas.getContext('2d');

                    // Dibujar las capas de mapa en el canvas
                    Array.prototype.forEach.call(document.querySelectorAll('.ol-layer canvas'), function (canvas) {
                        if (canvas.width > 0) {
                            const opacity = canvas.parentNode.style.opacity;
                            mapContext.globalAlpha = opacity === '' ? 1 : Number(opacity);
                            const transform = canvas.style.transform;
                            const matrix = transform.match(/^matrix\(([^\(]*)\)$/)[1].split(',').map(Number);
                            mapContext.setTransform(matrix[0], matrix[1], matrix[2], matrix[3], matrix[4], matrix[5]);
                            mapContext.drawImage(canvas, 0, 0);
                        }
                    });

                    // Obtener la imagen del mapa como Base64
                    const mapImage = mapCanvas.toDataURL('image/png');
                    const titlePdf =  this.labelModalData
                    const withoutPdfTable = this.withoutPdfTable
                    const fileName = setFileName(titlePdf,withoutPdfTable)
                        // Enviar la imagen del mapa por POST al controlador de Laravel
                    fetch('/reports-visor', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            mapImage, // Puedes enviar la imagen en Base64 aquí
                            titlePdf,
                            featuresToPdf,
                            withoutPdfTable
                        })
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Error en la respuesta del servidor');
                        }
                        return response.blob();
                    })
                    .then(blob => {
                        if (blob.size === 0) {
                            throw new Error('El archivo generado está vacío');
                        }
                        const link = document.createElement('a');
                        link.href = URL.createObjectURL(blob);
                        link.download = fileName;
                        link.click();
                    })               
                    .catch(error => {
                        console.error(error);
                        Swal.fire({
                            title: 'Error al generar el reporte',
                            text: 'No se pudo generar el archivo. Por favor, inténtalo nuevamente.',
                            icon: 'error',
                            confirmButtonText: 'Aceptar'
                        });
                    })                        
                    .finally(() => this.isLoading = false);
            },

            setPointerMove() {
                // Escuchar el evento pointermove en el mapa
                this.map.on('pointermove', (event) => {
                    const pixel = this.map.getEventPixel(event.originalEvent);
            
                    // Verificar si hay un feature debajo del puntero
                    const hit = this.map.hasFeatureAtPixel(pixel);
            
                    // Cambiar el cursor a 'pointer' si hay un feature, caso contrario restaurarlo
                    if (hit) {
                        this.map.getTargetElement().style.cursor = 'pointer';
                    } else {
                        this.map.getTargetElement().style.cursor = '';
                    }
                });
            },

            showDetailData(){
                const validateObject = Object.keys(this.ListDataElement).length
                if(!validateObject) return;
                this.openData = !this.openData
            },

            adjustmentViewBox(returnFeatures = false){
                // Obtener la fuente del vectorLayer
                const source = this.vectorLayerSelected.getSource();
                // Obtener las características de la fuente
                const features = source.getFeatures();
                // Inicializar el BBOX con un valor extremo
                const bbox = [Infinity, Infinity, -Infinity, -Infinity];
                const featuresToPdf = []
                const usedFilterFields = this.usedFilterFields
                const filterFields = this.filterFields
                
                // Iterar sobre las características para calcular el BBOX
                features.forEach(function (feature) {
                    let properties = feature.getProperties();
                    delete properties.geometry;
                    if(usedFilterFields){
                        properties = filterFields.reduce((result, field) => {
                            if (field in properties) {
                                result[field] = properties[field];
                            }
                            return result;
                        }, {});
                    }
                    featuresToPdf.push(properties)
                    // Comprobar si el ID de la característica está en el array de IDs a seleccionar
                    if (properties) {
                        var geometry = feature?.getGeometry();
                        if(geometry) {
                            var extent = geometry.getExtent(); // Obtener el BBOX de la geometría
                            // Actualizar el BBOX
                            bbox[0] = Math.min(bbox[0], extent[0]); // minX
                            bbox[1] = Math.min(bbox[1], extent[1]); // minY
                            bbox[2] = Math.max(bbox[2], extent[2]); // maxX
                            bbox[3] = Math.max(bbox[3], extent[3]); // maxY
                        }
                    }
                });

                const margin = 5; // Margen en grados (ajusta según sea necesario)

                // Ampliar el BBOX con el margen
                bbox[0] -= margin; // minX
                bbox[1] -= margin; // minY
                bbox[2] += margin; // maxX
                bbox[3] += margin; // maxY

                // Obtener la vista del mapa
                const view = this.map.getView();

                // Calcular la resolución que necesita el BBOX
                const size = this.map.getSize(); // Tamaño del mapa (en píxeles)

                // Obtener el ancho y alto del BBOX en la proyección
                const bboxWidth = bbox[2] - bbox[0];
                const bboxHeight = bbox[3] - bbox[1];

                // Obtener el rango de coordenadas del sistema de proyección utilizado (EPSG:3857)
                const resolution = view.getResolution(); // Resolución actual

                // Calcular la resolución necesaria para que el BBOX encaje
                const requiredResolutionX = size[0] / bboxWidth; // Resolución horizontal necesaria
                const requiredResolutionY = size[1] / bboxHeight; // Resolución vertical necesaria

                // Usar la resolución máxima de los dos para determinar el zoom
                const requiredResolution = Math.max(requiredResolutionX, requiredResolutionY);

                // Obtener el zoom correspondiente a la resolución
                const zoom = view.getZoomForResolution(requiredResolution);

                // Establecer el zoom calculado
                view.setZoom(zoom);

                // Ajustar la vista al nuevo BBOX con margen
                view.fit(bbox, {
                    size: size, // Tamaño actual del mapa
                    duration: 500 // Duración de la animación
                });

                if(returnFeatures) return featuresToPdf
            },

            toogleChangeColor(color,layer) {
                changeLayerColor({layer, color})
            },

            async routesLayers(event){
                const localidad = this.modalFilter.localidad.value
                let result = null
                try {
                    this.isLoading = true
                    const params = {
                        "limit": 1000,
                        "offset": 0,
                        "codsuc": localidad,
                        "uri": 'rutas_lectura'
                    }
                    const url = '/data-api-sunass'
                    const resultDataSunass = await postDataApiList({url,params})
                    result = resultDataSunass.status === "success" ? resultDataSunass?.data?.rutas : []
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.rutaList = result
                    this.isLoading = false
                }
            },

            async changeLocateValue($event){
                await this.categoryLayers($event);
                await this.cycleLayers($event);
                await this.sectorLayers($event);
                await this.routesLayers($event);
            }
        }
    });
});