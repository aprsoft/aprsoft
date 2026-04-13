import '../bootstrap.js';

import '../../../vendor/power-components/livewire-powergrid/dist/powergrid.js';
import {Alpine, Livewire} from '../../../vendor/livewire/livewire/dist/livewire.esm.js';

import ToastComponent from '../../../vendor/usernotnull/tall-toasts/resources/js/tall-toasts.js'

Alpine.plugin(ToastComponent)

Livewire.start()


import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.min.css";


import { initUppercaseInputs } from './core/features/uppercase.js';
import { initNumeric } from './numeric.js';
import { initAutocomplete } from './disable-autocomplete.js';
import { initRolFields } from './rol';
import { initEmailFields } from './email.js';

// Inicializar Flatpickr en los inputs que quieras
document.addEventListener("DOMContentLoaded", () => {
    flatpickr(".datepicker", {
        dateFormat: "Y-m-d",
        // otras opciones que necesites
    });

    initUppercaseInputs();
    initNumeric();
    initRolFields();
    initEmailFields();
    // initAutocomplete();
});







