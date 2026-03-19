import { describe, it, expect, vi, beforeEach } from 'vitest';
import TileLayer from 'ol/layer/Tile';
import TileJSON from 'ol/source/TileJSON';
import Map from 'ol/Map';
import View from 'ol/View';
import Overlay from 'ol/Overlay';
import { defaults } from 'ol/control';

describe('changeBaseMap', () => {
    let mockInstance;

    beforeEach(() => {
        // Mock de configuraciones iniciales
        vi.resetAllMocks();

        const KEY_API_MAPTILE = 'hsIRS4J5w9kloC0mLZ0r';
        const ZOOM = 10;
        const zarumillaPoint_ = [0, 0];

        mockInstance = {
            baseMap: 'mapTiler',
            baseLayers: {
                mapTiler: new TileLayer({
                    source: new TileJSON({
                        url: `https://api.maptiler.com/maps/streets-v2/tiles.json?key=${KEY_API_MAPTILE}`,
                        attributions: '@mapTiler',
                        crossOrigin: 'anonymous',
                    }),
                }),
                topo: new TileLayer({
                    source: new TileJSON({
                        url: `https://api.maptiler.com/maps/topo-v2/tiles.json?key=${KEY_API_MAPTILE}`,
                        attributions: '@Topo',
                        crossOrigin: 'anonymous',
                    }),
                }),
                worldImagery: new TileLayer({
                    source: new TileJSON({
                        url: `https://api.maptiler.com/maps/satellite/tiles.json?key=${KEY_API_MAPTILE}`,
                        attributions: '@Satellite',
                        crossOrigin: 'anonymous',
                    }),
                }),
                osm: new TileLayer({
                    source: new TileJSON({
                        url: `https://api.maptiler.com/maps/openstreetmap/tiles.json?key=${KEY_API_MAPTILE}`,
                        attributions: '@OpenStreetMap',
                        crossOrigin: 'anonymous',
                    }),
                }),
            },
            map: new Map({
                target: 'map',
                layers: [],
                view: new View({
                    center: zarumillaPoint_,
                    zoom: ZOOM,
                }),
                overlays: [
                    new Overlay({
                        id: 'info',
                        element: document.createElement('div'),
                        stopEvent: true,
                    }),
                ],
                controls: defaults({
                    zoom: false,
                }),
            }),
            wmsLayers: [],
            baseMaps: [
                {value: 'mapTiler', label: 'Map Tiler', visible: true},
                {value: 'worldImagery', label: 'World Imagery', visible: false},
                {value: 'osm', label: 'Open Street Map', visible: false},
                {value: 'topo', label: 'Topo', visible: false},
            ]
        };

        // Añadir capa inicial al mapa
        mockInstance.map.getLayers().push(mockInstance.baseLayers[mockInstance.baseMap]);
    });

    it('debería cambiar la capa base en el mapa', () => {
        const changeBaseMap = function (event, baseMap) {
            const { target: { checked } } = event;
            const { value } = baseMap;

            // Actualizar visibilidad
            this.baseMaps
                .filter((baseMap) => baseMap.value === value)
                .map((element) => {
                    element.visible = checked;
                });

            const mapBlank = this.baseMaps.filter((baseMap) => !!baseMap.visible);
            if (!mapBlank.length) return this.map.getLayers().removeAt(0);
            this.map.getLayers().removeAt(0);

            this.baseMaps.map((baseMap) => {
                baseMap.visible = baseMap.value === value;
            });

            this.map.getLayers().insertAt(0, this.baseLayers[value]);
        };

        const event = { target: { checked: true } };
        const baseMap = { value: 'topo' };

        changeBaseMap.call(mockInstance, event, baseMap);

        // Validar que la capa anterior fue removida
        expect(mockInstance.map.getLayers().getLength()).toBe(1);
        expect(mockInstance.map.getLayers().item(0)).toBe(mockInstance.baseLayers['topo']);
    });
});
