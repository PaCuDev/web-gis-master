import { GeoJSON } from 'ol/format'
import { all } from 'ol/loadingstrategy'
import Vector from "ol/source/Vector.js";
import { Vector as VectorLayer } from 'ol/layer.js';
import { POLYGON_STRUCTURE, POINT_STRUCTURE } from "./style";
import { Style } from 'ol/style.js'

const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

export const getLayerData = (payload, atipicData = []) => {
    const { url, style, params } = payload
    const vectorSource = new Vector({
        format: new GeoJSON(),
        url,
        strategy: all
    });

    const styleVectorSource = getStyleData(style, params)

    const vectorLayer = new VectorLayer({
        source: vectorSource,
        style: new Style(styleVectorSource)
    });

    if(!!atipicData.length){
        console.log({atipicData})
        vectorSource.on('featuresloadend', (event) => {
            const loadedFeatures = event.features;
            let updateFeatures = []
            loadedFeatures.forEach((feature) => {
                const usercode = feature.get('usercode');
                const matchingData = atipicData.find(item => item.suministro.padStart(8, '0') === usercode);
    
                if (matchingData) {
                    feature.setProperties({
                        ...feature.getProperties(),
                        ...matchingData
                    });
                    updateFeatures.push(feature)
                }
            });

            // Verificar si hay features actualizadas
            if (updateFeatures.length > 0) {
                vectorSource.clear();
                vectorSource.addFeatures(updateFeatures);
                vectorLayer.getSource().changed();
            } 
        });
    }

    return {vectorLayer,vectorSource}
} 

export const getStyleData = (style, params) => {
    const styleData = {
        polygon : (params) => POLYGON_STRUCTURE(params),
        point : (params) => POINT_STRUCTURE(params)
    }
    return styleData[style](params)
}

export const postDataApiList = async (payload) => {
    const {url, params} = payload
    try {
        const response = await fetch(url,{
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(params),
        });

        return await response.json();
    } catch (error) {
        throw new Error(error);
    }
}

export const getDataApiSunass = async (params) => {
    try {
        const url = '/data-api-sunass'
        const resultDataSunass = await postDataApiList({url,params})
        const convertObjectToArray = (resultDataSunass.data) ? Object.values(resultDataSunass.data) : []
        if(!(resultDataSunass.status === "success" && convertObjectToArray.length > 0)) return []
        return convertObjectToArray;
    } catch (error) {
        throw new Error(error)
    }
}

