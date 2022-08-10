import AppForm from '../app-components/Form/AppForm';

Vue.component('work-form', {
    mixins: [AppForm],
    props:['supervisors', 'applicants'],
    data: function() {
        return {
            form: {
                fecha_ws:  '' ,
                applicant:  '' ,
                supervisor:  '' ,
                
            }
        }
    },  methods: {
        applicantsLabel({ names, last_names, government_id }) {
          return `${government_id} - ${names} ${last_names==null?'':last_names}`;
        },
        supervisorLabel({ id, name}) {
          return `${id} - ${name} `;
        }
      },

});