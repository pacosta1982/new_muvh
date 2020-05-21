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

            <template v-if="question.comment === true">
                <div class="form-group col-sm-11">
                    <input type="text" v-model="question.comment_text" class="form-control" name="comment" :placeholder="[[question.comment_placeholder]]">
                </div>
            </template>

        </template>

        <template v-if="question.type === 'V'">

            <div class="form-group col-sm-5">
                <select class="form-control" name="question[][value]" v-model="question.value">
                    <option v-bind:value="item" v-for="item in question.values">
                        @{{ item }}
                    </option>
                </select>
            </div>

            <template v-if="question.comment === true">
                <div class="form-group col-sm-7">
                    <input type="text" v-model="question.comment_text" class="form-control" name="comment" :placeholder="[[question.comment_placeholder]]">
                </div>
            </template>

        </template>

        <template v-if="question.type === 'T'">

            <div v-bind:class="{'form-group col-sm-5': question.comment,  'form-group col-sm-12': !question.comment}">
                <input type="text" v-model="question.value" class="form-control" name="comment" :placeholder="[[question.extended_placeholder]]">
            </div>

            <template v-if="question.comment === true">
                <div class="form-group col-sm-7">
                    <input type="text" v-model="question.comment_text" class="form-control" name="comment" :placeholder="[[question.comment_placeholder]]">
                </div>
            </template>

        </template>

    </div>
    <hr>
</template>












