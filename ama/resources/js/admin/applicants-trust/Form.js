import AppForm from '../app-components/Form/AppForm';

Vue.component('applicants-trust-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                applicant_id:  '' ,
                trust_id:  '' ,
                
            }
        }
    }

});