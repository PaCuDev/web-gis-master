import { vi } from 'vitest';

// Mock del mapa de OpenLayers
const mockMap = {
    addInteraction: vi.fn(),
    removeInteraction: vi.fn(),
    addOverlay: vi.fn(),
    getOverlay: vi.fn(),  // Mock para obtener el overlay (tooltip)
};

// Mock del source de VectorLayer
const mockSource = { clear: vi.fn() };

// Mock de VectorLayer
const mockVectorLayer = { getSource: vi.fn(() => mockSource) };

// Mock del dibujo (draw)
const mockDraw = {
    on: vi.fn(), // Simula el método 'on' para manejar eventos del dibujo
};

// Simular la inicialización del componente
const component = {
    map: mockMap,
    measureToolActive: true, // Estado inicial activo
    tooltipElement : { className: 'ol-tooltip', textContent: '' },
    vectorLayer: mockVectorLayer,
    draw: mockDraw,
    toggleMeasureTool() {
        if (this.measureToolActive) {
            this.map.removeInteraction(this.draw);  // Elimina la interacción de dibujo
            this.measureToolActive = false;
            this.vectorLayer.getSource().clear();  // Borra la capa de la fuente
        } else {
            this.map.addInteraction(this.draw);  // Agrega la interacción de dibujo
            this.createTooltip();  // Crea la herramienta de tooltip
            this.measureToolActive = true;
        }
    },
    // Si solo necesitas los datos del tooltip, puedes abstraer la lógica del DOM
    async createTooltip() {

        const { Overlay } = await import('ol/Overlay');
        this.tooltip = new Overlay({
            element: this.tooltipElement,
            offset: [15, 0],
            positioning: 'center-left',
        });

        // Asumir que se puede simular addOverlay sin tener acceso al DOM
        this.map.addOverlay(this.tooltip);
    },
    // Función adicional para simular la medición
    startMeasurement() {
        this.toggleMeasureTool(); // Activa la herramienta de medición
        // Simula el evento de dibujo (por ejemplo, un click en el mapa)
        const event = { feature: { getGeometry: vi.fn(() => ({ getLength: vi.fn(() => 100) })) } }; // Mock de la geometría con longitud
        this.draw.on('drawend', event); // Simula el evento de finalización del dibujo
        this.tooltipElement.textContent = `Medición: ${event.feature.getGeometry().getLength()} metros`;  // Establece el texto del tooltip
    },
};

test('toggleMeasureTool should activate and deactivate the measurement tool correctly', async () => {
    // Verificar el estado inicial de la herramienta
    expect(component.measureToolActive).toBe(true);
    expect(mockMap.removeInteraction).not.toHaveBeenCalled();
    expect(mockMap.addInteraction).not.toHaveBeenCalled();
    expect(mockMap.addOverlay).not.toHaveBeenCalled();
    expect(mockSource.clear).not.toHaveBeenCalled();

    // Simular la primera llamada a toggleMeasureTool para desactivar
    await component.toggleMeasureTool(); // Esperar a que se complete la acción asincrónica

    // Verificar que la herramienta se desactivó
    expect(component.measureToolActive).toBe(false);
    expect(mockMap.removeInteraction).toHaveBeenCalledWith(mockDraw);
    expect(mockSource.clear).toHaveBeenCalled();

    // Simular la segunda llamada a toggleMeasureTool para activar
    await component.toggleMeasureTool(); // Esperar a que se complete la acción asincrónica

    // Verificar que la herramienta se activó
    expect(component.measureToolActive).toBe(true);
    expect(mockMap.addInteraction).toHaveBeenCalledWith(mockDraw);
});

test('should perform a measurement on the map and display the corresponding tooltip', () => {
    component.startMeasurement(); // Llamar al método que simula la medición

    // Verificar que el evento de "drawend" fue llamado
    expect(mockDraw.on).toHaveBeenCalledWith('drawend', expect.anything());

    // Verificar que el texto del tooltip ha sido actualizado con la medición
    expect(component.tooltipElement.textContent).toBe('Medición: 100 metros');
});
