import AppListing from '../app-components/Listing/AppListing';

Vue.component('resource-transfer-listing', {
    mixins: [AppListing],

methods:{
    getWidth(index){
        //console.log(index.applicant_relationship)
        if(index === null) {
            return "";
          }else{
            return "background-color:red;color:white "
          }
    },
}
}


);