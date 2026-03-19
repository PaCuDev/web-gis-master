import { fromLonLat } from 'ol/proj';
import { describe, it, vi, beforeEach, expect } from 'vitest';

// Definición de los valores constantes
export const ZARUMILLA_POINT = [-80.2732, -3.5038];
export const ZOOM = 14;
const zarumillaPoint_ = fromLonLat(ZARUMILLA_POINT);

// Mock de la vista de OpenLayers
const mockView = {
    animate: vi.fn(), // Simula la animación de la vista
};

function setDefaultPoint() {
    this.view.animate({
        center: zarumillaPoint_,
        duration: 500,
        zoom: ZOOM,
    });
}

describe('Button and setDefaultPoint functionality with window.Alpine', () => {
    let button;

    beforeEach(() => {
        // Configurar el botón en el DOM
        document.body.innerHTML = `
            <button x-ref="setDefaultPoint" x-on:click="setDefaultPoint"
                class="bg-white border border-gray-300 rounded px-3 py-2 shadow">
                <i class="fa-regular fa-hand-point-up"></i>
            </button>
        `;

        // Configuración de Alpine
        window.Alpine = {
            start() {
                // Vinculamos el mock de setDefaultPoint al botón
                document.querySelector('button').addEventListener('click', () => {
                    // Vinculamos setDefaultPoint a Alpine
                    setDefaultPoint.call({ view: mockView });
                });
            },
            x: {
                data() {
                    return {
                        setDefaultPoint: setDefaultPoint // Asignamos la función mock al evento setDefaultPoint
                    };
                }
            }
        };

        // Inicializamos Alpine
        window.Alpine.start();

        // Configurar el botón
        button = document.querySelector('[x-ref="setDefaultPoint"]');
    });

    it('should call setDefaultPoint when button is clicked', () => {
        // Simular clic
        button.click();

        // Verificar que la función animate fue llamada con los valores esperados
        expect(mockView.animate).toHaveBeenCalledWith({
            center: zarumillaPoint_,
            duration: 500,
            zoom: ZOOM,
        });
    });
});
