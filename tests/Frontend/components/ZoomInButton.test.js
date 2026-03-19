import { describe, it, vi, beforeEach, expect } from 'vitest';

// Mock de la vista de OpenLayers
const mockView = {
    getZoom: vi.fn(() => 5), // Nivel de zoom actual
    animate: vi.fn(), // Simula la animación
};

// Mock de la función zoomIn
function zoomIn() {
    const zoom = this.view.getZoom();
    this.view.animate({ zoom: zoom + 1, duration: 300 });
}

// Mock de zoomIn para Alpine.js
const zoomInMock = vi.fn(function () {
    zoomIn.call({ view: mockView }); // Llamamos al zoomIn original con el mock de vista
});

describe('Button and zoomIn functionality', () => {
    let button;

    beforeEach(() => {
        // Configurar el botón en el DOM
        document.body.innerHTML = `
            <button x-ref="zoomIn" x-on:click="zoomIn"
                class="bg-white border border-gray-300 rounded px-3 py-2 shadow">
                <i class="fa-solid fa-plus"></i>
            </button>
        `;
        button = document.querySelector('[x-ref="zoomIn"]');

        // Simulamos la inicialización de Alpine.js manualmente
        window.Alpine = {
            start() {
                // Vinculamos el mock de zoomIn al botón
                document.querySelector('button').addEventListener('click', zoomInMock);
            },
            x: {
                data() {
                    return {
                        zoomIn: zoomInMock // Asignamos la función mock al evento zoomIn
                    };
                }
            }
        };

        // Inicializamos Alpine
        window.Alpine.start();
    });

    it('should call zoomIn when button is clicked', () => {
        // Simular clic en el botón
        button.click();

        // Verificar que zoomInMock fue llamado correctamente
        expect(zoomInMock).toHaveBeenCalledTimes(1);

        // Verificar que las funciones del mock de OpenLayers se llamaron correctamente
        expect(mockView.getZoom).toHaveBeenCalledTimes(1);
        expect(mockView.animate).toHaveBeenCalledWith({
            zoom: 6, // Nivel de zoom actualizado
            duration: 300,
        });
    });
});
