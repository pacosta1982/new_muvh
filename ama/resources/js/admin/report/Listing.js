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
    props: ['dateto', 'datefrom'],
    data: function() {
        return {
            form: {
                date_from: '',
                date_to: '',
                errors:[]
                
            },
            datePickerConfig: {
                dateFormat: 'Y-m-d',
                altFormat: 'd/m/Y',
            },
        }
    },
    mounted: function () {
       // $('#btn-reportsocial').prop("disabled", true);
        if(!!this.form.date_from){
            if(this.form.date_from.length>0){
                var date = (this.form.date_from).split(' ');
                date = moment(date[0], "YYYY-MM-DD").format('YYYY-MM-DD')
                this.form.date_from = date;
            }
        }    
        
        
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
