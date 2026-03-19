import TileWMS from 'ol/source/TileWMS.js';
import {
    Tile as TileLayer
} from 'ol/layer.js';
import { FULL_ROUNDED, ONLY_ROUNDED, FULL_ROUNDED_LINE , GROUP_COMERCIAL, GROUP_OPERACIONAL, GROUP_GEOREFERENCIA, GROUP_REP_COMERCIAL, GROUP_MAP_COMERCIAL, GROUP_REP_OPERACIONAL, GROUP_MAP_OPERACIONAL } from '../const/map'
import { REPORT_CONEXIONES_NUEVAS, REPORT_ATIPICOS, REPORT_USUARIOS_NO_FACTURADOS, REPORT_USUARIOS_CON_DEUDAS, 
         REPORT_PREDIOS_CORTADO_DEUDA, REPORT_INVENTARIO_MEDIDORES, REPORT_CATASTRO_COMERCIAL, REPORT_ANALISIS_DEUDA, REPORT_ANALISIS_DEUDA_RECIBO,REPORT_CAMBIO_DE_MEDIDORES,REPORT_INCIDENTES_TECNICOS,REPORT_ATIPICOS_PERSISTENTES,REPORT_ATIPICOS_PROMEDIO_CATEGORIA,REPORT_INCIDENCIA_EN_TUBERIAS, REPORT_INCIDENCIA_POZO_ESTACIONES, REPORT_ATENCION_DE_INCIDENCIA,
         MAP_CAUSA_NO_LECTURA, MAP_GRANDES_CONSUMIDORES, MAP_MEDIDORES_MAS_3000, MAP_MEDIDORES_MENOS_3000, MAP_PREDIOS_A_CORTE, MAP_PREDIOS_SIN_MEDIDOR, 
         MAP_RUTAS_LECTURA, REPORT_RED_DIAMETRO, REPORT_RED_MATERIAL, MAP_CLASIFICACION_DE_PREDIOS, MAP_POTENCIALES_COSNUMIDORES_FRAUDULENTOS, REPORT_DATOS_ELEMENTOS, REPORT_TIPO_RED, REPORT_TUBERIA_DIAMETRO, REPORT_TUBERIA_MATERIAL, REPORT_TOPOLOGIA_URBANISMO,
         MAP_BUZON_ESTADO, MAP_ESTRUCTURA_NO_LINEALES, MAP_PLANTAS_TRATAMIENTO_AGUA_RESIDUALES, MAP_BUZON_PROFUNDIDAD, MAP_POR_ANTIGUEDAD, MAP_ESQUINEROS} from '../const/reports'
import { POINT, POLYGON } from '../services/const'

const VITE_MODE = import.meta.env.VITE_MODE
const VITE_API_URL = import.meta.env.VITE_API_URL
export const IP_HOST = (VITE_MODE === 'production') ? VITE_API_URL : 'localhost:8080';
export const GEOSERVER_URL = `https://${IP_HOST}/geoserver/wms`;
export const LAYER_NAME_COMERCIAL = 'laravelgis:Ficha_Comercial'
export const KEY_API_MAPTILE = '1FSGl40hP8lCOrOvOYXW';

export const LAYER_ZONAS = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Zonas',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Zonas',
    visible: false,
    styleColor: '#373fa9',
    styleRounded: ONLY_ROUNDED,
    typeLayer: GROUP_GEOREFERENCIA,
    priority: 5,
    showFields: ['zona'],
    filterFields: {
        code : 'zona'
    }
});

export const LAYER_LOTES = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Lotes',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Lotes',
    visible: true,
    styleColor: '#189ca5',
    styleRounded: ONLY_ROUNDED,
    typeLayer: GROUP_GEOREFERENCIA,
    priority: 8,
    showFields: ['lote','district'],
    filterFields: {
        code : 'lote'
    },
    defaultZoom: 16
});

export const LAYER_ASENTAMIENTO_HUMANO = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Asentamiento_Humano',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Asentamientos Humanos',
    visible: false,
    styleColor: '#1f3c88',
    styleRounded: ONLY_ROUNDED,
    typeLayer: GROUP_GEOREFERENCIA,
    priority: 6,
    showFields: ['aahh','district'],
    filterFields: {
        code : 'idaahh'
    }
});

export const LAYER_DISTRITO = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Distritos',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Distritos',
    visible: false,
    styleColor: '#f1c40f',
    styleRounded: ONLY_ROUNDED,
    typeLayer: GROUP_GEOREFERENCIA,
    priority: 2,
    showFields: ['valor','district'],
    defaultZoom: 14.5
});

export const LAYER_LIMITE_PROYECTO = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Limite_Proyecto',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Límites del Proyecto',
    visible: false,
    styleColor: '#2ecc71',
    styleRounded: ONLY_ROUNDED,
    typeLayer: GROUP_GEOREFERENCIA,
    priority: 1,
    showFields: ['zoname'],
    defaultZoom: 14.5
});

export const LAYER_MANZANAS = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Manzanas',
            'TILED': true,
            'FORMAT_OPTIONS': 'dpi:96'
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Manzanas',
    visible: false,
    styleColor: '#e67e22',
    styleRounded: ONLY_ROUNDED,
    typeLayer: GROUP_GEOREFERENCIA,
    priority: 7,
    filterFields: {
        code : 'manzana'
    },
    defaultZoom: 16
});

export const LAYER_SECTORES = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Sectores',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Sectores',
    visible: false,
    styleColor: '#8e44ad',
    styleRounded: ONLY_ROUNDED,
    typeLayer: GROUP_GEOREFERENCIA,
    priority: 3,
    showFields: ['sector','district'],
    defaultZoom: 14.5
});

export const LAYER_SUBSECTORES = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Subsectores',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Subsectores',
    visible: false,
    styleColor: '#1abc9c',
    styleRounded: ONLY_ROUNDED,
    typeLayer: GROUP_GEOREFERENCIA,
    priority: 4,
    showFields: ['subsector', 'sector'],
    defaultZoom: 14.5
});

export const LAYER_VIAS = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Vias',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Vias',
    visible: false,
    styleColor: '#ff00ff',
    styleRounded: FULL_ROUNDED_LINE,
    typeLayer: GROUP_GEOREFERENCIA,
    priority: 9,
    showFields: ['streetname','name', 'district'],
    filterFields: {
        code : ['name', 'streetname']
    },
    defaultZoom: 16
});

export const LAYER_LIMITE_VIAS = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Limite_Vias',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Límites de las Vías',
    visible: false,
    styleColor: '#28a745',
    styleRounded: FULL_ROUNDED_LINE,
    typeLayer: GROUP_GEOREFERENCIA,
    priority: 9,
    showFields: [],
    defaultZoom: 17
});

export const LAYER_ESQUINA = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Esquina',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Esquina',
    visible: false,
    styleColor: '#28a745',
    styleRounded: FULL_ROUNDED,
    typeLayer: GROUP_GEOREFERENCIA,
    priority: 3,
    showFields: ['corner','manzana','district'],
    styleFormat: 'Point',
    defaultZoom: 17
});

export const LAYER_ESQUINAS = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Esquinas',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Esquinas',
    visible: false,
    styleColor: '#d4af37',
    styleRounded: FULL_ROUNDED,
    typeLayer: GROUP_GEOREFERENCIA,
    priority: 3,
    showFields: [],
    styleFormat: 'Point',
    defaultZoom: 17
});

export const LAYER_FICHA_COMERCIAL = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': LAYER_NAME_COMERCIAL,
            'TILED': true,
            'FORMAT_OPTIONS': 'dpi:96'
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Usuarios - Cajas de Agua',
    visible: false,
    styleColor: '#006970',
    styleRounded: FULL_ROUNDED,
    typeLayer: GROUP_COMERCIAL,
    priority: 10,
    showFields: ['Distrito','Codigo_Predio','Manzana'],
    typeInfo: 'Ficha',
    styleFormat: 'Point',
    priority: 0,
    filterFields: {
        code : 'usercode'
    },
    defaultZoom: 17
});

export const LAYER_FICHA_DESAGUE = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Ficha_Desague',
            'TILED': true,
            'FORMAT_OPTIONS': 'dpi:96'
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Usuarios - Desagüe',
    visible: false,
    styleColor: '#A0522D',
    styleRounded: FULL_ROUNDED,
    typeLayer: GROUP_COMERCIAL,
    priority: 3,
    showFields: [],
    typeInfo: 'Ficha',
    styleFormat: 'Point',
    priority: 0,
    defaultZoom: 17
});

export const LAYER_FICHA_BUZON = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Ficha_Buzon',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Buzones',
    visible: false,
    styleColor: '#228dc3',
    styleRounded: '',
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: ['a','b1','b2','boxconditi','boxcovdes','boxmaterial','cod_b',
        'code','corner','covecondes','cover','ctubo','depth','district',
        'enabled','gasfitero','manzana','medcond','numpozo','observation','point_x','point_y',
        'sector','subsector','type','wallcond','zona','zras'],
    styleFormat: 'Point',
    image: 'buzon.png',
    defaultZoom: 16
});

export const LAYER_FICHA_ESQUINA = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Ficha_Esquina',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Ficha Esquina',
    visible: false,
    styleColor: '#1f7a74',
    styleRounded: FULL_ROUNDED,
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: ['c1','c2','comments','corner','district','eavesb1','eavesb2','gasfitero','manzana',
        'numelem','point_x','point_y','sector','subsector','zona'],
    styleFormat: 'Point',
    defaultZoom: 16
});

export const LAYER_FICHA_TECNICA = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Ficha_Tecnica',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Ficha Técnica',
    visible: false,
    imagenVisible: false,
    styleColor: '#d4af37',
    styleRounded: '',
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: ['type','manzana','corner','code','point_x','point_y','A','B2','depth','material','diampulg',
        'diamm','condición','surfacetype','ubielem','gasfitero'],
    styleFormat: 'Point',
    image: 'caja_de_agua.png',
    defaultZoom: 16
});

export const LAYER_CODO = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Ficha_Tecnica',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Codo',
    visible: false,
    disabled:true,
    exist:false,
    styleColor: '#d4af37',
    styleRounded: '',
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: [],
    styleFormat: 'Point',
    image: 'codo.png'
});

export const LAYER_CRUZ_REDUCTORA = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Ficha_Tecnica',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Cruz Reductora',
    visible: false,
    disabled:true,
    exist:false,
    styleColor: '#d4af37',
    styleRounded: '',
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: [],
    styleFormat: 'Point',
    image: 'cruz_reductora.png'
});

export const LAYER_CRUZ = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Ficha_Tecnica',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Cruz',
    visible: false,
    disabled:true,
    exist:false,
    styleColor: '#d4af37',
    styleRounded: '',
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: [],
    styleFormat: 'Point',
    image: 'cruz.png'
});

export const LAYER_GRIFO_CONTRA_INCENDIO = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Ficha_Tecnica',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Grifo Contra Incendio',
    visible: false,
    disabled:true,
    exist:false,
    styleColor: '#d4af37',
    styleRounded: '',
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: [],
    styleFormat: 'Point',
    image: 'grifo_contra_incendio.png'
});

export const LAYER_MACRIMEDIDOR = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Ficha_Tecnica',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Macromedidor',
    visible: false,
    disabled:true,
    exist:false,
    styleColor: '#d4af37',
    styleRounded: '',
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: [],
    styleFormat: 'Point',
    image: 'macromedidor.png'
});

export const LAYER_REDUCCION = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Ficha_Tecnica',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Reducción',
    visible: false,
    disabled:true,
    exist:false,
    styleColor: '#d4af37',
    styleRounded: '',
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: [],
    styleFormat: 'Point',
    image: 'reduccion.png'
});

export const LAYER_TAPON = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Ficha_Tecnica',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Tapón',
    visible: false,
    disabled:true,
    exist:false,
    styleColor: '#d4af37',
    styleRounded: '',
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: [],
    styleFormat: 'Point',
    image: 'tapon.png'
});

export const LAYER_TEE = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Ficha_Tecnica',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Tee',
    visible: false,
    disabled:true,
    exist:false,
    styleColor: '#d4af37',
    styleRounded: '',
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: [],
    styleFormat: 'Point',
    image: 'tee.png'
});

export const LAYER_T_REDUCTORA = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Ficha_Tecnica',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'T Reductora',
    visible: false,
    disabled:true,
    exist:false,
    styleColor: '#d4af37',
    styleRounded: '',
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: [],
    styleFormat: 'Point',
    image: 't_reductora.png'
});

export const LAYER_VALVULA = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Ficha_Tecnica',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Válvula',
    visible: false,
    disabled:true,
    exist:false,
    styleColor: '#d4af37',
    styleRounded: '',
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: [],
    styleFormat: 'Point',
    image: 'valvula.png'
});

export const LAYER_Y = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Ficha_Tecnica',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Y',
    visible: false,
    disabled:true,
    exist:false,
    styleColor: '#d4af37',
    styleRounded: '',
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: [],
    styleFormat: 'Point',
    image: 'y.png'
});

export const LAYER_LINEA_AGUA = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Linea_Agua',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Lineas de Agua',
    visible: false,
    styleColor: '#225291',
    styleRounded: FULL_ROUNDED_LINE,
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: ['Shape_Length','comments','diamm','enabled','material','networtype','surfacetyp','ownedby','ubielem'],
    defaultZoom: 16
});

export const LAYER_TUBERIA_BUZON = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Tuberia_Buzon',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Tuberías de buzón',
    visible: false,
    styleColor: '#a3882e',
    styleRounded: FULL_ROUNDED_LINE,
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: ['Shape_Length','cotafin','cotaini','diamm','diampulg','enabled','material',
        'ownedby','pendiente','pozofin','pozoini','surfacetyp','zaltfin','zaltini'],
    defaultZoom: 16
});

export const LAYER_FICHAS_NO_LINEALES = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Fichas_No_Lineales',
            'TILED': true
        },
        serverType: 'geoserver',
        crossOrigin: 'anonymous',
    }),
    label: 'Fichas no lineales',
    visible: false,
    styleColor: '#d4af37',
    styleRounded: FULL_ROUNDED_LINE,
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: [],
});

export const LAYER_BOMBAS = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Bombas',
            'TILED': true
        },
        serverType: 'geoserver',
    }),
    label: 'Bombas',
    visible: false,
    styleColor: '#d4af37',
    styleRounded: FULL_ROUNDED_LINE,
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,    
    showFields: [],
});

export const LAYER_POZOS = new TileLayer({
    source: new TileWMS({
        url: GEOSERVER_URL,
        params: {
            'LAYERS': 'laravelgis:Posos',
            'TILED': true
        },
        serverType: 'geoserver',
    }),
    label: 'Pozos',
    visible: false,
    styleColor: '#d4af37',
    styleRounded: FULL_ROUNDED_LINE,
    typeLayer: GROUP_OPERACIONAL,
    priority: 3,
    showFields: [],
});

export const ALL_LAYER_BASE = [
    //LAYER_ASENTAMIENTO_HUMANO,
    LAYER_DISTRITO,
    LAYER_LIMITE_PROYECTO,
    LAYER_LOTES,
    LAYER_MANZANAS,
    LAYER_SECTORES,
    LAYER_SUBSECTORES,
    LAYER_ZONAS,
    LAYER_VIAS,
    //LAYER_LIMITE_VIAS,
    // LAYER_ESQUINA,
    // LAYER_ESQUINAS,
    LAYER_FICHA_COMERCIAL,
    LAYER_FICHA_DESAGUE,
    LAYER_FICHA_BUZON,
    LAYER_FICHA_ESQUINA,
    LAYER_FICHA_TECNICA,
    LAYER_CODO,
    LAYER_CRUZ_REDUCTORA,
    LAYER_CRUZ,
    LAYER_GRIFO_CONTRA_INCENDIO,
    LAYER_MACRIMEDIDOR,
    LAYER_REDUCCION,
    LAYER_TAPON,
    LAYER_TEE,
    LAYER_T_REDUCTORA,
    LAYER_VALVULA,
    LAYER_Y,
    LAYER_LINEA_AGUA,
    LAYER_TUBERIA_BUZON,
    //LAYER_FICHAS_NO_LINEALES,
    //LAYER_BOMBAS,
    //LAYER_POZOS
];


/*COMERCIALES*/
//REPORTES
export const LAYER_REPORT_CONECTION_NEW = {
    label: 'CONEXIONES NUEVAS',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_COMERCIAL,
    modalValue: REPORT_CONEXIONES_NUEVAS,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_ATIPICS = {
    label: 'ATIPICOS',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_COMERCIAL,
    modalValue: REPORT_ATIPICOS,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_USER_NOT_INVOICED = {
    label: 'USUARIOS NO FACTURADOS',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_COMERCIAL,
    modalValue: REPORT_USUARIOS_NO_FACTURADOS,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_USER_WHIT_DEBT = {
    label: 'USUARIOS CON DEUDAS',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_COMERCIAL,
    modalValue: REPORT_USUARIOS_CON_DEUDAS,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_CUT_LAND_DEBT = {
    label: 'USUARIOS CORTADOS CON DEUDA',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_COMERCIAL,
    modalValue: REPORT_PREDIOS_CORTADO_DEUDA,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_INVENTORY_METERS = {
    label: 'INVENTARIO DE MEDIDORES',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_COMERCIAL,
    modalValue: REPORT_INVENTARIO_MEDIDORES,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_COMMERCIAL_CADASTRE = {
    label: 'PREDIOS DATOS CATASTRALES',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_COMERCIAL,
    modalValue: REPORT_CATASTRO_COMERCIAL,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_ANALITYCS_DEBT = {
    label: 'PREDIOS ANALISIS DE DEUDA',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_COMERCIAL,
    modalValue: REPORT_ANALISIS_DEUDA,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_ANALITYCS_DEBT_BILL = {
    label: 'PREDIOS ANALISIS DE DEUDA RECIBO',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_COMERCIAL,
    modalValue: REPORT_ANALISIS_DEUDA_RECIBO,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_PERSISTENCE_ATIPICS = {
    label: 'ATIPICOS PERSISTENTES',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_COMERCIAL,
    modalValue: REPORT_ATIPICOS_PERSISTENTES,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_METERS_CHANGE = {
    label: 'CAMBIO DE MEDIDORES',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_COMERCIAL,
    modalValue: REPORT_CAMBIO_DE_MEDIDORES,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_CATEGORY_AVERAGE_ATIPICS = {
    label: 'USUARIOS ATIPICOS PROMEDIO CATEGORIA',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_COMERCIAL,
    modalValue: REPORT_ATIPICOS_PROMEDIO_CATEGORIA,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_ATTENTION_INCIDENT_TECHNICAL_METERS = {
    label: 'ATENCION INCIDENTES TECNICOS MEDIDORES',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_COMERCIAL,
    modalValue: REPORT_INCIDENTES_TECNICOS,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

//MAPAS
export const LAYER_MAP_CAUSE_NOT_READING = {
    label: 'PREDIOS CAUSA NO LECTURA',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_MAP_COMERCIAL,
    modalValue: MAP_CAUSA_NO_LECTURA,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON,
    withoutPdfTable: true 
}

export const LAYER_MAP_LARGE_CUSTOMERS = {
    label: 'GRANDES CONSUMIDORES',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_MAP_COMERCIAL,
    modalValue: MAP_GRANDES_CONSUMIDORES,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON,
    withoutPdfTable: true
}

export const LAYER_MAP_METERES_LESS_3000 = {
    label: 'MEDIDORES MENOS DE 3000 M3',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_MAP_COMERCIAL,
    modalValue: MAP_MEDIDORES_MENOS_3000,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON,
    withoutPdfTable: true 
}

export const LAYER_MAP_METERES_GREATEST_3000 = {
    label: 'MEDIDORES MAS DE 3000 M3',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_MAP_COMERCIAL,
    modalValue: MAP_MEDIDORES_MAS_3000,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON,
    withoutPdfTable: true 
}

export const LAYER_MAP_VENUE_WITHOUT_METERS = {
    label: 'PREDIOS SIN MEDIDOR',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_MAP_COMERCIAL,
    modalValue: MAP_PREDIOS_SIN_MEDIDOR,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON,
    withoutPdfTable: true 
}

export const LAYER_MAP_VENUE_TO_CUT = {
    label: 'PREDIOS A CORTE',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_MAP_COMERCIAL,
    modalValue: MAP_PREDIOS_A_CORTE,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON,
    withoutPdfTable: true 
}

export const LAYER_MAP_ROUTES_READINGS = {
    label: 'RUTAS DE LECTURA',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_MAP_COMERCIAL,
    modalValue: MAP_RUTAS_LECTURA,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON,
    withoutPdfTable: true 
}

export const LAYER_MAP_CLASIFICATION_VENUES = {
    label: 'CLASIFICACION DE PREDIOS',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_MAP_COMERCIAL,
    modalValue: MAP_CLASIFICACION_DE_PREDIOS,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON,
    withoutPdfTable: true 
}

export const LAYER_MAP_POTENTIAL_CUSTOMERS_FRAUDULENT = {
    label: 'POTENCIALES CONSUMIDORES FRAUDULENTOS',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_MAP_COMERCIAL,
    modalValue: MAP_POTENCIALES_COSNUMIDORES_FRAUDULENTOS,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON,
    withoutPdfTable: true 
}

export const ALL_LAYER_BASE_REPORT_COMERCIAL = [
    LAYER_REPORT_CONECTION_NEW,
    LAYER_REPORT_ATIPICS,
    LAYER_REPORT_USER_NOT_INVOICED,
    LAYER_REPORT_USER_WHIT_DEBT,
    LAYER_REPORT_CUT_LAND_DEBT,
    LAYER_REPORT_INVENTORY_METERS,
    LAYER_REPORT_COMMERCIAL_CADASTRE,
    LAYER_REPORT_ANALITYCS_DEBT,
    LAYER_REPORT_ANALITYCS_DEBT_BILL,
    LAYER_MAP_CAUSE_NOT_READING,
    LAYER_MAP_LARGE_CUSTOMERS,
    LAYER_MAP_METERES_GREATEST_3000,
    LAYER_MAP_METERES_LESS_3000,
    LAYER_MAP_ROUTES_READINGS,
    LAYER_MAP_VENUE_WITHOUT_METERS,
    LAYER_MAP_VENUE_TO_CUT,
    LAYER_REPORT_PERSISTENCE_ATIPICS,
    LAYER_REPORT_METERS_CHANGE,
    LAYER_REPORT_CATEGORY_AVERAGE_ATIPICS,
    LAYER_REPORT_ATTENTION_INCIDENT_TECHNICAL_METERS,
    LAYER_MAP_CLASIFICATION_VENUES,
    LAYER_MAP_POTENTIAL_CUSTOMERS_FRAUDULENT
];

/*OPERACIONALES*/

//REPORTES
export const LAYER_REPORT_RED_FOR_DIAMETER = {
    label: 'REDES POR DIAMETRO',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_OPERACIONAL,
    modalValue: REPORT_RED_DIAMETRO,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_RED_FOR_MATERIALS = {
    label: 'REDES POR MATERIALES',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_OPERACIONAL,
    modalValue: REPORT_RED_MATERIAL,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_RED_PIPE_DIAMETER = {
    label: 'TUBERIAS POR DIAMETRO',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_OPERACIONAL,
    modalValue: REPORT_TUBERIA_DIAMETRO,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_TYPE_RED = {
    label: 'TIPO DE REDES',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_OPERACIONAL,
    modalValue: REPORT_TIPO_RED,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_ELEMENT_DATA = {
    label: 'DATOS TECNICOS ELEMENTOS DE LOS SISTEMAS',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_OPERACIONAL,
    modalValue: REPORT_DATOS_ELEMENTOS,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POINT
}

export const LAYER_REPORT_ELEMENT_PHYSIC_DATA = {
    label: 'DATOS FISICOS ELEMENTOS DE LOS SISTEMAS',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_OPERACIONAL,
    modalValue: REPORT_DATOS_ELEMENTOS,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POINT
}

export const LAYER_REPORT_PIPE_MATERIAL = {
    label: 'TUBERIAS POR MATERIALES',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_OPERACIONAL,
    modalValue: REPORT_TUBERIA_MATERIAL,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_URBAN_TOPOLOGY = {
    label: 'TOPOLOGIA URBANISMO',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_OPERACIONAL,
    modalValue: REPORT_TOPOLOGIA_URBANISMO,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POINT
}

export const LAYER_REPORT_INCIDENTS_PIPES = {
    label: 'INCIDENCIAS EN TUBERIAS',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_OPERACIONAL,
    modalValue: REPORT_INCIDENCIA_EN_TUBERIAS,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

export const LAYER_REPORT_INCIDENTS_BOX_STATIONS = {
    label: 'INCIDENCIAS POZOS Y ESTACIONES',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_OPERACIONAL,
    modalValue: REPORT_INCIDENCIA_POZO_ESTACIONES,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POINT
}

export const LAYER_REPORT_TIMES_ATTENTION_INCIDENTS = {
    label: 'TIEMPOS DE ATENCION DE INCIDENTES',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_REP_OPERACIONAL,
    modalValue: REPORT_ATENCION_DE_INCIDENCIA,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POLYGON
}

//MAPAS

export const LAYER_MAP_BOX_DEEP = {
    label: 'BUZONES POR PROFUNDIDAD',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_MAP_OPERACIONAL,
    modalValue: MAP_BUZON_PROFUNDIDAD,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POINT,
    withoutPdfTable: true 
}

export const LAYER_MAP_CORNERS = {
    label: 'ESQUINEROS',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_MAP_OPERACIONAL,
    modalValue: MAP_ESQUINEROS,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POINT,
    withoutPdfTable: true 
}

export const LAYER_MAP_BOX_STATE = {
    label: 'BUZONES POR ESTADO',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_MAP_OPERACIONAL,
    modalValue: MAP_BUZON_ESTADO,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POINT,
    withoutPdfTable: true 
}

export const LAYER_MAP_ESTRUCTURE_NON_LINEAR = {
    label: 'ESTRUCTURAS NO LINEALES',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_MAP_OPERACIONAL,
    modalValue: MAP_ESTRUCTURA_NO_LINEALES,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POINT,
    withoutPdfTable: true 
}
export const LAYER_MAP_PTAR = {
    label: 'PLANTAS TRATAMIENTO AGUA RESIDUALES',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_MAP_OPERACIONAL,
    modalValue: MAP_PLANTAS_TRATAMIENTO_AGUA_RESIDUALES,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POINT,
    withoutPdfTable: true 
}
export const LAYER_MAP_BOX_ANTIQUITY = {
    label: 'BUZONES POR ANTIGÜEDAD',
    visible: false,
    styleColor: '',
    typeLayer: GROUP_MAP_OPERACIONAL,
    modalValue: MAP_POR_ANTIGUEDAD,
    filterFields: [],
    usedFilterFields : false,
    typeFeature: POINT,
    withoutPdfTable: true 
}

export const ALL_LAYER_BASE_REPORT_OPERACIONAL = [
    LAYER_REPORT_RED_FOR_DIAMETER,
    LAYER_REPORT_RED_FOR_MATERIALS,
    LAYER_REPORT_RED_PIPE_DIAMETER,
    LAYER_REPORT_TYPE_RED,
    LAYER_REPORT_ELEMENT_DATA,
    LAYER_REPORT_ELEMENT_PHYSIC_DATA,
    LAYER_REPORT_PIPE_MATERIAL,
    LAYER_MAP_BOX_DEEP,
    LAYER_MAP_CORNERS,
    LAYER_MAP_BOX_STATE,
    LAYER_REPORT_URBAN_TOPOLOGY,
    LAYER_REPORT_INCIDENTS_PIPES,
    LAYER_REPORT_INCIDENTS_BOX_STATIONS,
    LAYER_REPORT_TIMES_ATTENTION_INCIDENTS,
    // LAYER_MAP_BOXES,
    LAYER_MAP_ESTRUCTURE_NON_LINEAR,
    LAYER_MAP_PTAR,
    // LAYER_MAP_PUMPING_STATIONS,
    // LAYER_MAP_RESERVATIONS,
    LAYER_MAP_BOX_ANTIQUITY
];