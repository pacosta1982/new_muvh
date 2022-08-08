import AppForm from '../app-components/Form/AppForm';

Vue.component('work-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                fecha_ws:  '' ,
                applicant_id:  '' ,
                supervisor_id:  '' ,
                
            }
        }
    }

});