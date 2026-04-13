import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.min.css";

export function initDatepickers() {
    flatpickr(".datepicker", {
        dateFormat: "Y-m-d",
    });
}
