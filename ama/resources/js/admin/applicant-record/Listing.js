import AppListing from '../app-components/Listing/AppListing';

Vue.component('applicant-record-listing', {
    mixins: [AppListing],
    props: ['confirmed'],
    data: function() {
        return {
            confirm : this.confirmed
        }
    },
    methods: {
        confirmItem: function (url) {
            var _this7 = this;

            this.$modal.show('dialog', {
                title: 'Atención!',
                text: 'Realmente quieres confirmar esta Reserva?',
                buttons: [{ title: 'No, cancelar.' }, {
                    title: '<span class="btn-dialog btn-success">Si, Confirmar.<span>',
                    handler: function handler() {
                        _this7.$modal.hide('dialog');
                        axios.post(url).then(function (response) {
                            console.log(response);
                            _this7.confirm = true
                            //_this7.loadData();
                            _this7.$notify({ type: 'success', title: 'Éxito!', text: response.data.message ? response.data.message : 'Elemento eliminado con éxito.' });
                        }, function (error) {
                            console.log(error);
                            //_this7.$notify({ type: 'error', title: 'Error!', text: error.response.data.message ? error.response.data.message : 'Un error ha ocurrido.' });
                        });
                    }
                }]
            });
        },
    },
});
