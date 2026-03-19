import { describe, it, expect, vi } from "vitest";

// Mock de una capa de WMS
const createMockLayer = (visible, label = "Layer 1", typeLayer = "type1", image = null) => ({
  get: vi.fn((key) => {
    const properties = { label, typeLayer, image };
    return properties[key];
  }),
  setVisible: vi.fn(),
  getVisible: vi.fn(() => visible),
});

describe("toggleLayerVisibility", () => {
  it("debe alternar la visibilidad de la capa", () => {
    // Mock de una capa inicial
    const mockLayer = createMockLayer(true);

    // Función a testear
    const toggleLayerVisibility = (layer) => {
      layer.setVisible(!layer.getVisible());
    };

    // Llamar a la función con la capa simulada
    toggleLayerVisibility(mockLayer);

    // Verificar que la visibilidad haya cambiado
    expect(mockLayer.setVisible).toHaveBeenCalledWith(false); // Cambiar de true a false
    expect(mockLayer.getVisible).toHaveBeenCalled();
  });

  it("debería alternar la visibilidad correctamente cuando la capa es inicialmente invisible.", () => {
    // Mock de una capa inicial
    const mockLayer = createMockLayer(false);

    // Función a testear
    const toggleLayerVisibility = (layer) => {
      layer.setVisible(!layer.getVisible());
    };

    // Llamar a la función con la capa simulada
    toggleLayerVisibility(mockLayer);

    // Verificar que la visibilidad haya cambiado
    expect(mockLayer.setVisible).toHaveBeenCalledWith(true); // Cambiar de false a true
    expect(mockLayer.getVisible).toHaveBeenCalled();
  });
});