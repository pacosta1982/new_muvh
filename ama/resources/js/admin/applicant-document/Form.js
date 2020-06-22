import AppForm from '../app-components/Form/AppForm';

Vue.component('applicant-document-form', {
    mixins: [AppForm],
    props: ['documents', 'applicantid'],
    data: function() {
        return {
            form: {
                applicant_id:  '' ,
                document:  '' ,
                required: '',
            },
            datePickerConfig: {
                dateFormat: 'Y-m-d',
                altFormat: 'd-m-Y',
            },
            mediaCollections: ['supporting-documents']
        }
    },
    mounted: function () {
        this.form.applicant_id = this.applicantid;
    }
});
