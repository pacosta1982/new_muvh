<div class="form-group row align-items-center" :class="{'has-danger': errors.has('type'), 'has-success': fields.type && fields.type.valid }">
    <label for="type" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.feedback.columns.type') }}</label>
        <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <input type="text" v-model="form.type" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('type'), 'form-control-success': fields.type && fields.type.valid}" id="type" name="type" placeholder="{{ trans('admin.feedback.columns.type') }}">
        <div v-if="errors.has('type')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('type') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('message'), 'has-success': fields.message && fields.message.valid }">
    <label for="message" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.feedback.columns.message') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.message" v-validate="'required'" id="message" name="message"></textarea>
        </div>
        <div v-if="errors.has('message')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('message') }}</div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('user_info'), 'has-success': fields.user_info && fields.user_info.valid }">
    <label for="user_info" class="col-form-label text-md-right" :class="isFormLocalized ? 'col-md-4' : 'col-md-2'">{{ trans('admin.feedback.columns.user_info') }}</label>
    <div :class="isFormLocalized ? 'col-md-4' : 'col-md-9 col-xl-8'">
        <div>
            <textarea class="form-control" v-model="form.user_info" v-validate="''" id="user_info" name="user_info"></textarea>
        </div>
        <div v-if="errors.has('user_info')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('user_info') }}</div>
    </div>
</div>

<div class="form-check row" :class="{'has-danger': errors.has('reviewed'), 'has-success': fields.reviewed && fields.reviewed.valid }">
    <div class="ml-md-auto" :class="isFormLocalized ? 'col-md-8' : 'col-md-10'">
        <input class="form-check-input" id="reviewed" type="checkbox" v-model="form.reviewed" v-validate="''" data-vv-name="reviewed"  name="reviewed_fake_element">
        <label class="form-check-label" for="reviewed">
            {{ trans('admin.feedback.columns.reviewed') }}
        </label>
        <input type="hidden" name="reviewed" :value="form.reviewed">
        <div v-if="errors.has('reviewed')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('reviewed') }}</div>
    </div>
</div>


