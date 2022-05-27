import AppForm from '../app-components/Form/AppForm';

Vue.component('insurance-entity-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                title:  '' ,
                
            }
        }
    }

});