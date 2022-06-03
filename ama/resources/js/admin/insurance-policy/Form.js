import AppForm from '../app-components/Form/AppForm';

Vue.component('insurance-policy-form', {
    mixins: [AppForm],
    props: ["government_id"],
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
            conceptOption: [
                { text: 'Anticipo Financiero (100%)', value: 1 },
                { text: 'Fiel Cumplimiento (10%)', value: 2 },
            ],

            datePickerConfig: {
                dateFormat: 'Y-m-d',    
                //altInput: false, 
                //noCalendar: true,
                altFormat: 'd-m-Y',
                //locale: 'es.js',
            },
        }
    },
   mounted(){
    //this.government_id
                    axios.get('/admin/transfer-orders/'+this.government_id+'/findApplicant').then(
                        (response) => {
                            if(response.data.cod==0){
                                this.$notify({ group: 'auth', 
                                type:'warn',
                                text: 'El numero de cedula ingresado no se ha podido encontrar!!' })
                            }else{
                                //console.log('findApplicant '+this.form.government_id)
                                //console.log(response.data)
                                var lastname;
                                if(response.data.data.last_names===null){
                                    lastname='';
                                }else{
                                    lastname=response.data.data.last_names;
                                }
                                this.form.name=response.data.data.names+" "+lastname
                                //this.form.last_names=response.data.data.last_names
                                this.form.financial_entity_id=response.data.data.financial_entity
                                this.form.construction_entity_id=response.data.data.construction_entity
                                this.form.construction_entity_name=response.data.data.construction.name
                                this.form.financial_entity_name=response.data.data.financial.name
                                this.form.applicant_id=response.data.data.id
                                this.polizalists=response.data.data.insurance_policies
                            }
                        });
            
            },
            methods: {
                executeLoader(selectID){
                    //console.log(selectID.value);
                    if(selectID.value==1){
                        this.form.importe='28.000.000';
                    }else{
                        this.form.importe='7.000.000';
                    }
                },
            },


  

});