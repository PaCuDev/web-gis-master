import { describe, it, expect, vi, beforeEach } from 'vitest';
import tippy from 'tippy.js';

// Mock de tippy
vi.mock('tippy.js', () => ({
    default: vi.fn(),
}));

// Código que estamos probando
window.initTooltip = (element, content, options = {}) => {
    tippy(element, {
        content,
        ...options,
    });
};

describe('initTooltip', () => {
    let element;

    beforeEach(() => {
        // Crear un elemento DOM simulado
        element = document.createElement('button');
        element.textContent = 'Hover me';
    });

    it('should initialize a tooltip with content and default options', () => {
        const content = 'Test Tooltip';

        // Llamar a la función initTooltip
        window.initTooltip(element, content);

        // Verificar que tippy se llamó con los argumentos correctos
        expect(tippy).toHaveBeenCalledWith(element, {
            content: 'Test Tooltip',
        });
    });

    it('should initialize a tooltip with custom options', () => {
        const content = 'Custom Tooltip';
        const options = { placement: 'bottom', theme: 'light' };

        // Llamar a la función initTooltip con opciones personalizadas
        window.initTooltip(element, content, options);

        // Verificar que tippy se llamó con las opciones personalizadas
        expect(tippy).toHaveBeenCalledWith(element, {
            content: 'Custom Tooltip',
            placement: 'bottom',
            theme: 'light',
        });
    });
});