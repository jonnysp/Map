<?php
namespace Jonnysp\Map\Widget;

use Contao\Widget;
use Contao\StringUtil;

class PositionSelectorField extends Widget
{
    protected $strTemplate = 'be_widget';
    protected $blnSubmitInput = true;

    public function generate(): string
    {
        $GLOBALS['TL_JAVASCRIPT'][] = 'bundles/jonnyspmap/leaflet.js';
        $GLOBALS['TL_CSS'][] = 'bundles/jonnyspmap/leaflet.css';

        $olmapname = 'olmap' . $this->__get('currentRecord') . '_' . $this->strId;

        if (!is_array($this->varValue)) {
            $this->varValue = array_values(StringUtil::deserialize($this->varValue, true));
        }

        $lat = isset($this->varValue[0]) && '' !== $this->varValue[0] ? $this->varValue[0] : 0;
        $lng = isset($this->varValue[1]) && '' !== $this->varValue[1] ? $this->varValue[1] : 0;
        $zoom = isset($this->varValue[2]) && '' !== $this->varValue[2] ? $this->varValue[2] : 5;

        $canvasId = $olmapname . '_canvas';

        $returnHTML = '<div class="tl_text" id="' . $canvasId . '" style="width:auto; height:300px;"></div>
            <script type="text/javascript">
            (function() {
                var mapName = "' . $olmapname . '";
                var canvasId = "' . $canvasId . '";
                var fieldId = "' . $this->strId . '";
                
                var defaultZoom = 3;
                var minZoom = 1;
                var maxZoom = 19;
                var marker = null;
                var markerpos = [' . $lat . ', ' . $lng . '];
                var markerzoom = ' . $zoom . ';
                var mapInstance = null;

                var markerIcon = L.icon({
                    iconUrl: "bundles/jonnyspmap/images/marker-icon.png",
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -30]
                });

                function onZoomed(e) {
                    markerzoom = mapInstance.getZoom();
                    var zoomInput = document.getElementById("ctrl_" + fieldId + "_2");
                    if (zoomInput) {
                        zoomInput.value = markerzoom;
                    }
                }

                function onMapClick(e) {
                    markerpos = e.latlng;
                    markerzoom = mapInstance.getZoom();

                    var latInput = document.getElementById("ctrl_" + fieldId + "_0");
                    var lngInput = document.getElementById("ctrl_" + fieldId + "_1");
                    var zoomInput = document.getElementById("ctrl_" + fieldId + "_2");

                    if (latInput) latInput.value = e.latlng.lat;
                    if (lngInput) lngInput.value = e.latlng.lng;
                    if (zoomInput) zoomInput.value = markerzoom;

                    if (marker !== null) {
                        mapInstance.removeLayer(marker);
                    }

                    marker = L.marker(e.latlng, { icon: markerIcon }).addTo(mapInstance);
                    mapInstance.flyTo(markerpos, markerzoom);
                }

                function initMap() {
                    var container = document.getElementById(canvasId);
                    if (!container || mapInstance) {
                        return;
                    }

                    mapInstance = L.map(canvasId).setView(markerpos, markerzoom);

                    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                        maxZoom: maxZoom,
                        minZoom: minZoom,
                    }).addTo(mapInstance);

                    marker = L.marker(markerpos, { icon: markerIcon }).addTo(mapInstance);
                    mapInstance.flyTo(markerpos, markerzoom);

                    mapInstance.on("zoomend", onZoomed);
                    mapInstance.on("click", onMapClick);
                }

                if (document.readyState === "complete" || document.readyState === "interactive") {
                    initMap();
                } else {
                    window.addEventListener("DOMContentLoaded", initMap);
                }

                setTimeout(initMap, 150);
                setTimeout(initViewer, 500);
            })();
            </script>';

        $arrFields = [];
        for ($i = 0; $i < 3; $i++) {
            $arrFields[] = sprintf(
                '<input type="text" name="%s[]" id="ctrl_%s" class="tl_text_3" value="%s" %s onfocus="Backend.getScrollOffset()">',
                $this->strName,
                $this->strId . '_' . $i,
                StringUtil::specialchars((string) ($this->varValue[$i] ?? '')),
                $this->getAttributes()
            );
        }

        return $returnHTML . sprintf(
            '<div id="ctrl_%s"%s>%s</div>%s',
            $this->strId,
            ($this->strClass !== '' ? ' class="' . $this->strClass . '"' : ''),
            implode(' ', $arrFields),
            $this->wizard
        );
    }
}