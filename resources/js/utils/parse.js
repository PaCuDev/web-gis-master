import { SEARCH_FIELDS, SEARCH_FIELDS_REPORT, INCHES_PER_METER, DEFAULT_SCALE_DPI } from '../const/map'
import { SUCURSAL_LIST } from '../services/const'
import { METERS_PER_UNIT } from 'ol/proj';

export const parseCategoryList = (layers) => {

    const parseLayers = layers.map((layer, index) => {
        return {
            index,
            label: layer.get('label'),
            styleColor: layer.get('styleColor'),
            layer: layer.getSource().getParams().LAYERS,
            layerVector: layer,
            filterFields: (() => {
                const fields = layer.get('filterFields') || {}; // Si es undefined, usa un objeto vacío
                return Object.entries(fields).reduce((acc, [key, value]) => {
                    acc[key] = Array.isArray(value) ? value : [value]; // Convierte en array si no lo es
                    return acc;
                }, {});
            })(),
            styleFormat: layer.get('styleFormat')
        }
    })
    const searchFilter = parseLayers.filter((layer) => SEARCH_FIELDS.find((field) => field[layer.label]))
    return searchFilter;
}

export const parseCategoryLabelList = (label) => {
    if(!label) return;
    const searchFilter = SEARCH_FIELDS.find((field) => field[label])
    const fields = searchFilter[label]
    return fields;
}

export const hexToRgba = (hex, opacity = 0.5) => {
    hex = hex.replace('#', '');

    let r = parseInt(hex.substring(0, 2), 16);
    let g = parseInt(hex.substring(2, 4), 16);
    let b = parseInt(hex.substring(4, 6), 16);

    return `rgba(${r}, ${g}, ${b}, ${opacity})`;
}

export const getPriorityData = (arrayDataResponse) => {
    const parseLayers = arrayDataResponse.sort((a, b) => b.priority - a.priority).filter((layer) => layer.features).reverse()
    return parseLayers ? parseLayers[0] : [];
}

export const getFieldsProperties = (properties, fields) => {
    if (!fields) return;
    const newObjectFields = fields.reduce((acc, field) => {
        if (properties.hasOwnProperty(field)) {
            acc[field] = properties[field];
        }
        return acc;
    }, {});
    return newObjectFields;
}

export const getContentData = (parseProperties) => {
    let init_content = '<strong>Info:</strong><br><ul>';
    let content = '';
    for (const [property, value] of Object.entries(parseProperties)) {
        content += `<li>${property}: ${value}</li>`;
    }
    return init_content + content + '</ul>';
}

export const getScaleList = (initScale = 500) => {

    const limit = 5000;
    let scaleList = []
    let acc = 0

    do {
        acc += initScale
        const objScale = { key: acc, value: `1:${acc}` }
        scaleList.push(objScale)
    } while (acc !== limit);

    return scaleList

}
export const parseSectorList = (layers) => {

    const parseLayers = layers.map((layer, index) => {
        return {
            index,
            label: layer.get('label'),
            styleColor: layer.get('styleColor'),
            layer: layer.getSource().getParams().LAYERS,
            filterFields: layer.get('filterFields'),
            styleFormat: layer.get('styleFormat')
        }
    })
    const searchFilter = parseLayers.filter((layer) => SEARCH_FIELDS_REPORT.find((field) => field[layer.label]))
    return searchFilter;
}

export const parseSectorLabelList = (label) => {
    const searchFilter = SEARCH_FIELDS.find((field) => field[label])
    const fields = searchFilter[label]
    return fields;
}

export const getParseForIdCycle = (array, valueId, fieldId,ciclo) => {
    const getParseArrayCiclo = ciclo.filter((element) => element.idcliclo === valueId)
    const { sucursal } = SUCURSAL_LIST.find((sucursal) => sucursal.sucursal == getParseArrayCiclo[0].sucursal)
    const getParseArray = array.filter((element) => element.sucursal === sucursal)
    console.log(getParseArray);
    const uniqueArray = getParseArray.filter((item, index, self) =>
        index === self.findIndex((t) => t[fieldId] === item[fieldId])
    );
    return uniqueArray;
}

export const getParseForId = (array, valueId, fieldId) => {
    const { sucursal } = SUCURSAL_LIST.find((sucursal) => sucursal.codsuc == valueId)
    const getParseArray = array.filter((element) => element.sucursal === sucursal)
    const uniqueArray = getParseArray.filter((item, index, self) =>
        index === self.findIndex((t) => t[fieldId] === item[fieldId])
    );
    return uniqueArray;
}

export const getFiltersFieldsReport = (filters) => {
    return Object.fromEntries(
        Object.entries(filters)
            .filter(([key, value]) => value && typeof value === 'object' && value.show === true)
            .map(([key, value]) => [key, value.value]) // Transformar para devolver solo 'value'
    );
};

export const removeZFromFeatureCollection = (featureCollection) => {
    // Asegúrate de que es una colección de features
    if (featureCollection.type === 'FeatureCollection' && Array.isArray(featureCollection.features)) {
        // Iterar sobre cada feature en la colección
        featureCollection.features = featureCollection.features.map(feature => {
            // Solo proceder si la geometría es MultiPolygon
            if (feature.geometry && feature.geometry.type === 'MultiPolygon') {
                feature.geometry.coordinates = feature.geometry.coordinates.map(polygon => {
                    return polygon.map(ring => {
                        return ring.map(coordinate => {
                            // Elimina la tercera dimensión de las coordenadas
                            return coordinate.slice(0, 2); // Solo [longitud, latitud]
                        });
                    });
                });
            }
            return feature; // Retornar el feature modificado
        });
    }
    return featureCollection; // Retornar la colección con los features modificados
}

export const resetModalFilter = (modalFilter) => {
    // Recorremos todas las propiedades del objeto modalFilter
    Object.keys(modalFilter).forEach(key => {
        // Verificamos si la propiedad es un objeto con las claves 'value' y 'show'
        if (modalFilter[key] && typeof modalFilter[key] === 'object') {
            modalFilter[key].value = '';  // Establecer value en ''
            modalFilter[key].show = false; // Establecer show en false
        }
    });
    return modalFilter;
}

export const setFileName = (titlePdf, withoutPdfTable) => {
    const nameReport = titlePdf.replace(/\s/g, '_')
    const typeReport = withoutPdfTable ? 'MAPA_TEMATICO' : 'REPORTE'
    const date = new Date().toLocaleDateString('es-ES').replace(/\//g, '-');
    return `${date}_${typeReport}_${nameReport}.pdf`
}

export const setFileNameExcel = (titlePdf, withoutPdfTable) => {
    const nameReport = titlePdf.replace(/\s/g, '_')
    const typeReport = withoutPdfTable ? 'MAPA_TEMATICO' : 'REPORTE'
    const date = new Date().toLocaleDateString('es-ES').replace(/\//g, '-');
    return `${date}_${typeReport}_${nameReport}.xlsx`
}

export const getValueWithShowTrue = (data) => {
    const result = Object.values(data).filter(item => item.show === true && item.value).map(item => item.value );
    return result.length > 0 ? result : null; // Retorna el valor o null si no se encuentra
};

export const calculateResolution = (scale, dpi = 96, units = 'm') => {
    const metersPerUnit = METERS_PER_UNIT[units];
    return (scale * metersPerUnit) / (dpi * 39.37);
}
