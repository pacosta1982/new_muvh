import AppForm from '../app-components/Form/AppForm';

Vue.component('insurance-policy-form', {
    mixins: [AppForm],
    data: function() {
        return {
            form: {
                nro_poliza:  '' ,
                concepto:  '' ,
                fecha_vigencia:  '' ,
                fecha_vencimiento:  '' ,
                fecha_desembolso:  '' ,
                importe:  '' ,
                applicant_id:  '' ,
                insurance_entity_id:  '' ,
                construction_entity_id:  '' ,
                
            }, 
            datePickerConfig: {
                dateFormat: 'Y-m-d',    
                //altInput: false, 
                //noCalendar: true,
                altFormat: 'd-m-Y',
                //locale: 'es.js',
            },
        }
    }

});