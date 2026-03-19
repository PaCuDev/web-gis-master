import { describe, it, vi, beforeEach, expect } from 'vitest';
import { fromLonLat } from 'ol/proj';

// Constantes
const ZOOM = 14;
const mockView = {
    setCenter: vi.fn(), // Simula el método setCenter
    setZoom: vi.fn(), // Simula el método setZoom
};

describe('Botón y setGeolocalitationGPS funcionalidad con window.Alpine', () => {
    let button;

    // Mock de la geolocalización
    const geolocationMock = {
        getCurrentPosition: vi.fn((successCallback, errorCallback) => {
            // Llamamos al callback de éxito con coordenadas ficticias
            successCallback({
                coords: {
                    latitude: -3.5038, // Latitud ficticia
                    longitude: -80.2732, // Longitud ficticia
                },
            });
        }),
    };

    beforeEach(() => {
        // Configurar el botón en el DOM
        document.body.innerHTML = `
            <button x-ref="setGeolocalitationGPS" x-on:click="setGeolocalitationGPS"
                class="bg-white border border-gray-300 rounded px-3 py-2 shadow">
                <i class="fa-solid fa-location-dot"></i>
            </button>
        `;

        // Configuración de Alpine
        window.Alpine = {
            start() {
                // Vinculamos el mock de setGeolocalitationGPS al botón
                document.querySelector('button').addEventListener('click', () => {
                    // Vinculamos setGeolocalitationGPS a Alpine
                    setGeolocalitationGPS.call({ view: mockView });
                });
            },
            x: {
                data() {
                    return {
                        setGeolocalitationGPS: setGeolocalitationGPS // Asignamos la función mock al evento setGeolocalitationGPS
                    };
                }
            }
        };

        // Mock de la geolocalización (caso geolocalización disponible)
        global.navigator.geolocation = geolocationMock;

        // Inicializamos Alpine
        window.Alpine.start();

        // Configurar el botón
        button = document.querySelector('[x-ref="setGeolocalitationGPS"]');
    });

    it('debe llamar a setCenter y setZoom cuando se pulsa el botón y la geolocalización está disponible', () => {
        // Simular clic
        button.click();

        // Verificar que setCenter y setZoom hayan sido llamados con los valores esperados
        const expectedCoords = fromLonLat([-80.2732, -3.5038]);

        expect(mockView.setCenter).toHaveBeenCalledWith(expectedCoords);
        expect(mockView.setZoom).toHaveBeenCalledWith(ZOOM);
    });

    it('debe gestionar el error si falla la geolocalización', () => {
        // Cambiar el mock para simular un error en la geolocalización
        geolocationMock.getCurrentPosition = vi.fn((successCallback, errorCallback) => {
            errorCallback(new Error("Geolocation error"));
        });

        // Simular clic
        button.click();
    });

    it('debería mostrar una alerta si no se admite la geolocalización', () => {
        // Cambiar global.navigator.geolocation para simular que no está disponible
        global.navigator.geolocation = undefined;

        // Crear un spy para alertar
        const alertSpy = vi.spyOn(global, 'alert').mockImplementation(() => { });

        // Simular clic
        button.click();

        // Verificar que se haya mostrado una alerta
        expect(alertSpy).toHaveBeenCalledWith("La geolocalización no es soportada por este navegador.");
    });
});

// Función a probar
function setGeolocalitationGPS() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const userCoords = fromLonLat([position.coords.longitude, position.coords.latitude]);
                this.view.setCenter(userCoords);
                this.view.setZoom(ZOOM);
            },
            (error) => {
                console.error("Error al obtener la ubicación", error);
            }
        );
    } else {
        alert("La geolocalización no es soportada por este navegador.");
    }
}
