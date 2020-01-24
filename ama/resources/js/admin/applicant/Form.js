import AppForm from '../app-components/Form/AppForm';

Vue.component('applicant-form', {
    mixins: [AppForm],
    props: ['diseaselist', 'disabilitylist', 'contactlist'],
    data: function() {
        return {
            form: {
                names:  '' ,
                last_names:  '' ,
                birthdate:  '' ,
                gender:  '' ,
                state_id:  '' ,
                city_id:  '' ,
                education_level:  '' ,
                government_id:  '' ,
                marital_status:  '' ,
                pregnant:  false ,
                pregnancy_due_date:  '' ,
                parent_applicant:  '' ,
                applicant_relationship:  '' ,
                cadaster:  '' ,
                property_id:  '' ,
                occupation:  '' ,
                monthly_income:  '' ,
                disease: {
                    id: '',
                },
                disability: {
                    id: '',
                },
                contact: {
                    id: '',
                }
            },
            diseases: [],
            disabilities: [],
            contacts: [],
        }
    },
    mounted: function () {

        console.log('dsad');

        this.diseases = this.diseaselist;
        this.disabilities = this.disabilitylist;
        this.contacts = this.contactlist;

        //alert(this.diseaselist.length);

        /*if( this.diseases.length == 0 ){
            this.diseases = [{ id:''}];
        }
        if( this.disabilities.length == 0 ){
            this.disabilities = [{ id:''}];
        }
        if( this.contacts.length == 0 ){
            this.contacts = [{ id:''}];
        }*/

    }





    ,
    methods: {
        addNewDisease: function () {
            this.diseases.push(Vue.util.extend({}, this.form.disease))
        },
        deleteDisease: function (index) {
            Vue.delete(this.diseases, index);
        },
        addNewDisability: function () {
            this.disabilities.push(Vue.util.extend({}, this.form.disability))
        },
        deleteDisability: function (index) {
            Vue.delete(this.disabilities, index);
        },
        addNewContact: function () {
            this.contacts.push(Vue.util.extend({}, this.form.contact))
        },
        deleteContact: function (index) {
            Vue.delete(this.contacts, index);
        }
    }
});
