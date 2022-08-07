import AppForm from '../app-components/Form/AppForm';

Vue.component('construction-entity-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                name:  '' ,
                bank_name:  '' ,
                cta_cte:  '' ,
                const_ruc:  '' ,
                razon_social:  '' ,
                repre:  '' ,
                nro_ci:  '' ,
                
            }
        }
    }

});