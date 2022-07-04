import AppListing from '../app-components/Listing/AppListing';

Vue.component('insurance-policy-listing', {
    mixins: [AppListing],
    data: function() {
       return{
           diferencia:'5555'

       }
    },
    mounted() {
        //this.form.insuranceentity=this.insuranceentity
  //      var fecha1 = moment('2016-07-12');
//var fecha2 = moment('2016-08-01');

//console.log(fecha2.diff(fecha1, 'days'), ' dias de diferencia');
        
        
      //  this.diferencia=fecha1
        
        console.log(this.data.data)
    },
    methods: {
        diferenciasReal(fecha1, fecha2){
            console.log(fecha2.diff(fecha1, 'days'), ' dias de diferencia');
        }
    },
});