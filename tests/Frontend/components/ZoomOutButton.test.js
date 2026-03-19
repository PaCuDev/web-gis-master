import { describe, it, vi, beforeEach, expect } from 'vitest';

// Mock de la vista de OpenLayers
const mockView = {
    getZoom: vi.fn(() => 5), // Nivel de zoom actual
    animate: vi.fn(), // Simula la animación
};

// Mock de la función zoomOut
function zoomOut() {
    const zoom = this.view.getZoom();
    this.view.animate({ zoom: zoom - 1, duration: 300 });
}

describe('Button and zoomOut functionality with window.Alpine', () => {
    let button;

    beforeEach(() => {
        // Configurar el botón en el DOM
        document.body.innerHTML = `
            <button x-ref="zoomOut" x-on:click="zoomOut"
                class="bg-white border border-gray-300 rounded px-3 py-2 shadow">
                <i class="fa-solid fa-minus"></i>
            </button>
        `;

        // Configuración de Alpine
        window.Alpine = {
            start() {
                // Vinculamos el mock de zoomOut al botón
                document.querySelector('button').addEventListener('click', () => {
                    // Vinculamos zoomOut a Alpine
                    zoomOut.call({ view: mockView });
                });
            },
            x: {
                data() {
                    return {
                        zoomOut: zoomOut // Asignamos la función mock al evento zoomOut
                    };
                }
            }
        };

        // Inicializamos Alpine
        window.Alpine.start();

        // Configurar el botón
        button = document.querySelector('[x-ref="zoomOut"]');
    });

    it('should call zoomOut when button is clicked', () => {
        // Simular clic
        button.click();

        // Verificar que zoomOut llamó a los métodos del mock
        expect(mockView.getZoom).toHaveBeenCalledTimes(1);
        expect(mockView.animate).toHaveBeenCalledWith({
            zoom: 4, // Nivel de zoom actualizado (5 - 1)
            duration: 300,
        });
    });
});
