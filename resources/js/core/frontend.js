import { initUppercaseInputs } from '../features/uppercase';
import { initNumeric } from '../features/numeric';
import { initRolFields } from '../features/rol';
import { initEmailFields } from '../features/email';
// import { initDisableAutocomplete } from '../features/disable-autocomplete';
import { initDatepickers } from '../plugins/flatpickr';
import { initOnlyChars } from '../features/only-chars';

export function initFrontendFeatures() {
    initUppercaseInputs();
    initNumeric();
    initRolFields();
    initEmailFields();
    initDatepickers();
    initOnlyChars();
    // initDisableAutocomplete();
}
