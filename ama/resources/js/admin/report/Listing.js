import AppListing from '../app-components/Listing/AppListing';

Vue.component('reoprt-listing', {
    mixins: [AppListing]
});

Vue.component('export-button', {
    props: ['url','textButton','resolution'],
    template: '<a style="margin: 0px 20px 0px 20px" class="btn btn-primary btn-sm pull-right m-b-0" v-bind:href="url + resolution" role="button"><i class="fa fa-download"></i>&nbsp;{{ textButton }}</a>'
});
Vue.component('export-button-social', {
    props: ['url','textButton'],
    template: '<a style="margin: 0px 20px 0px 20px" class="btn btn-primary btn-sm pull-right m-b-0" v-bind:href="url" role="button"><i class="fa fa-download"></i>&nbsp;{{ textButton }}</a>'
});
Vue.component('applicant-listing', {
    mixins: [AppListing],
    props: ['dateto', 'datefrom', 'status'],
    data: function() {
        return {
            form: {
                date_from: new Date(),
                date_to: new Date(new Date().getFullYear(), new Date().getMonth(), 1),
                status:'-',
                txtci: '-',
                
            },
            datePickerConfig: {
                dateFormat: 'd-m-Y',
                altFormat: 'Y-m-d',
            },
        }
    },
    mounted: function () {       
    },
    methods:{
        onSubmit(data) {
            if(data.notify) {
                this.$notify({ type: data.notify.type, title: data.notify.title, text: data.notify.message});
                $('#btn-reportsocial').css({ 'pointer-events': 'all' });
                $('#btn-reportsocial').find('i').removeClass().addClass('fa fa-download');
                $('#btn-reportsocial').removeAttr("disabled");
            } else if (data.redirect) {
                window.location.replace(data.redirect);
            }
        }
    }
});
Vue.component('listing-search-ci', {
    mixins: [AppListing],
    props: ['finddataurl'],
    data: function() {
        return {
            form: {
                txtci: '',
                
                
            },
            datePickerConfig: {
                dateFormat: 'd-m-Y',
                altFormat: 'Y-m-d',
            },
            applicants:[],
            txtci1:'',
        }
    },
  
    mounted : function() {
       
        },
    methods:{
        onSubmit(data) {

            if(data.notify) {
                this.$notify({ type: data.notify.type, title: data.notify.title, text: data.notify.message});
                $('#btn-buscar').css({ 'pointer-events': 'all' });
                $('#btn-buscar').find('i').removeClass().addClass('fa fa-download');
                $('#btn-buscar').removeAttr("disabled");
            } else if (data.redirect) {
                window.location.replace(data.redirect);
            }
        }
    }
});
Vue.component('applicant-listing-coop', {
    mixins: [AppListing],
    props: ['date_to', 'date_from'],
    data: function() {
        return {
            form: {
                date_from: '',
                date_to: '',
                is_published:  false,
                type_report:  ''
            },
           
            datePickerConfig: {
                                dateFormat: 'd-m-Y',
                                altFormat: 'Y-m-d',
            }
            
        }
        
    },
    mounted: function () {
        console.log(this.date_from);
        //var dt=new Date(this.date_to).dateFormat('DD-MM-YYYY');
        this.form.date_to=this.date_to;
        this.form.date_from=this.date_from
       // $('#btn-reportsocial').prop("disabled", true);
            
        
    },
    methods:{
        onSuccess(data) {
            if(data.notify) {
                this.$notify({ type: data.notify.type, title: data.notify.title, text: data.notify.message});
               
                $('#btn-coop').css({ 'pointer-events': 'all' });
                $('#btn-coop').find('i').removeClass().addClass('fa fa-download');
                $('#btn-coop').removeAttr("disabled");


            } else if (data.redirect) {
                window.location.replace(data.redirect);
            }
        }


    }
});
Vue.component('applicant-by-coop', {
    mixins: [AppListing],
    props: ['date_to', 'date_from'],
    data: function() {
        return {
            form: {
                date_from: '',
                date_to: '',
                is_published:  false,
                type_report:  ''
            },
           
            datePickerConfig: {
                                dateFormat: 'd-m-Y',
                                altFormat: 'Y-m-d',
            }
            
        }
        
    },
    mounted: function () {
        console.log(this.date_from);
        //var dt=new Date(this.date_to).dateFormat('DD-MM-YYYY');
        this.form.date_to=this.date_to;
        this.form.date_from=this.date_from
       // $('#btn-reportsocial').prop("disabled", true);
            
        
    },
    methods:{
        onSuccess(data) {
            if(data.notify) {
                this.$notify({ type: data.notify.type, title: data.notify.title, text: data.notify.message});
               
                $('#btn-coop').css({ 'pointer-events': 'all' });
                $('#btn-coop').find('i').removeClass().addClass('fa fa-download');
                $('#btn-coop').removeAttr("disabled");


            } else if (data.redirect) {
                window.location.replace(data.redirect);
            }
        }


    }
});
import { Bar, Doughnut, Pie, mixins  } from 'vue-chartjs'

Vue.component('line-chart-summary', {
    props:[  'afpendingcount', 'labels'],
    extends: Pie ,
    options: {
    
        responsive: true,
        maintainAspectRatio: false
      },
    mounted () {
      // Overwriting base render method with actual data.
   //console.log(labels);
      this.renderChart({
          labels:this.labels,
          //labels: ['Postulantes', 'Romero'],
          datasets: [
              {
                  label:'Resumen',
                  backgroundColor: '#008FFB',    
           
            //data: [this.afpendingcount]
            data: [40, 20, 12, 39, 10, 40, 39, 80, 40, 20, 12, 11],
      
          }
        ] 
      }, this.options)
    }
  });


  import moment from 'moment';
  Vue.filter('formatDate', function(value) {
    if (value) {
        return moment(String(value)).format('DD-MM-YYYY hh:mm')
    }
});
 