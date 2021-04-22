@extends('brackets/admin-ui::admin.layout.usersys')

@section('title', trans('admin.applicant.actions.edit', ['name' => $applicant->id]))

@section('body')

<div class="container-xl">

    <div class="card">

<applicantuser-form
:action="'{{ url($applicant->id.'/update') }}'"
:data="{{ $applicant->toJson() }}"
:finddataurl = "'{{ url('admin/applicants') }}'"
:cities="{{$cities->toJson()}}"
:educationlevels="{{$educationlevels->toJson()}}"
:contactmethods="{{$contactmethods->toJson()}}"
:savedcontactmethods="{{ $savedcontactmethods }}"
v-cloak
inline-template>

<form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>

    <div class="card-header">
        <i class="fa fa-plus"></i> {{ trans('admin.applicantuser.actions.edit') }}
    </div>

    <div class="card-body">
        @include('form-elements')
        @include('form-elements-contact-methods')
    </div>

    <div class="card-footer">
        <button type="submit" class="btn btn-primary" :disabled="submiting">
            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
            {{ trans('brackets/admin-ui::admin.btn.save') }}
        </button>
    </div>

</form>

</applicantuser-form>

</div>

</div>

@endsection
