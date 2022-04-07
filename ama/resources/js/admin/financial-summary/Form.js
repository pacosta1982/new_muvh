import AppForm from '../app-components/Form/AppForm';

Vue.component('financial-summary-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                applicant_id:  '' ,
                desembolso:  '' ,
                date:  '' ,
                
            }
        }
    }

});