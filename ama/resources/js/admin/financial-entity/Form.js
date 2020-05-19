import AppForm from '../app-components/Form/AppForm';

Vue.component('financial-entity-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                name:  '' ,
                
            }
        }
    }

});