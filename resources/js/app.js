import './bootstrap';

import Swal from 'sweetalert2';
window.Swal = Swal;

import TomSelect from "tom-select";
import "tom-select/dist/css/tom-select.css";
window.TomSelect = TomSelect;
// función global para inicializar un select
window.initTomSelect = (el) => {
    if (el.tomselect) {
        el.tomselect.destroy();
    }

    new TomSelect(el, {
        allowEmptyOption: true,
        placeholder: "Elige Ruta",
        maxItems: 1,
        dropdownParent: 'body',
        controlInput: null,
        options: [], // empieza vacío
        items: [],
    });
};
import tippy from 'tippy.js';
window.initTooltip = (element, content, options = {}) => {
    tippy(element, {
        content,
        ...options
    });
};