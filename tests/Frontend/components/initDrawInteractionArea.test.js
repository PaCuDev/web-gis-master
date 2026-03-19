import { describe, it, expect, vi, beforeEach } from 'vitest';
import { Vector as VectorSource } from 'ol/source';
import VectorLayer from 'ol/layer/Vector';
import { Fill, Stroke, Style, Circle } from 'ol/style';
import Map from 'ol/Map';
import View from 'ol/View';
import { fromLonLat } from 'ol/proj';
import { Polygon } from 'ol/geom';
import Feature from 'ol/Feature';
import Modify from 'ol/interaction/Modify';
import Translate from 'ol/interaction/Translate';
import Collection from 'ol/Collection';

describe('initDrawInteractionArea', () => {
    let mockInstance;

    beforeEach(() => {
        // Mock de constantes globales
        global.DEFAULT_SCALE_DPI = 96;
        global.INCHES_PER_METER = 39.37;
        global.ZOOM_LEVEL_RESOLUTION = 156543.03392804097;
        global.ZARUMILLA_POINT = [-80.274, -3.499]; // Coordenadas simuladas

        // Mock de la instancia y el mapa
        mockInstance = {
            map: new Map({
                view: new View({
                    center: fromLonLat(ZARUMILLA_POINT),
                    zoom: 10,
                }),
                layers: [],
            }),
            vectorLayerArea: null,
        };
    });

    it('debería inicializar la capa de interacción y crear un área de impresión', () => {
        const initDrawInteractionArea = function (scale = 500, width = 210, height = 297) {
            const resolution = scale / (DEFAULT_SCALE_DPI * INCHES_PER_METER);
            const baseZoomLevel = Math.log2(ZOOM_LEVEL_RESOLUTION / resolution);
            const zoomLevel = baseZoomLevel + 1;
            const view = this.map.getView();
            view.animate({
                zoom: zoomLevel,
                duration: 1000,
            });

            const source = new VectorSource();
            this.vectorLayerArea = new VectorLayer({
                source: source,
                style: new Style({
                    fill: new Fill({
                        color: 'rgba(255, 255, 255, 0)',
                    }),
                    stroke: new Stroke({
                        color: '#ffcc33',
                        width: 4,
                    }),
                    image: new Circle({
                        radius: 7,
                        fill: new Fill({
                            color: '#ffcc33',
                        }),
                    }),
                }),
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
                features: new Collection([printAreaFeature]),
            });

            this.map.addInteraction(translate);
        };

        // Ejecuta el método
        initDrawInteractionArea.call(mockInstance, 1000, 300, 400);

        // Verifica que la capa vectorial se haya agregado al mapa
        expect(mockInstance.map.getLayers().getLength()).toBe(1);
        const vectorLayer = mockInstance.map.getLayers().item(0);
        expect(vectorLayer).toBeInstanceOf(VectorLayer);

        // Verifica que el área de impresión se haya creado
        const source = vectorLayer.getSource();
        expect(source.getFeatures()).toHaveLength(1);

        const printAreaFeature = source.getFeatures()[0];
        expect(printAreaFeature.getGeometry()).toBeInstanceOf(Polygon);

        // Verifica que se hayan agregado las interacciones de modificar y trasladar
        const interactions = mockInstance.map.getInteractions().getArray();
        expect(interactions.some((i) => i instanceof Modify)).toBe(true);
        expect(interactions.some((i) => i instanceof Translate)).toBe(true);
    });
});
