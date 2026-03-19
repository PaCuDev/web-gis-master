import { ONLY_ROUNDED, FULL_ROUNDED_LINE, COLOR_OBJECT_DEFAULT } from '../const/map'
export function changeLayerColor(params) {
    const { layer } = params
    const type = layer?.get('styleRounded')
    const sld_body = [ONLY_ROUNDED, FULL_ROUNDED_LINE].includes(type) ? POLYGON_STYLE_SLD(params) : POINT_STYLE_SLD(params)
    layer.getSource().updateParams({
        'SLD_BODY': sld_body,
    });
}

const POLYGON_STYLE_SLD = (params) => {
    const { color, layer } = params
    const style = `
        <?xml version="1.0" encoding="UTF-8"?>
        <StyledLayerDescriptor version="1.0.0"
            xsi:schemaLocation="http://www.opengis.net/sld http://schemas.opengis.net/sld/1.0.0/StyledLayerDescriptor.xsd"
            xmlns="http://www.opengis.net/sld" xmlns:ogc="http://www.opengis.net/ogc"
            xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
            <NamedLayer>
                <Name>${layer.getSource().getParams().LAYERS}</Name>
                <UserStyle>
                    <Title>Estilos del Polygon</Title>
                    <FeatureTypeStyle>
                        ${RULE_LAYER_POLYGON(params)}
                        ${RULE_OBJECTID(params)}
                    </FeatureTypeStyle>
                </UserStyle>
            </NamedLayer>
        </StyledLayerDescriptor>
    `
    return style
}

const POINT_STYLE_SLD = (params) => {
    const { layer } = params
    const style = `
        <?xml version="1.0" encoding="UTF-8"?>
        <StyledLayerDescriptor version="1.0.0"
            xsi:schemaLocation="http://www.opengis.net/sld http://schemas.opengis.net/sld/1.0.0/StyledLayerDescriptor.xsd"
            xmlns="http://www.opengis.net/sld" xmlns:ogc="http://www.opengis.net/ogc"
            xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
            <NamedLayer>
                <Name>${layer.getSource().getParams().LAYERS}</Name>
                <UserStyle>
                    <Title>Estilos del Point</Title>
                    <FeatureTypeStyle>
                        ${RULE_LAYER_POINT(params)}
                        ${RULE_OBJECTID(params)}
                    </FeatureTypeStyle>
                </UserStyle>
            </NamedLayer>
        </StyledLayerDescriptor>
    `
    return style
}

const RULE_OBJECTID = (params) => {
    const { objectid, id, layer, OBJECTID, globalid } = params
    if (!(objectid || OBJECTID) && !id) return '';
    const fieldData = objectid ? 'objectid' : OBJECTID ? 'OBJECTID' : globalid ? 'globalid' : 'id'
    const literalData = objectid ?? OBJECTID ?? id
    const type = layer?.get('styleRounded')
    const pointStyle = `
        <Rule>
            <ogc:Filter>
                <ogc:PropertyIsEqualTo>
                    <ogc:PropertyName>${fieldData}</ogc:PropertyName>
                    <ogc:Literal>${literalData}</ogc:Literal>
                </ogc:PropertyIsEqualTo>
            </ogc:Filter>
            <PointSymbolizer>
                <Graphic>
                    <Mark>
                        <WellKnownName>circle</WellKnownName>
                        <Fill>
                            <CssParameter name="fill">${COLOR_OBJECT_DEFAULT}</CssParameter>
                        </Fill>
                    </Mark>
                    <Size>10</Size>
                </Graphic>
            </PointSymbolizer>
        </Rule>
    `
    const polygonStyle = `
        <Rule>
            <ogc:Filter>
                <ogc:PropertyIsEqualTo>
                    <ogc:PropertyName>${fieldData}</ogc:PropertyName>
                    <ogc:Literal>${literalData}</ogc:Literal>
                </ogc:PropertyIsEqualTo>
            </ogc:Filter>
            <PolygonSymbolizer>
                <Fill>
                    <CssParameter name="fill">${COLOR_OBJECT_DEFAULT}</CssParameter>
                    <CssParameter name="fill-opacity">0.2</CssParameter>
                </Fill>
            </PolygonSymbolizer>
        </Rule>
    `
    const sld_body = [ONLY_ROUNDED, FULL_ROUNDED_LINE].includes(type) ? polygonStyle : pointStyle
    return sld_body
}

const RULE_LAYER_POINT = (params) => {
    const { color, layer } = params
    const colorRule = color ??  layer.get('styleColor')
    const addLabel = layer?.get('label') === 'Usuarios - Cajas de Agua' || layer?.get('label') === 'Usuarios - Desagüe'
        ? `<MaxScaleDenominator>10000</MaxScaleDenominator>
            <TextSymbolizer>
                <Geometry>
                      <ogc:Function name="centroid">
                         <ogc:PropertyName>geom</ogc:PropertyName>
                      </ogc:Function>
                </Geometry>
                <Label>
                    <ogc:PropertyName>usercode</ogc:PropertyName>
                </Label>
                <Font>
                    <CssParameter name="font-family">Arial</CssParameter>
                    <CssParameter name="font-size">12</CssParameter>
                    <CssParameter name="font-weight">bold</CssParameter>
                </Font>
                <VendorOption name="conflictResolution">true</VendorOption>
                <VendorOption name="maxDisplacement">50</VendorOption>
                <VendorOption name="partials">false</VendorOption>
            </TextSymbolizer>` : '';
    const rule = `
        <Rule>
            <PointSymbolizer>
                <Graphic>
                    <Mark>
                        <WellKnownName>circle</WellKnownName>
                        <Fill>
                            <CssParameter name="fill">${colorRule}</CssParameter>
                        </Fill>
                    </Mark>
                    <Size>8</Size>
                </Graphic>
            </PointSymbolizer>
            ${addLabel}
        </Rule>
    `
    return rule
}

const RULE_LAYER_POLYGON = (params) => {
    const { color, layer } = params
    const colorRule = color ?? layer.get('styleColor')
    const addLabel = layer?.get('label') === 'Manzanas'
        ? `<MaxScaleDenominator>10000</MaxScaleDenominator>
            <TextSymbolizer>
                <Geometry>
                    <ogc:Function name="centroid">
                        <ogc:PropertyName>geom</ogc:PropertyName>
                    </ogc:Function>
                </Geometry>
                <Label>
                    <ogc:Function name="Concatenate">
                        <ogc:PropertyName>manzana</ogc:PropertyName>
                            <ogc:Literal> - </ogc:Literal>
                        <ogc:PropertyName>codante</ogc:PropertyName>
                    </ogc:Function>
                </Label>
                <LabelPlacement>
                    <PointPlacement>
                        <AnchorPoint>
                            <AnchorPointX>0.5</AnchorPointX>
                            <AnchorPointY>0.5</AnchorPointY>
                        </AnchorPoint>
                    </PointPlacement>
                </LabelPlacement>
                <Fill>
                    <CssParameter name="fill">#000000</CssParameter>
                </Fill>
                <Halo>
                    <Radius>2</Radius>
                    <Fill>
                        <CssParameter name="fill">#ffffff</CssParameter>
                    </Fill>
                </Halo>
            </TextSymbolizer>` : '';
    const rule = `
        <Rule>
            <PolygonSymbolizer>
                <Fill>
                    <CssParameter name="fill">${colorRule}</CssParameter>
                    <CssParameter name="fill-opacity">0.5</CssParameter>
                </Fill>
                <Stroke>
                    <CssParameter name="stroke">#0000000</CssParameter>
                    <CssParameter name="stroke-width">1.5</CssParameter>
                </Stroke>
            </PolygonSymbolizer>
            ${addLabel}
        </Rule>
    `
    return rule
}
