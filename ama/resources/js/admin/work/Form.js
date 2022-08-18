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
                
            },
             datePickerConfig: {
              dateFormat: 'Y-m-d',    
              //altInput: false, 
              //noCalendar: true,
              altFormat: 'd-m-Y'
          },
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
Vue.component('work-form-modal', {
    mixins: [AppForm],
    props:['typechecks'],
    data: function() {
        return {
            form: {
                fecha:  '' ,
                typechecks:  '' ,
                work_id:  '' ,
                datePickerConfig: {
                 
            },
             dateFormat: 'Y-m-d',    
            //altInput: false, 
            //noCalendar: true,
            altFormat: 'd-m-Y'
        } 
        }
    },  methods: {
        applicantsLabel({ names, last_names, government_id }) {
          return `${government_id} - ${names} ${last_names==null?'':last_names}`;
        },
        typeLabel({ id, name}) {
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

