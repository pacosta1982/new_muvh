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
          return `${government_id} - ${names} ${last_names}`;
        }
      },

});
