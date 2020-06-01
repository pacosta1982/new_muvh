import AppListing from '../app-components/Listing/AppListing';

Vue.component('reoprt-listing', {
    mixins: [AppListing]
});

Vue.component('export-button', {
    props: ['url','textButton','resolution'],
    template: '<a style="margin: 0px 20px 0px 20px" class="btn btn-primary btn-sm pull-right m-b-0" v-bind:href="url + resolution" role="button"><i class="fa fa-download"></i>&nbsp;{{ textButton }}</a>'
});
