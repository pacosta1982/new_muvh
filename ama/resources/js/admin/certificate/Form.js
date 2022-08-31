import AppForm from '../app-components/Form/AppForm';

Vue.component('certificate-form', {
    mixins: [AppForm],
    props:['applicants'],
    data: function() {
        return {
            form: {
                fecha_tr:  '' ,
                applicants: ''

            }
        }
    },
    methods: {
        customLabel({ names, last_names, government_id }) {
          return `${government_id} - ${names} ${last_names?last_names:''}`;
        }
      },

});
import moment from 'moment';
Vue.filter('formatDate', function(value) {
  if (value) {
      return moment(String(value)).format('DD/MM/YYYY')
  }
});