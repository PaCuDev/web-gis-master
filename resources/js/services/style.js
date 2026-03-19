import {  Fill, Stroke, Circle } from 'ol/style.js'
import {  COLOR_STROKE_LAYER, COLOR_FILL_LAYER } from './const'

export const POLYGON_STRUCTURE = (params = null) => {

    const { strokeColor, fillColor } = params

    return {
        stroke: new Stroke({
            color: strokeColor ?? COLOR_STROKE_LAYER,
            width: 2
        }),
        fill: new Fill({
            color: fillColor ?? COLOR_FILL_LAYER
        })
    }
}

export const POINT_STRUCTURE = (params = null) => {

    const { strokeColor, fillColor } = params

    return {
        image: new Circle({
            radius: 6, // Tamaño del punto
            stroke: new Stroke({
                color: strokeColor ?? COLOR_STROKE_LAYER,
                width: 2
            }),
            fill: new Fill({
                color: fillColor ?? COLOR_FILL_LAYER
            })
        })
    }
}