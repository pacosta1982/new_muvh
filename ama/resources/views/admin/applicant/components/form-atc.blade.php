<div class="row">
    <div class="form-group col-sm-2">
        <label for="government_id" >Nro. Expediente</label>
        <input @change="findData" type="text" v-model="form.government_id" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('government_id'), 'form-control-success': fields.government_id && fields.government_id.valid}" id="government_id" name="government_id" placeholder="Nro. Expendiente">
        <div v-if="errors.has('government_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('government_id') }}</div>
    </div>
</div>

<div class="row">
    <div class="form-group col-sm-4">
        <label for="education_level">ATC</label>

        <multiselect
            v-model="form.education_level"
            :options="educationlevels"
            :multiple="false"
            track-by="id"
            label="name"
            :taggable="true"
            tag-placeholder=""
            placeholder="{{ trans('admin.applicant.actions.search')  }}">
        </multiselect>

        <div v-if="errors.has('education_level')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('education_level') }}</div>
    </div>
</div>

