import AppListing from '../app-components/Listing/AppListing';

Vue.component('applicant-listing', {
    mixins: [AppListing]
});
import moment from 'moment';

Vue.filter('formatDateEge', function(value) {
  if (value) {
    const hoy = new Date();
    const dateNac = new Date(value);
    const years = hoy.getUTCFullYear() - dateNac.getUTCFullYear();
return years;

  }
});