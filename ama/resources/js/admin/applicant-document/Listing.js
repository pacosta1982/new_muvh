import AppListing from '../app-components/Listing/AppListing';

Vue.component('applicant-document-listing', {
    mixins: [AppListing],
    props: ['url'],
    methods: {
        deleteDocument: function deleteDocument(urldelete) {
            var _this10 = this;
            this.deleteItem(urldelete);
            console.log('borrar');
            /*const article = { title: "Vue POST Request Example" };
            axios.post(this.url, article)
                .then(response => this.articleId = response.data.id)
                .catch(error => {
                this.errorMessage = error.message;
                console.error("There was an error!", error);
                });*/
            //.then(response => this.articleId = response.data.id);
            //location.reload();
        }

    }
});
