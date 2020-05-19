<template v-for="question in form.questions">
    <div class="row">
        <div class="form-group col-sm-12">
            <div>@{{ question.text  }}</div>
            <div v-if="errors.has('government_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('government_id') }}</div>
        </div>
    </div>
    <div class="row">

        <template v-if="question.type === 'B'">
            <div class="form-group col-sm-1">
                <select class="form-control" name="question[][value]" v-model="question.value">
                    <option v-bind:value="boolean.value" v-for="boolean in form.booleans">@{{ boolean.text }}</option>
                </select>
            </div>
        </template>

        <template v-if="question.type === 'V'">
            <div class="form-group col-sm-5">
                <select class="form-control" name="question[][value]" v-model="question.value">
                    <option v-bind:value="item.value" v-for="item in question.values">@{{ item.value }}</option>
                </select>
            </div>
        </template>

        <template v-if="question.type === 'T'">
            <div class="form-group col-sm-5">
                <input type="text" v-model="question.comment_value" class="form-control" name="comment" placeholder="{{ trans('admin.applicant.columns.comment') }}">
            </div>
        </template>

        <template v-if="question.comment === true">
            <div class="form-group col-sm-7" v-if="question.type === 'V'">
                <input type="text" v-model="question.comment_value" class="form-control" name="comment" placeholder="{{ trans('admin.applicant.columns.comment') }}">
            </div>

            <div class="form-group col-sm-11" v-else>
                <input type="text" v-model="question.comment_value" class="form-control" name="comment" placeholder="{{ trans('admin.applicant.columns.comment') }}">
            </div>
        </template>

    </div>
    <hr>
</template>












