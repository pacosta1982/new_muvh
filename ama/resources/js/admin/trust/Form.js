import AppForm from '../app-components/Form/AppForm';

Vue.component('trust-form', {
    mixins: [AppForm],
    props: ['trust'],
    data: function() {
        return {
            form: {
                nro_tr:  '' ,
                fecha_tr:  '' ,
                construction_entity_id:  '' ,
                construction_entity:  '' ,
                btnboton:false,
                name:'',
                date:'',
            },
            datePickerConfig: {
            dateFormat: 'Y-m-d',    
            //altInput: false, 
            //noCalendar: true,
            altFormat: 'd-m-Y'
        },
       
        }
    },
     created () {
        console.log(moment(String(this.trust.fecha_tr)).format('DD-MM-YYYY'));
        //new Date(item.admission_data) | dateFormat('DD-MM-YYYY')
        var dt=moment(String(this.trust.fecha_tr)).format('DD-MM-YYYY');
     this.form.name=this.trust.construction.name;
     this.form.date=dt;
            //var dt=new Date(this.date_to).dateFormat('DD-MM-YYYY');
    },
    methods:{
        
    }
    
});

import moment from 'moment'

Vue.filter('formatDate', function(value) {
  if (value) {
    return moment(String(value)).format('MM/DD/YYYY hh:mm')
  }
});



Vue.component('trust-form-modal', {
    mixins: [AppForm],
    props: ['trust'],
    data: function() {
        return {
            form: {
  
                government_id:'',
                applicant_id:'',
                trust_id:'',
                
            },
            datePickerConfig: {
            dateFormat: 'Y-m-d',    
            //altInput: false, 
            //noCalendar: true,
            altFormat: 'd-m-Y'
            },
                listApplicant:[]
        }

        
    },
methods:{
    findApplicant(){
        if(this.form.government_id==''){
            //console.log('findApplicant ok'+this.form.government_id)
              this.$notify({ group: 'auth', 
              type:'error',
              text: 'Debe agregar un numero de Cedula que ya se encuentre en la base de datos de AMA' })
              
        }else{

            axios.get('/admin/transfer-orders/'+this.form.government_id+'/findApplicant').then(
                (response) => {
                    if(response.data.cod==0){
                        this.$notify({ group: 'auth', 
                        type:'warn',
                        text: 'El numero de cedula ingresado no se ha podido encontrar!!' })
                    }else{
                        //console.log('findApplicant '+this.form.government_id)
                        var lastname;
                        if(response.data.data.last_names===null){
                            lastname='';
                        }else{
                            lastname=response.data.data.last_names;
                        }
                        //this.listApplicant=response.data.data.names+" "+lastname
                        console.log(this.trust)
                        this.listApplicant=response.data.data
                        this.applicant_id=response.data.data.id
                        this.trust_id=this.trust.id
                        //this.form.last_names=response.data.data.last_names
              
                    }
                });
    }
    },
    onSuccess(data) {
        if(data.notify) {
            this.$notify({ type: data.notify.type, title: data.notify.title, text: data.notify.message});
           
            $('#btn-guardar').css({ 'pointer-events': 'all' });
            $('#btn-guardar').find('i').removeClass().addClass('fa fa-download');
            $('#btn-guardar').removeAttr("disabled");


        } else if (data.redirect) {
            window.location.replace(data.redirect);
        }
    },
}
});