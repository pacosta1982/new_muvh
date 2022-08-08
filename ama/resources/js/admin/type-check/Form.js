import AppForm from '../app-components/Form/AppForm';

Vue.component('type-check-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                name:  '' ,
                
            }
        }
    }

});