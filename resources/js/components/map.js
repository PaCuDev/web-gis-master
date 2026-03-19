import Map from "ol/Map.js";
import View from "ol/View.js";
import {
    Tile as TileLayer,
    Vector as VectorLayer
} from 'ol/layer.js';
import XYZ from "ol/source/XYZ";
import TileJSON from "ol/source/TileJSON";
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
import { ZARUMILLA_POINT, ZOOM, GROUP_COMERCIAL, GROUP_GEOREFERENCIA, GROUP_OPERACIONAL, DEFAULT_SCALE_DPI, INCHES_PER_METER, SIZE_DIMENSION_SHEET, PAPER_SIZES, ZOOM_LEVEL_RESOLUTION, COLOR_OBJECT_DEFAULT } from '../const/map';
import { ALL_LAYER_BASE, LAYER_FICHA_COMERCIAL, IP_HOST, LAYER_NAME_COMERCIAL, KEY_API_MAPTILE, LAYER_LOTES } from '../utils/layers'
import { parseCategoryList, setFileName, hexToRgba, getPriorityData, getFieldsProperties, getValueWithShowTrue, getScaleList, parseCategoryLabelList } from '../utils/parse'
import { changeLayerColor } from '../utils/styles'
import { TileWMS } from "ol/source";
import Feature from 'ol/Feature';
import CircleStyle from "ol/style/Circle";
import { postDataApiList } from '../services/layers'

document.addEventListener("alpine:init", () => {

    const zarumillaPoint_ = fromLonLat(ZARUMILLA_POINT);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    Alpine.store("navbar", {
        title: "Geovisor", // Valor inicial
    });
    
    Alpine.data("map", function () {
        return {
            selectOption: 'layers',
            open: false,
            map: {},
            view: {},
            baseLayers: {},
            baseMapDefault: 'mapTiler',
            vectorLayer: null,
            vectorLayerArea: null,
            vectorLayerSearch: null,
            draw: null,
            measureToolActive: false,
            showPrintActive: false,
            lastElementLayer: null,
            tooltip: null,
            tooltipElement: null,
            wmsLayers: [],
            wmsLayersInfo: [],
            categoryList: [],
            layerColors: [],
            typeLayers: [
                GROUP_GEOREFERENCIA,
                GROUP_COMERCIAL,
                GROUP_OPERACIONAL
            ],
            openLayersGroup: [],
            menuOptions: [
                {
                    option: 'layers',
                    toogle: false,
                    icon: 'map',
                    label: 'Capas'
                },
                {
                    option: 'search',
                    toogle: false,
                    icon: 'search',
                    label: 'Busqueda'
                },
                {
                    option: 'print',
                    toogle: false,
                    icon: 'print',
                    label: 'Impresión'
                }
            ],
            showTooltip: false,
            tooltipX: 0,
            tooltipY: 0,
            tooltipText: '',
            obtenerlabel: null,
            obtenerlayer: null,
            searchData: {
                codigo_comercial: {
                    show: false,
                    value: '',
                    label: ''
                },
                suministro_comercial: {
                    show: false,
                    value: '',
                    label: ''
                },
                nombre_comercial: {
                    show: false,
                    value: '',
                    label: ''
                },
                numero_medidor_comercial: {
                    show: false,
                    value: '',
                    label: ''
                },
                tipo_calle: {
                    show: false,
                    value: '',
                    label: ''
                },
            },
            category_name: '',
            headerTable: [],
            contentTable: [],
            labelModalData: '',
            openModalData: false,
            ListDataElement: {},
            streetTypeValues: [],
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
            fieldsLinks : ['ficha_catastral','estructura_tarifaria'],
            fieldsImg : ['Imagen Caja de Agua','Imagen Fachada','Imagen Buzón de Desagüe'],
            isLoading: false,
            openImage: false, 
            imageSrc: '',
            imageName: '',
            currentPage: 1,
            totalPages: 1,
            errors: {
                codigo_comercial: null,
                suministro_comercial: null,
                nombre_comercial: null,
                numero_medidor_comercial: null,
                tipo_calle: null
            },
            initComponent() {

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

                this.map = new Map({
                    target: this.$refs.map,
                    layers: ALL_LAYER_BASE,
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

                //Add measure rule
                const source = new Vector();
                this.vectorLayer = new VectorLayer({
                    source: source,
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
                //

                this.map.addLayer(this.vectorLayer);
                this.wmsLayers = this.map.getLayers().getArray()
                .filter(layer => layer.getSource() instanceof TileWMS)
                .map(layer => {
                    this.layerColors.push(layer.get('styleColor') || '#fff');
                    return layer;
                });
                this.categoryList = parseCategoryList(this.wmsLayers)
                this.map.getLayers().insertAt(0, this.baseLayers[this.baseMapDefault]); 
                //Add print area
                this.initDrawInteraction();
                this.initShowLabelElement();
                this.scaleList = getScaleList();
            },
            toogleChangeColor(color,layer) {
                changeLayerColor({layer, color})
            },
            handleSizeChange() {
                this.updatePrintArea();
            },
            handleScaleChange() {
                this.updatePrintArea();
            },
            updatePrintArea() {
                if (this.vectorLayerArea) {
                    this.map.removeLayer(this.vectorLayerArea);
                }
                const { width, height } = PAPER_SIZES[this.printSize];
                console.log({width, height})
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
                const mapBlank = this.baseMaps.filter((baseMap) => !!baseMap.visible)
                if(!mapBlank.length) return this.map.getLayers().removeAt(0); 
                this.map.getLayers().removeAt(0); 

                this.baseMaps.map((baseMap) => {
                    baseMap.visible = baseMap.value == value
                })

                this.map.getLayers().insertAt(0, this.baseLayers[value]); 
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
                            
                // Ajustar el zoom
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

                // Calcular y actualizar el área de impresión
                const updatePrintArea = () => {
                    const center = view.getCenter();
                    if (!center) return;
            
                const halfWidth = (resolution * width) / 2; 
                const halfHeight = (resolution * height) / 2;

                const coordinates = [
                    [center[0] - halfWidth, center[1] - halfHeight],
                    [center[0] + halfWidth, center[1] - halfHeight],
                    [center[0] + halfWidth, center[1] + halfHeight],
                    [center[0] - halfWidth, center[1] + halfHeight],
                    [center[0] - halfWidth, center[1] - halfHeight],
                ];

                    // Crear el polígono y añadirlo a la fuente
                const printArea = new Polygon([coordinates]);

                source.clear();
                const printAreaFeature = new Feature({
                    geometry: printArea,
                });
                source.addFeature(printAreaFeature);
            };
            
            // Actualizar el área de impresión inicialmente
            updatePrintArea();
        
            let isDragging = false;
            let startCoordinate = null;
        
            // Evento para arrastrar el área de impresión con el cursor
            this.map.on('pointerdown', (event) => {
                const pixel = this.map.getEventPixel(event.originalEvent);
                const hit = this.map.hasFeatureAtPixel(pixel);
        
                if (hit) {
                    isDragging = true;
                    startCoordinate = this.map.getCoordinateFromPixel(pixel); // Obtener la posición inicial
                    this.map.getTargetElement().style.cursor = 'move'; // Cambiar el cursor
                }
            });
        
            // Evento para mover el área de impresión mientras se arrastra
            this.map.on('pointermove', (event) => {
                if (isDragging && startCoordinate) {
                    const currentCoordinate = this.map.getCoordinateFromPixel(this.map.getEventPixel(event.originalEvent));
                    const deltaX = currentCoordinate[0] - startCoordinate[0];
                    const deltaY = currentCoordinate[1] - startCoordinate[1];
        
                    // Mover el área de impresión
                    const printAreaFeature = source.getFeatures()[0];
                    printAreaFeature.getGeometry().translate(deltaX, deltaY);
        
                    // Actualizar la coordenada de inicio para el siguiente movimiento
                    startCoordinate = currentCoordinate;
                }
            });
        
            // Evento para soltar el área de impresión
            this.map.on('pointerup', () => {
                isDragging = false;
                this.map.getTargetElement().style.cursor = ''; // Restaurar el cursor
            });
        
            // Evento de movimiento del mapa para centrar el área de impresión
            this.map.on('moveend', () => {
                updatePrintArea();  // Cuando el mapa se mueva, centrar el área de impresión
            });
        
            // Evento para cambiar el cursor al pasar sobre el área de impresión
            this.map.on('pointermove', (event) => {
                const pixel = this.map.getEventPixel(event.originalEvent);
                const hit = this.map.hasFeatureAtPixel(pixel);
                this.map.getTargetElement().style.cursor = hit ? 'pointer' : '';
            });
        
            // Deshabilitar el menú contextual en el mapa
            this.map.getViewport().addEventListener('contextmenu', (event) => {
                event.preventDefault(); // Evita que se muestre el menú contextual del navegador
            });
        },

        
            getVisibleLayerPriority(){
                this.wmsLayersInfo = this.wmsLayers.filter(layer => layer?.getVisible()).map(layer => {
                    return {
                        layer,
                        source: layer.getSource(),
                        showFields: layer.get('showFields'),
                        priority: layer.get('priority'),
                        label: layer.get('label'),
                        typeInfo: layer.get('typeInfo'),
                        styleRounded: layer.get('styleRounded')
                    }
                });
                return this.wmsLayersInfo;
            },

            showDetailData(){
                const validateObject = Object.keys(this.ListDataElement).length
                if(!validateObject) return;
                this.openData = !this.openData
            },

            initShowLabelElement(){

                const popupContainer = document.getElementById('popup');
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
                    const viewResolution = (event.map.getView().getResolution())
                    const visibleLayers = this.getVisibleLayerPriority();
                    for (const layer of visibleLayers) {
                        const { source } = layer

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
                                            {features:json.features, ...layer})
                                });
                            }
                    }

                    if(this.obtenerlabel != null){
                        const layers = this.wmsLayers;
                        layers.map((layer, index) => {
                            if(layer.get('label') === this.obtenerlabel && layer.get('label') !== 'Buzones' && layer.get('label') !== 'Ficha Técnica'){
                                const objectid2 =  null
                                const OBJECTID2 = null
                                const id2 = null
                                changeLayerColor({ layer, objectid2, id2, OBJECTID2 })
                            }
                        });  
                    }
                    
                    const showInfoElement = getPriorityData(arrayDataResponse)
                    if (showInfoElement && showInfoElement.features) {
                        this.map.removeLayer(this.lastElementLayer);
                        const { features, showFields, label, typeInfo, layer, styleRounded}= showInfoElement;

                        const { properties, id : ID } = features[0];
                        let result = {};
                        const globalid = properties?.globalid ?? null
                        const objectid = properties?.objectid ?? null
                        const OBJECTID = properties?.OBJECTID ?? null
                        const iden = ID ? ID.split('.')[1] : null
                        const id = properties?.id ?? globalid ?? iden ?? null

                        this.isLoading = true;
                        try {
                            const response = await fetch(`/api/data-element?elementId=${id}&layer=${label}`);
                            const properties = await response.json();
                            result = properties?.data[0] || [];
                        } catch (error) {
                            result = getFieldsProperties(properties,showFields)
                            console.log({error})
                        } finally {
                            this.isLoading = false
                        }

                        if(styleRounded) changeLayerColor({ layer, objectid, id, OBJECTID, globalid })

                        this.obtenerlabel = label;
                        this.obtenerlayer = layer;
                        this.openData = true;
                        this.ListDataElement = result;
            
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
                if(layer.get('label') == this.obtenerlabel && this.openData == true){
                    this.openData = false;
                    const globalid =  null
                    const objectid =  null
                    const OBJECTID = null
                    const id = null
                    changeLayerColor({ layer, objectid, id, OBJECTID })
                }
                if(layer.get('label') == 'Ficha Técnica'){
                    if(!layer.rendered){
                        const layers = this.wmsLayers;
                        layers.map((layer, index) => {
                            if(layer.get('exist') !== undefined && layer.get('exist') === false){
                                layer.set('exist',true);
                            }
                            
                        });
                    }else{
                        const layers = this.wmsLayers;
                        layers.map((layer, index) => {
                            if(layer.get('exist') !== undefined && layer.get('exist') === true){
                                layer.set('exist',false);
                            }
                            
                        });
                    }
                    
                }
                const popupContainer = document.getElementById('popup');
                popupContainer.style.display = 'none';
                this.getVisibleLayerPriority();
                layer.setVisible(!layer.getVisible());
                const hasLayerActive = this.wmsLayers.some(layer => layer?.getVisible())
                if(hasLayerActive){
                    this.setPointerMove()
                    const defaultZoom = layer?.get('defaultZoom') ?? null
                    if(defaultZoom) {
                        const view = this.map.getView();
                        view.animate({ zoom: defaultZoom, duration: 300 });
                    }
                }
            },

            setOptionToggle(index){
                this.menuOptions[index].toogle = !this.menuOptions[index].toogle
                this.menuOptions.map((option,indexList) => {
                    if(index !== indexList) option.toogle = false
                })
                this.selectOption =  this.menuOptions[index].option
                this.openData = false
                
                if (this.vectorLayerArea) {
                    this.map.removeLayer(this.vectorLayerArea);  // Remover la capa del mapa
                }

                if(this.selectOption === 'print' && !this.showPrintActive) {
                    this.showPrintActive = true;
                    this.initDrawInteractionArea(this.printScale);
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
            
                const scaleFactor = 4; // Aumenta este valor para mejorar la calidad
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
                const withoutPdfTable = true
                const isPortrait = true
                const titlePdf = 'AREA_IMPRESION'
                const fileName = setFileName(titlePdf,withoutPdfTable)
                const printSize = SIZE_DIMENSION_SHEET[this.printSize]
                
                this.isLoading = true;

                // Enviar los datos al backend para generar el reporte
                await fetch('/reports-visor', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        mapImage,
                        withoutPdfTable,
                        isPortrait,
                        printSize
                    })
                })
                .then(response => response.blob())
                .then(blob => {
                    const link = document.createElement('a');
                    link.href = URL.createObjectURL(blob);
                    link.download = fileName;
                    link.click();
                })
                .catch(error => console.error('Error al generar el reporte:', error))
                .finally(() => this.isLoading = false)
            },

            async getFeatureById(category = null, isFilter = false) {
                
                if(isFilter){
                    this.validateInputs(); 
                    if (Object.keys(this.errors).length !== 0) return; 

                }

                const filterValue = getValueWithShowTrue(this.searchData)
                
                if((!category && !this.category_name) || !filterValue && isFilter) {
                    Swal.fire({
                        title: 'Mensaje del Sistema',
                        html: 'Porfavor, seleccione una capa y/o valor',
                        icon: 'info',
                        timer: 3000
                    })
                    return;
                }
                if(!filterValue && this.searchData.tipo_calle.value !== ''){
                    Swal.fire({
                        title: 'Mensaje del Sistema',
                        html: 'No se encontraron resultados para tu búsqueda.',
                        icon: 'info',
                        timer: 3000
                    })
                    return;
                }
                
                let paramId = null
                let valueId = null
                let _styleColor = null
                let matchedCategory = this.categoryList.find((category) => category.layer === this.category_name) || [];
                let cqlFilter = [];  // Cambié de const a let
                if(!category && this.category_name){
                    if (matchedCategory) {  
                        const { filterFields, styleColor } = matchedCategory;
                        _styleColor = styleColor
                        if (Array.isArray(filterFields.code) && filterFields.code.length > 1 && this.searchData.tipo_calle.value !== '') {
                            // Si hay múltiples campos, combinamos las condiciones de CQL
                            cqlFilter = filterFields.code
                                .map(field => {
                                    // Si el valor tiene una coma, lo dividimos en partes
                                    if (filterValue) {
                                        if (field === 'name') {
                                            return `${field}='${filterValue[0].trim()}'`;  // Asigna el primer valor a name
                                        } else if (field === 'streetname') {
                                            return `${field}='${filterValue[1].trim()}'`;  // Asigna el segundo valor a streetname
                                        }
                                    }
                                    return `${field}='${filterValue}'`;  // Si no tiene coma, usamos el valor completo
                                })
                                .join(" AND "); // Une las condiciones con AND, no con coma
                        } else {
                            // Si solo hay un campo, usa la lógica habitual
                            cqlFilter = `${filterFields.code[0]}='${filterValue}'`;
                        }

                    }
                }else{
                    const { id }  = category
                    paramId = this.category_name === LAYER_NAME_COMERCIAL ? 'objectid' : 'id'
                    valueId = id
                }

                const paramsObj = {
                    service: "WFS",
                    version: "2.0.0",
                    request: "GetFeature",
                    typeName: this.category_name,
                    outputFormat: "application/json",
                    crs: "EPSG:4326",
                    srsName: "EPSG:4326",
                    CQL_FILTER: (matchedCategory && !paramId) ? cqlFilter:`${paramId}='${valueId}'`
                };

                const urlParams = new URLSearchParams(paramsObj);
                const layerUrl = `https://${IP_HOST}/geoserver/wfs?` + urlParams.toString();
                try {
                    const response = await fetch(layerUrl);
                    const data = await response.json();
            
                    if (data.features.length === 0) {
                        Swal.fire({
                            title: 'Mensaje del Sistema',
                            html: 'No se encontraron resultados para tu búsqueda.',
                            icon: 'info',
                            timer: 3000
                        });
                    } else {
                        this.displayFeatureOnMap(layerUrl, { styleColor: _styleColor }, isFilter);
                    }
                } catch (error) {
                    console.error('Error en la solicitud:', error);
                    Swal.fire({
                        title: 'Error del Sistema',
                        html: 'Hubo un problema al obtener los datos.',
                        icon: 'error',
                        timer: 3000
                    });
                }
            },
    
            async displayFeatureOnMap(layerUrl, params = null, isFilter) {

                if(params?.styleColor) this.styleColor = params.styleColor
                this.map.removeLayer(this.lastElementLayer);
                this.openModalData = false;
                this.openData = true;

                const vectorSource = await new Vector({
                    format: new GeoJSON(),
                    url: layerUrl,
                    strategy: all
                });

                const colorDefault = '#0000ff'

                const pointStyle = new Style({
                    image: new CircleStyle({
                        radius: 8,
                        fill: new Fill({
                            color: hexToRgba(colorDefault),
                        }),
                        stroke: new Stroke({
                            color: colorDefault,
                            width: 2,
                        }),
                    }),
                })

                const lineStyle = new Style({
                    fill: new Fill({
                        color: hexToRgba(colorDefault)
                    }),
                    stroke: new Stroke({
                        color: colorDefault,
                        width: 2
                    }),
                })


                this.lastElementLayer = new VectorLayer({
                    source: vectorSource,
                    style: this.category_name.includes('Ficha') ? pointStyle : lineStyle
                });
            
                this.map.addLayer(this.lastElementLayer);
            
                // Espera a que el vectorSource cargue los datos
                vectorSource.once('change', async () => {
                    if (vectorSource.getState() === 'ready') {
                        const features = vectorSource.getFeatures();
                        if(!features.length){
                            Swal.fire({
                                title: 'Mensaje del Sistema',
                                html: 'No se encontraron resultados en la búsqueda.',
                                icon: 'info',
                                timer: 2000
                            })
                            return;
                        }
                        features.forEach( async feature => {
                            const { id, globalid } = feature.getProperties();
                            const valueId = isFilter ? getValueWithShowTrue(this.searchData) : null
                            if( id || valueId || globalid){
                                const valueElementId = valueId ?? id ?? globalid
                                const { label } = this.categoryList.find((category) => category.layer === this.category_name)
                                try {
                                    this.isLoading = true;
                                    const uri = isFilter ? 'data-element-filter' : 'data-element'
                                    const response = await fetch(`/api/${uri}?elementId=${valueElementId}&layer=${label}`);
                                    const properties = await response.json();
                                    this.ListDataElement = properties?.data[0] || [];
                                } catch (error) {
                                    console.log({error})
                                } finally{
                                    this.isLoading = false;
                                }
                            }
                        });
                        const extent = vectorSource.getExtent();
                        this.map.getView().fit(extent, { duration: 1000, maxZoom: 19 });
                        this.initShowLabelElement();
                    }
                });
            },

            changeCategory(){
                this.clearFieldCategory()
                this.viasCategory()
                const findCategoryList = this.categoryList.find((category) => category.layer === this.category_name)
                const categoryFields = parseCategoryLabelList(findCategoryList?.label)
                if(!categoryFields) return;
                categoryFields.map((field) => {
                    for(const [property, value] of Object.entries(field)) {
                        this.searchData[property].show = true
                        this.searchData[property].label = value
                    }
                })

            },

            async viasCategory(){
                try {
                    const response = await  fetch(`/api/data-streettype`);
                    const properties = await  response.json();

                    if (properties?.data) {
                        this.streetTypeValues = properties.data; // Asigna directamente los datos
                    } else {
                        this.streetTypeValues = []; // Asegura que no haya valores nulos
                    }
                } catch (error) {
                    console.log({error})
                }
            },

            clearFieldCategory(){
                this.categoryList.map((category) => {
                    const categoryFields = parseCategoryLabelList(category.label)
                    categoryFields.map((field) => {
                        for(const [property, value] of Object.entries(field)) {
                            this.searchData[property].show = false
                            this.searchData[property].label = ''
                            this.searchData[property].value = ''
                        }
                    })
                })
            },

            restoreAllLayers() {
                const layers = this.wmsLayers;
                layers.map((layer, index) => {
                    this.map.removeLayer(layer)
                    this.layerColors[index] = layer.get('styleColor')
                    layer.getSource().updateParams({ 'SLD_BODY': null });
                });
                ALL_LAYER_BASE.map((layer) => {
                    this.map.addLayer(layer);
                })
                this.wmsLayers = this.map.getLayers().getArray().filter(layer => layer.getSource() instanceof TileWMS);
                this.categoryList = parseCategoryList(this.wmsLayers)
            },

            async fetchData(page = 1) {
                if (!this.category_name) {
                    Swal.fire({
                        title: 'Mensaje del Sistema',
                        html: 'Porfavor, seleccione una capa.',
                        icon: 'info',
                        timer: 3000
                    })
                    return;
                };
                // this.validateInputs(); 
                const { label, styleColor } = this.categoryList.find(
                    (category) => category.layer === this.category_name
                );
                this.labelModalData = label;
                this.styleColor = styleColor;

                let result = null;
                try {
                    this.isLoading = true;
                    const response = await fetch(
                        `/api/layers?layer_type=${label}&page=${page}&perPage=10`
                    );
                    result = await response.json();

                    // Actualiza el contenido de la tabla
                    this.headerTable = Object.keys(result.data?.original?.data[0]) ?? {};
                    this.contentTable = result.data?.original?.data ?? [];

                    // Actualiza la paginación
                    this.currentPage = result.data?.original?.current_page ?? 1;
                    this.totalPages = result.data?.original?.last_page ?? 1;

                    // Abre el modal con los datos
                    this.openModalData = true;
                } catch (error) {
                    console.error(error);
                    result = [];
                } finally {
                    this.isLoading = false;
                }
            },

            setPointerMove() {
                var map = this.map;
                // Añadir el evento pointermove al mapa
                map.on('pointermove', function (event) {
                    // Obtener el pixel del evento
                    var pixel = event.pixel;
                    // Verificar si el puntero está sobre un objeto en cualquiera de las capas vectoriales
                    var hit = false; // Inicializar una variable para detectar si hay un hit en cualquier capa
                    map.forEachFeatureAtPixel(pixel, function(feature) {
                        return feature;
                    }, 
                    {
                        layerFilter: function(layer) {
                            if(typeof layer.getSource().getParams === 'function'){
                                const layers = layer.getSource().getParams().LAYERS
                                if(layers) hit = true
                                
                            }
                        }
                    });
                    // Cambiar el cursor a 'pointer' si está sobre un objeto, de lo contrario, usar el cursor por defecto
                    if (hit) {
                        map.getTargetElement().style.cursor = 'pointer';
                    } else {
                        map.getTargetElement().style.cursor = '';
                    }
                });
            },

            async getGenerarFichaComercial(element){
                const { Lote, 'Imagen Caja de Agua' : imagen_agua, 'Imagen Fachada' : imagen_fachada, 'Imagen Buzón de Desagüe' : imagen_desague, Suministro } = element
                const url = '/data-ficha-comercial'
                const params = {
                    codigo_predio: Lote,
                    imagen_agua,
                    imagen_fachada,
                    imagen_desague,
                    codigo_suministro:  Suministro
                }
                this.isLoading = true;
                await fetch(url,{
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(params),
                })
                .then(response => response.blob())
                .then(blob => {
                    const fileURL = URL.createObjectURL(blob);
                    // Abrir la URL en una nueva pestaña
                    window.open(fileURL, '_blank');
                })
                .catch(error => console.error('Error:', error))
                .finally(() => this.isLoading = false)
            },

            validateInputs() { 
                this.errors = {}; 
                if (!this.category_name) this.errors.category_name = 'Selecciona una categoría.'; 
                if (this.searchData.codigo_comercial.show && !this.searchData.codigo_comercial.value) this.errors.codigo_comercial = 'Campo obligatorio.'; 
                if (this.searchData.suministro_comercial.show && !this.searchData.suministro_comercial.value) this.errors.suministro_comercial = 'Campo obligatorio.'; 
                if (this.searchData.nombre_comercial.show && !this.searchData.nombre_comercial.value) this.errors.nombre_comercial = 'Campo obligatorio.'; 
                if (this.searchData.numero_medidor_comercial.show && !this.searchData.numero_medidor_comercial.value) this.errors.numero_medidor_comercial = 'Campo obligatorio.'; 
                // if (this.searchData.tipo_calle.show && !this.searchData.tipo_calle.value) this.errors.tipo_calle = 'Campo obligatorio.'; 
            } 
        }
    });
});