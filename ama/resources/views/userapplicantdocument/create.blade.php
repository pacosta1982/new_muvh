@extends('brackets/admin-ui::admin.layout.usersys')

@section('title', trans('admin.applicant-document.actions.create'))

@section('body')

    <div class="container-xl">

        <div class="card">

        <applicant-document-form
            :action="'{{ url('documents/create/'.$applicantID.'/'.$type) }}'"
            :documents="{{$documents->toJson()}}"
            :applicantid = "{{ $applicantID }}"
            v-cloak
            inline-template>

            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>

                <div class="card-header">
                    <i class="fa fa-plus"></i> {{ trans('admin.applicant-document.actions.create') }}
                </div>

                <div class="card-body">
                    @include('userapplicantdocument.components.form-elements')
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary" :disabled="submiting">
                        <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                        {{ trans('brackets/admin-ui::admin.btn.save') }}
                    </button>
                </div>

            </form>

        </applicant-document-form>

        </div>

        </div>


@endsection
