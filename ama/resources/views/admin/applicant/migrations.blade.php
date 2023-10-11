@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.applicant.actions.index'))

@section('body')

    @php($roles = Auth::user()->getRoleNames())

    <applicant-listing
        :data="{{ $data->toJson() }}"
        :url="'{{ url('admin/applicants/migrated') }}'"
        inline-template>

        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <i class="fa fa-align-justify"></i> {{ trans('admin.applicant.actions.index') }}
                        @php($roles = Auth::user()->getRoleNames())
                        @if($roles->contains('coop') || $roles->contains('ama'))
                          {{--   <a class="btn btn-primary btn-spinner btn-sm pull-right m-b-0" href="{{ url('admin/applicants/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.applicant.actions.create') }}</a> --}}
                            <a style="margin: 0px 20px 0px 20px" class="btn btn-primary btn-sm pull-right m-b-0" href="{{ url('admin/applicants/export') }}" role="button"><i class="fa fa-download"></i>&nbsp; {{ trans('admin.applicant.actions.export') }}</a>
                        @endif
                    </div>

                    <div class="card-body" v-cloak>
                        <div class="card-block">
                            

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </applicant-listing>

@endsection
