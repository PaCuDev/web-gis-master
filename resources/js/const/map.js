export const ZARUMILLA_POINT = [-80.269461, -3.492723];
export const ZOOM = 16;

export const ONLY_ROUNDED = 'rounded h-5';
export const FULL_ROUNDED = 'rounded-full h-5';
export const FULL_ROUNDED_LINE = 'rounded h-3';
export const GROUP_COMERCIAL = 'COMERCIAL'
export const GROUP_OPERACIONAL = 'OPERACIONAL'
export const GROUP_GEOREFERENCIA = 'BASE'

export const GROUP_REP_COMERCIAL = 'REPORTES'
export const GROUP_MAP_COMERCIAL = 'MAPAS TEMÁTICOS'

export const GROUP_REP_OPERACIONAL = 'REPORTES'
export const GROUP_MAP_OPERACIONAL = 'MAPAS TEMÁTICOS'

export const DEFAULT_SCALE_DPI = 96;
export const INCHES_PER_METER = 39.3701;
export const ZOOM_LEVEL_RESOLUTION = 156543.03

export const COLOR_OBJECT_DEFAULT = '#e31b14'

export const SIZE_DIMENSION_SHEET = {
    A4: 'A4',
    A3: 'A3',
    A2: 'A2',
    A1: 'A1',
    A0: 'A0'
}

// Tamaños de hoja en mm
export const PAPER_SIZES = {
    A4: { width: 210, height: 297 },
    A3: { width: 297, height: 420 },
    A2: { width: 420, height: 594 },
    A1: { width: 594, height: 841 },
    A0: { width: 841, height: 1189 },
};

export const SEARCH_FIELDS_USUARIOS = [
    { suministro_comercial: 'Código de suministro' }
]

export const SEARCH_FIELDS_VIAS = [
    { nombre_comercial: 'Nombre de vía',
        tipo_calle: 'Tipo de Calle' },
]

export const SEARCH_FIELDS_MANZANAS = [
    { numero_medidor_comercial: 'Código Manzana' },
]

export const SEARCH_FIELDS_LOTES = [
    { codigo_comercial: 'Código Lote' },
]

export const SEARCH_FIELDS = [
    {'Usuarios - Cajas de Agua': SEARCH_FIELDS_USUARIOS},
    {Vias: SEARCH_FIELDS_VIAS},
    {Manzanas: SEARCH_FIELDS_MANZANAS},
    {Lotes: SEARCH_FIELDS_LOTES}
]

export const SEARCH_FIELDS_SECTOR = [
    { codigo_comercial: 'Código Sector' },
]

export const SEARCH_FIELDS_REPORT = [
    {Sector: SEARCH_FIELDS_SECTOR}
]