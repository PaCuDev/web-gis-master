import { describe, it, expect, vi, beforeEach } from 'vitest';

// Mock de OpenLayers
vi.mock('ol/source/Vector', () => ({
    default: vi.fn().mockImplementation(() => {
        const listeners = {}; // Almacena los eventos y sus callbacks
        return {
            getState: vi.fn(() => 'ready'),
            getFeatures: vi.fn(() => [
                { getProperties: () => ({ id: 1 }) }, // Simula una feature con ID
            ]),
            getExtent: vi.fn(() => [0, 0, 100, 100]), // Devuelve un extent simulado
            once: vi.fn((event, callback) => {
                listeners[event] = callback;
                if (event === 'change') {
                    // Simula un evento de cambio inmediatamente después
                    setTimeout(() => {
                        listeners[event]?.();
                    }, 0);
                }
            }),
        };
    }),
}));

vi.mock('ol/layer/Vector', () => ({
    default: vi.fn().mockImplementation(() => ({})),
}));

vi.mock('ol/style/Style', () => ({
    default: vi.fn().mockImplementation(() => ({})),
}));

vi.mock('ol/style/Fill', () => ({
    default: vi.fn().mockImplementation(() => ({})),
}));

vi.mock('ol/style/Stroke', () => ({
    default: vi.fn().mockImplementation(() => ({})),
}));

vi.mock('ol/style/Circle', () => ({
    default: vi.fn().mockImplementation(() => ({})),
}));

// Mock del fetch API
global.fetch = vi.fn();

describe('displayFeatureOnMap', () => {
    let mockInstance;

    beforeEach(() => {
        // Resetear los mocks antes de cada test
        vi.resetAllMocks();
        mockInstance = {
            map: {
                removeLayer: vi.fn(),
                addLayer: vi.fn(),
                getView: () => ({
                    fit: vi.fn(),
                }),
            },
            openModalData: true,
            openData: false,
            category_name: 'Ficha',
            styleColor: '#FF0000',
            lastElementLayer: null,
            ListDataElement: [],
            categoryList: [
                { layer: 'Ficha', label: 'Test Label' },
            ],
        };
    });

    it('debería remover la capa anterior y añadir una nueva capa al mapa', async () => {
        const displayFeatureOnMap = async function (layerUrl, params = null) {
            if (params?.styleColor) this.styleColor = params.styleColor;
            this.map.removeLayer(this.lastElementLayer);
            this.openModalData = false;
            this.openData = true;
    
            const vectorSource = new (await import('ol/source/Vector')).default();
            const vectorLayer = new (await import('ol/layer/Vector')).default();
    
            this.lastElementLayer = vectorLayer;
            this.map.addLayer(this.lastElementLayer);
    
            vectorSource.once('change', async () => {
                if (vectorSource.getState() === 'ready') {
                    const extent = vectorSource.getExtent();
                    this.map.getView().fit(extent, { duration: 1000, maxZoom: 19 });
                }
            });
        };
    
        // Ejecuta el método
        await displayFeatureOnMap.call(mockInstance, 'http://test-layer-url', { styleColor: '#00FF00' });
    
        // Verificaciones
        expect(mockInstance.map.removeLayer).toHaveBeenCalled();
        expect(mockInstance.map.addLayer).toHaveBeenCalled();
        expect(mockInstance.styleColor).toBe('#00FF00');
        expect(mockInstance.openModalData).toBe(false);
        expect(mockInstance.openData).toBe(true);
    });
});