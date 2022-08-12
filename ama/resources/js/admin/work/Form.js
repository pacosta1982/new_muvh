import AppForm from '../app-components/Form/AppForm';

Vue.component('work-form', {
    mixins: [AppForm],
    props:['supervisors', 'applicants'],
    data: function() {
        return {
            form: {
                fecha_ws:  '' ,
                applicant_id:  '' ,
                supervisor_id:  '' ,
                
            }
        }
    },  methods: {
        applicantsLabel({ names, last_names, government_id }) {
          return `${government_id} - ${names} ${last_names==null?'':last_names}`;
        },
        supervisorLabel({ id, name}) {
          return `${id} - ${name} `;
        },
        applicantsLoader(selectID){
          //console.log(selectID.id)
          this.form.applicant_id=selectID.id
        },
        supervisorsLoader(selectID){
          //console.log(selectID.id)
          this.form.supervisor_id=selectID.id
        }
      },

});