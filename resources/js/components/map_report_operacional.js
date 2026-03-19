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
import { ZARUMILLA_POINT, ZOOM, GROUP_REP_OPERACIONAL, GROUP_MAP_OPERACIONAL , GROUP_GEOREFERENCIA, DEFAULT_SCALE_DPI, INCHES_PER_METER, SIZE_DIMENSION_SHEET, ZOOM_LEVEL_RESOLUTION } from '../const/map';
import { ALL_LAYER_BASE_REPORT_OPERACIONAL, KEY_API_MAPTILE, LAYER_MANZANAS } from '../utils/layers'
import { parseSectorList, setFileName,setFileNameExcel, hexToRgba, getPriorityData, getFieldsProperties, getContentData, getScaleList, getParseForId, getFiltersFieldsReport, removeZFromFeatureCollection, resetModalFilter } from '../utils/parse'
import { TileWMS } from "ol/source";
import Feature from 'ol/Feature'
import { getLayerData, postDataApiList, getStyleData } from '../services/layers'
import { POLYGON, POINT } from '../services/const'
import { changeLayerColor } from '../utils/styles'

document.addEventListener("alpine:init", () => {

    const zarumillaPoint_ = fromLonLat(ZARUMILLA_POINT);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Definir el store global
    Alpine.store("navbar", {
        title: "Consulta Técnica Operacional", // Valor inicial
    });
    
    Alpine.data("map", function () {
        return {
            selectOption: 'layers',
            open: false,
            navbarTitler: 'Consulta Técnica Operacional',
            map: {},
            view: {},
            baseLayers: {},
            baseMap: 'osm',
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
            TipoNoLinealList: [],
            ReportList: [],
            layerActive : [],
            layerColors: [],
            typeLayers: [
                GROUP_REP_OPERACIONAL,
                GROUP_MAP_OPERACIONAL,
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
            isLoading: false,
            shouldShowFooterButton: true,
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
                ciclo: {
                    value: '',
                    show: false
                },
                periodo: {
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
                diametro: {
                    value: '',
                    show: false
                },
                tiponolineal: {
                    value: '',
                    show: false
                },
                material: {
                    value: '',
                    show: false
                },
                tipoRed: {
                    value: '',
                    show: false
                },
                tipoElemento: {
                    value: '',
                    show: false
                },
                rangoProfundidad: {
                    value: '',
                    show: false
                },
                rangoAntiguedad: {
                    value: '',
                    show: false
                },
                distritoCod: {
                    value: '',
                    show: false
                },
                sectorCod: {
                    value: '',
                    show: false
                },
                manzanaCod: {
                    value: '',
                    show: false
                },
                cornerCod: {
                    value: '',
                    show: false
                },
                ptar:{
                    value: '',
                    show: false
                },
                reporte:{
                    value: '',
                    show: false
                },
                estado:{
                    value: '',
                    show: false
                },
                visualizarpdf: {
                    value: '',
                    show: false
                }
                
            },
            provinceList: [],
            districtList: [],
            localeList: [],
            rutaList: [],
            sectorList: [],
            cycleList: [],
            sucursalList: [
            ],
            periodList: [],
            diametroList: [],
            materialList: [],
            tipoRedList: [],
            tipoElementoList: [],
            rangoProfundidadList: [],
            distritoCodList: [],
            sectorCodList: [],
            manzanaCodList: [],
            cornerCodList: [],
            estadoList: [],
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
            fieldsImg : ['Imagen Ficha Tecnica'],
            openImage: false, 
            imageSrc: '',
            imageName: '',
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
                    layers: [this.baseLayers[this.baseMap]],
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
                this.wmsLayers = ALL_LAYER_BASE_REPORT_OPERACIONAL
                this.wmsLayers.map((layer) => layer.isSelected = false)
                this.map.addLayer(LAYER_MANZANAS)
                this.wmsLayersBase = this.map.getLayers().getArray()
                .filter(layer => layer.getSource() instanceof TileWMS)
                .map(layer => {
                    this.layerColors.push(layer.get('styleColor') || '#fff');
                    layer.setVisible(true)
                    return layer;
                });
                // this.categoryList =  parseCategoryList(this.wmsLayers);
                // this.sectorList = parseSectorList(this.wmsLayers);
                // console.log(this.sectorList);
                //Add print area
                //this.initShowDetailsElement();
                this.initDrawInteraction();
                this.initShowLabelElement();
                this.scaleList = getScaleList();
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
                this.wmsLayersInfo = this.wmsLayers.filter(layer => layer.getVisible() && layer.get('typeInfo') !== 'Ficha').map(layer => {
                    return {
                        source: layer.getSource(),
                        showFields: layer.get('showFields'),
                        priority: layer.get('priority')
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

            initShowDetailsElement(){
                //Aqui se van a considerar las capas fichas.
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

                this.map.on('singleclick', (event) => {
                    if(this.showPrintActive) return
                    const viewResolution = (event.map.getView().getResolution())
                    const url = LAYER_FICHA_COMERCIAL.getSource().getFeatureInfoUrl(
                        event.coordinate,
                        viewResolution,
                        'EPSG:3857', {
                            'INFO_FORMAT': 'application/json'
                        })
                    if (url) {
                        fetch(url)
                            .then((response) => response.json())
                            .then((json) => {
                                if (json.features.length > 0) {
                                    const default_image = 'images/comercial-test.jpg'
                                    const default_document = 'documents/test-documento.docx'
                                    const features = json.features[0]
                                    const properties = features.properties
                                    const imageDefault = '<img src="images/comercial-test.jpg" alt="Imagen" style="max-width: 100%; height: auto;">'
                                    popupContent.innerHTML = `<ul>
                                    <li><strong>Nombre de cliente:</strong> <br> ${properties.clientname ?? '-'}</li>
                                    <li><strong>Dni:</strong> <br> ${properties.dni ?? '-'}</li>
                                    <li>
                                        <strong>Imagenes:</strong> <br> ${properties.de_name ?? '-'} <br> ${imageDefault}
                                        <a href="${default_image}" download="imagen.jpg" style="color: #007bff; text-decoration: underline;">Descargar imagen</a>
                                    </li>
                                    <li>
                                        <strong>Documentos:</strong> <br> 
                                        <ul>
                                            <li>
                                                <a href="${default_document}" download="documento.docx" style="color: #007bff; text-decoration: underline;">test-documento.docx</a>
                                            </li>
                                        </ul>
                                    </li>
                                    </ul>`;
                                    overlay.setPosition(event.coordinate);
                                    popupContainer.style.display = 'block';
                                }else {
                                    popupContainer.style.display = 'none';
                                }
                        })
                        .catch((error) => console.error('Error al obtener la información de la capa:', error));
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
    
            async displayFeatureOnMap(layerUrl, params = null) {

                if(params?.styleColor) this.styleColor = params.styleColor
                this.map.removeLayer(this.lastElementLayer);
                this.openModalData = false;
                this.openData = true;

                const vectorSource = await new Vector({
                    format: new GeoJSON(),
                    url: layerUrl,
                    strategy: all
                });

                this.lastElementLayer = new VectorLayer({
                    source: vectorSource,
                    style: new Style({
                        stroke: new Stroke({
                            color: this.styleColor,
                            width: 2
                        }),
                        fill: new Fill({
                            color: hexToRgba(this.styleColor)
                        })
                    })
                });
            
                this.map.addLayer(this.lastElementLayer);
            
                // Espera a que el vectorSource cargue los datos
                vectorSource.once('change', () => {
                    if (vectorSource.getState() === 'ready') {
                        const features = vectorSource.getFeatures();
                        features.forEach(feature => {
                            const properties = feature.getProperties();
                            this.ListDataElement = properties;
                        });
                        const extent = vectorSource.getExtent();
                        this.map.getView().fit(extent, { duration: 1000, maxZoom: 15 });
                    }
                });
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
                    'RED_DIAMETRO': async () => {
                        this.modalFilter.diametro.show = true
                        this.uriReport = '/data-red-diametro'
                        this.typeFeature = typeFeature
                        await this.diametroLayers();
                    },
                    'RED_MATERIAL': async () => {
                        this.modalFilter.material.show = true
                        this.uriReport = '/data-red-material'
                        this.typeFeature = typeFeature
                        await this.materialLayers();
                    },
                    'TUBERIA_DIAMETRO': async () => {
                        this.modalFilter.diametro.show = true
                        this.uriReport = '/data-tuberia-diametro'
                        this.typeFeature = typeFeature
                        await this.diametroLayers();
                    },
                    'TIPO_RED': async () => {
                        this.modalFilter.tipoRed.show = true
                        this.uriReport = '/data-tipo-red'
                        this.typeFeature = typeFeature
                        await this.tipoRedLayers();
                    },
                    'DATOS_ELEMENTOS': async () => {
                        this.modalFilter.tipoElemento.show = true
                        this.uriReport = '/data-dato-elemento'
                        this.typeFeature = typeFeature
                        await this.tipoElementoLayers();
                    },
                    'TUBERIA_MATERIAL': async () => {
                        this.modalFilter.material.show = true
                        this.uriReport = '/data-tuberia-material'
                        this.typeFeature = typeFeature
                        await this.materialLayers();
                    },
                    'BUZON_PROFUNDIDAD': async () => {
                        this.modalFilter.rangoProfundidad.show = true
                        this.uriReport = '/data-buzon-profundidad'
                        this.typeFeature = typeFeature
                        await this.rangoProfundidadLayers();
                    },
                    'ESQUINEROS': async () => {
                        this.modalFilter.distritoCod.show = true
                        this.modalFilter.sectorCod.show = true
                        this.modalFilter.manzanaCod.show = true
                        this.modalFilter.cornerCod.show = true
                        this.uriReport = '/data-esquinero'
                        this.typeFeature = typeFeature
                        await this.distritoCodLayers();
                    },
                    'BUZON_ESTADO': async () => {
                        this.modalFilter.estado.show = true
                        this.uriReport = '/data-buzon-estado'
                        this.typeFeature = typeFeature
                        await this.estadoLayers();
                    },
                    'ESTRUCTURA_NO_LINEALES': async () => {
                        this.modalFilter.tiponolineal.show = true
                        this.uriReport = '/data-estructura-no-lineales'
                        this.typeFeature = typeFeature
                        await this.TipoLayers();
                    },
                    'PLANTAS_TRATAMIENTO_AGUA_RESIDUALES': async () => {
                        this.modalFilter.ptar.show = true
                        this.uriReport = '/data-ptar'
                        this.typeFeature = typeFeature
                    },
                    'BUZON_POR_ANTIGUEDAD': async () => {
                        this.modalFilter.rangoAntiguedad.show = true
                        this.uriReport = '/data-buzon-antiguedad'
                        this.typeFeature = typeFeature
                        await this.rangoProfundidadLayers();
                    },
                    'INCIDENCIA_EN_TUBERIAS': async () => {
                        this.modalFilter.fecha_inicio.show = true
                        this.modalFilter.fecha_fin.show = true
                        this.uriReport = '/data-incidencia-en-tuberias'
                        this.typeFeature = typeFeature
                    },
                    'INCIDENCIA_POZO_ESTACIONES': async () => {
                        this.modalFilter.fecha_inicio.show = true
                        this.modalFilter.fecha_fin.show = true
                        this.uriReport = '/data-incidencia-pozo-estacion'
                        this.typeFeature = typeFeature
                    },
                    'ATENCION_DE_INCIDENCIA': async () => {
                        this.modalFilter.fecha_inicio.show = true
                        this.modalFilter.fecha_fin.show = true
                        this.uriReport = '/data-atencion-de-incidencia'
                        this.typeFeature = typeFeature
                    },
                    'TOPOLOGIA_URBANISMO': async () => {
                        this.modalFilter.distritoCod.show = true
                        this.modalFilter.sectorCod.show = true
                        this.modalFilter.manzanaCod.show = true
                        this.modalFilter.cornerCod.show = true
                        this.uriReport = '/data-topologia-urbanismo'
                        this.typeFeature = typeFeature
                        await this.distritoCodLayers();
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
                this.isLoading = true;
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
                    await fetch('/reports-visor', {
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
                    await fetch('/reports-excel', {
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
                this.isLoading = true
                try {
                    const response = await fetch(`/data-provincias`); 
                    result = await response.json();
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.provinceList = result
            },


            async disctrictLayers(event) {
                const provincia = this.modalFilter.province.value
                const params = { provincia }
                const url = '/data-distritos'
                let result = null
                this.isLoading = true
                try {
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
                this.isLoading = true
                try {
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
                let result = null
                const {target : {value}} = event
                this.isLoading = true
                try {
                    const response = await fetch(`/api/layers?layer_type=Sector&valueId=${value}`); 
                    result = await response.json();
                    this.sectorList = result.data
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
            },

            async cycleLayers(event){
                let result = null
                const {target : {value}} = event
                const params = { "limit": 10, "offset": 0 }
                const url = '/data-ciclo'
                this.isLoading = true
                try {
                    const result = await postDataApiList({url, params})
                    const arrayResult = result?.data?.ciclos_norte || []
                    this.cycleList = getParseForId(arrayResult, value, 'NombreCiclo');
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
            },

            async periodLayers(event){
                const localidad = this.modalFilter.localidad.value
                const params = { localidad }

                const urlLocale = {
                    'RUTAS' : () => '/data-rutas',
                    'SECTOR': () => '/data-sectores',
                    'DEFAULT': () => '/data-periodos'
                }

                const url = this.changeLocale ? urlLocale[this.changeLocale]() : urlLocale['DEFAULT']()

                let result = null
                this.isLoading = true
                try {
                    result = await postDataApiList({url, params})
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }

                const resultlLocale = {
                    'RUTAS' : () => this.rutaList = result,
                    'SECTOR': () => this.sectorList = result,
                    'DEFAULT': () => this.periodList = result
                }

                const resultChange = this.changeLocale ? resultlLocale[this.changeLocale]() : resultlLocale['DEFAULT']()
                return resultChange
            },
            async TipoLayers() {
                let result = null
                this.isLoading = true
                try {
                    const response = await fetch(`/data-tiponolineales`); 
                    result = await response.json();
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.TipoNoLinealList = result
            },
            async ReportLayers() {
                let result = null
                this.isLoading = true
                try {
                    const response = await fetch(`/data-repincidentes`); 
                    result = await response.json();
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.ReportList = result
            },
            async diametroLayers() {
                let result = null
                this.isLoading = true
                try {
                    const response = await fetch(`/data-diametro`); 
                    result = await response.json();
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.diametroList = result
            },

            async materialLayers() {
                let result = null
                this.isLoading = true
                try {
                    const response = await fetch(`/data-material`); 
                    result = await response.json();
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.materialList = result
            },
            
            async tipoRedLayers() {
                let result = null
                this.isLoading = true
                try {
                    const response = await fetch(`/data-listar-tipo-red`); 
                    result = await response.json();
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.tipoRedList = result
            },

            async tipoElementoLayers() {
                let result = null
                this.isLoading = true
                try {
                    const response = await fetch(`/data-tipo-elemento`); 
                    result = await response.json();
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.tipoElementoList = result
            },

            async rangoProfundidadLayers() {
                let result = null
                this.isLoading = true
                try {
                    const response = await fetch(`/data-rango-profundidad`); 
                    result = await response.json();
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.rangoProfundidadList = result
            },

            async distritoCodLayers() {
                let result = null
                this.isLoading = true
                try {
                    const response = await fetch(`/data-distrito-cod`); 
                    result = await response.json();
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.distritoCodList = result
            },

            async sectorCodLayers(event) {
                const distrito = this.modalFilter.distritoCod.value
                const params = { distrito }
                const url = '/data-sector-cod'
                let result = null
                this.isLoading = true
                try {
                    result = await postDataApiList({url, params})
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.sectorCodList = result
            },

            async manzanaCodLayers(event) {
                const sector = this.modalFilter.sectorCod.value
                const params = { sector }
                const url = '/data-manzana-cod'
                let result = null
                this.isLoading = true
                try {
                    result = await postDataApiList({url, params})
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.manzanaCodList = result
            },

            async cornerCodLayers(event) {
                const manzana = this.modalFilter.manzanaCod.value
                const params = { manzana }
                const url = '/data-corner-cod'
                let result = null
                this.isLoading = true
                try {
                    result = await postDataApiList({url, params})
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.cornerCodList = result
            },

            async estadoLayers() {
                let result = null
                this.isLoading = true
                try {
                    const response = await fetch(`/data-estado`); 
                    result = await response.json();
                } catch (error) {
                    console.error(error)
                    result = []
                } finally {
                    this.isLoading = false
                }
                this.estadoList = result
            },


            async getDataToReport(){

                if(this.vectorLayerSelected) {
                    this.map.removeLayer(this.vectorLayerSelected)
                    this.openData = false;
                }

                let resultData = []
                const visibleFilters = getFiltersFieldsReport(this.modalFilter);
                const params = { ...visibleFilters }
                const url = this.uriReport
                this.isLoading = true
                try {
                    resultData = await postDataApiList({url, params})
                    const features = resultData.features;

                    if(!!features?.length){
    
                        const newFeatures = removeZFromFeatureCollection(resultData)
                        const vectorSource = new Vector({
                            features: new GeoJSON().readFeatures(newFeatures, {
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
                        this.setPointerMove()
                        this.adjustmentViewBox()
     
                    }
                } catch (error) {
                    console.log(error)
                    this.wmsLayers[this.indexReport].isSelected = false
                } finally {
                    this.openModalData = false
                    this.isLoading = false
                }
            },

            setClickFeatureStyle() {
                // Guardamos una referencia del feature seleccionado previamente para restaurar su estilo si es necesario
                let selectedFeature = null;
            
                this.map.on('click', async (event) => {
                    // Restaurar el estilo del feature previamente seleccionado, si existe
                    if (selectedFeature) {
                        selectedFeature.setStyle(this.defaultStyle); // Regresa al estilo inicial (azul)
                        selectedFeature = null;
                    }
            
                    // Detecta si hay un feature en la posición del clic
                    this.map.forEachFeatureAtPixel(event.pixel, async (feature) => {
                        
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

                        const id = properties?.globalid ?? null;
                        const label = 'Ficha Tecnica';
                        let result = {};

                        try {
                            const response = await fetch(`/api/data-element?elementId=${id}&layer=${label}`);
                            const properties = await response.json();
                            console.log({properties})
                            result = properties?.data[0] || [];
                        } catch (error) {
                            console.log({error})
                        }

                        this.openData = true;
                         // Almacenar las propiedades en una variable
                        this.ListDataElement = result;
                    });
                });
            },

            async getDataUsuarioManzanaLote(atipicData){

                if(this.vectorLayerSelected) this.map.removeLayer(this.vectorLayerSelected)

                try {
                    const url = '/data-usuario-manzana-lote';
                    const payload = {
                        url, 
                        style : POLYGON, 
                        params : {
                            strokeColor : 'red'
                        }
                    }
                    const { vectorLayer, vectorSource } = getLayerData(payload, atipicData)
                    this.vectorLayerSelected = vectorLayer
                    this.vectorSourceSelected = vectorSource
                    this.map.addLayer(this.vectorLayerSelected);

                    vectorSource.once('change', () => {
                        if (vectorSource.getState() === 'ready') {
                            this.openReportAtipic = false;
                        }
                    });
                    
                } catch (error) {
                    throw new Error(error);
                } 
            },

            async getDataAtipicsUser(){

                if(this.vectorLayerSelected) this.map.removeLayer(this.vectorLayerSelected)

                try {
                    const { ciclo, periodo, sucursal } = this.modalFilter

                    const atipicApiData = await this.atipicsUserLayers({ ciclo, periodo, sucursal });
                    await this.getDataUsuarioManzanaLote(atipicApiData); 
                    
                } catch (error) {
                    console.error(error)
                    this.openReportAtipic = false;
                } 
            },

            async generatePDF(){

                this.isLoading = true;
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
                },1000)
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
                if(!validateObject) {
                    this.openData = false
                    return 
                };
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
                        var geometry = feature.getGeometry();
                        var extent = geometry.getExtent(); // Obtener el BBOX de la geometría
                        // Actualizar el BBOX
                        bbox[0] = Math.min(bbox[0], extent[0]); // minX
                        bbox[1] = Math.min(bbox[1], extent[1]); // minY
                        bbox[2] = Math.max(bbox[2], extent[2]); // maxX
                        bbox[3] = Math.max(bbox[3], extent[3]); // maxY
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
            }
        }
    });
});