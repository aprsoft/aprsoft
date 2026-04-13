import './bootstrap';

import './../../vendor/power-components/livewire-powergrid/dist/powergrid';

import {Alpine, Livewire} from '../../vendor/livewire/livewire/dist/livewire.esm';
import ToastComponent from '../../vendor/usernotnull/tall-toasts/resources/js/tall-toasts'

Alpine.plugin(ToastComponent)

// Livewire.start()


import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.min.css"; // CSS local

// Inicializar Flatpickr en los inputs que quieras
document.addEventListener("DOMContentLoaded", () => {
    flatpickr(".datepicker", {
        dateFormat: "Y-m-d",
        // otras opciones que necesites
    });

     initUppercaseInputs();
});


// import { initRutFields } from './rut';
// import { initEmailFields } from './email.js';
import { initUppercaseInputs } from './uppercase.js';
import './numeric';
// import './disable-autocomplete';

// import './password-toggle';
// import './password-group.js';





