@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.applicant.actions.edit', ['name' => $applicant->id]))

@section('body')

    @php
        $roles = Auth::user()->getRoleNames();
    @endphp


<div class="container-fluid">
    <tabs>
        <div class="alert alert-primary" role="alert">
            @if($applicant->financial->name)
            <h3>IF/CAC: {{$applicant->financial->name}}</h3>
            @else
            <a class="btn btn-primary btn-sm" href="#" data-toggle="modal" data-target="#exampleModal" role="button"><i class="fa fa-arrow-right"></i>&nbsp; Agregar Cooperativa</a>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                Launch demo modal
              </button>
            @endif
       
            <h3>Solicitante: {{ $applicant->names }} {{ $applicant->last_names }}</h3>
        </div>
            <tab name="Postulante">
                <applicant-form

                    :action="'{{ $applicant->resource_url }}'"
                    :data = "{{ $applicant->toJson() }}"

                    :cities="{{$cities->toJson()}}"
                    :educationlevels="{{$educationlevels->toJson()}}"

                    :diseases="{{$diseases->toJson()}}"
                    :disabilities="{{$disabilities->toJson()}}"
                    :contactmethods="{{$contactmethods->toJson()}}"

                    :saveddiseases="{{ $saveddiseases }}"
                    :saveddisabilities="{{ $saveddisabilities }}"
                    :savedcontactmethods="{{ $savedcontactmethods }}"

                    :showrelationships = false
                    :finddataurl = "'{{ url('admin/applicants') }}'"

                    v-cloak
                    inline-template>

                    <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>

                        <div class="row">
                            <div class="col">
                                <div class="card">
                                    <div class="card-header">
                                        <i class="fa fa-plus"></i> {{ trans('admin.applicant.actions.edit') }}
                                    </div>
                                    <div class="card-body">
                                        @include('admin.applicant.components.form-elements')
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-6">
                                @include('admin.applicant.components.form-elements-diseases')
                            </div>
                            <div class="col-sm-6">
                                @include('admin.applicant.components.form-elements-disabilities')
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                @include('admin.applicant.components.form-elements-contact-methods')
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary" :disabled="submiting">
                                    <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                    {{ trans('brackets/admin-ui::admin.btn.save') }}
                                </button>
                            </div>
                            @if($applicant->id)
                            <div class="card-footer">
                                
                                <a class="btn btn-primary btn-sm pull-right m-b-0" href="#grupo-familiar" role="button"><i class="fa fa-arrow-right"></i>&nbsp; Siguiente</a>
                            </div>
                            @endif
                        </div>
                        <br>
                    </form>
                 
                    
                </applicant-form>
            </tab>
            @if($roles->contains('coop') || $roles->contains('ama'))
            <tab name="Grupo Familiar">
                <applicant-listing
                    :data="{{ $beneficiaries->toJson() }}"
                    :url="'{{ url('admin/applicants/beneficiary/'.$applicant->id ) }}'"
                    inline-template>

                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-header">
                                    <i class="fa fa-align-justify"></i> {{ trans('admin.beneficiary.actions.index') }} 
                                    @if($roles->contains('coop') || $roles->contains('ama'))
                                        <a class="btn btn-primary btn-spinner btn-sm pull-right m-b-0" href="{{ url('admin/applicants/'.$applicant->id.'/create-beneficiary/' ) }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.beneficiary.actions.create') }}</a>
                                    @endif
                                </div>
                                <div class="card-body" v-cloak>
                                    <div class="card-block">
                                        <form @submit.prevent="">
                                            <div class="row justify-content-md-between">
                                                <div class="col col-lg-7 col-xl-5 form-group">
                                                    <div class="input-group">
                                                        <input class="form-control" placeholder="{{ trans('brackets/admin-ui::admin.placeholder.search') }}" v-model="search" @keyup.enter="filter('search', $event.target.value)" />
                                                        <span class="input-group-append">
                                                <button type="button" class="btn btn-primary" @click="filter('search', search)"><i class="fa fa-search"></i>&nbsp; {{ trans('brackets/admin-ui::admin.btn.search') }}</button>
                                            </span>
                                                    </div>
                                                </div>
                                                <div class="col-sm-auto form-group ">
                                                    <select class="form-control" v-model="pagination.state.per_page">

                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="100">100</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </form>

                                        <table class="table table-hover table-listing">
                                            <thead>
                                            <tr>
                                                <th is='sortable' :column="'id'">{{ trans('admin.applicant.columns.id') }}</th>
                                                <th is='sortable' :column="'names'">{{ trans('admin.applicant.columns.names') }}</th>
                                                <th is='sortable' :column="'last_names'">{{ trans('admin.applicant.columns.last_names') }}</th>
                                                <th is='sortable' :column="'government_id'">{{ trans('admin.applicant.columns.government_id') }}</th>
                                                <th style="text-align: left" is='sortable' :column="'applicant_relationships.name'">{{ trans('admin.applicant.columns.applicant_relationship') }}</th>
                                                <th style="text-align: right" is='sortable' :column="'monthly_income'">{{ trans('admin.applicant.columns.monthly_income') }}</th>
                                                <th></th>
                                            </tr>
                                            <tr v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                                <td class="bg-bulk-info d-table-cell text-center" colspan="20">
                                            <span class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }} @{{ clickedBulkItemsCount }}.  <a href="#" class="text-primary" @click="onBulkItemsClickedAll('/admin/applicants')" v-if="(clickedBulkItemsCount < pagination.state.total)"> <i class="fa" :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i> {{ trans('brackets/admin-ui::admin.listing.check_all_items') }} @{{ pagination.state.total }}</a> <span class="text-primary">|</span> <a
                                                    href="#" class="text-primary" @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>  </span>

                                                    <span class="pull-right pr-2">
                                                <button class="btn btn-sm btn-danger pr-3 pl-3" @click="bulkDelete('/admin/applicants/bulk-destroy')">{{ trans('brackets/admin-ui::admin.btn.delete') }}</button>
                                            </span>

                                                </td>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr v-for="(item, index) in collection" :key="item.id" :class="bulkItems[item.id] ? 'bg-bulk' : ''">
                                                <td>@{{ item.id }}</td>
                                                <td>@{{ item.names }}</td>
                                                <td>@{{ item.last_names }}</td>
                                                <td>@{{ item.government_id }}</td>
                                                <td style="text-align: left">@{{ item.relationship ? item.relationship.name : '' }}</td>
                                                <td style="text-align: right">@{{ item.monthly_income | numberFormat }}</td>
                                                <td>
                                                    <div class="row no-gutters">
                                                        <div class="col-auto">
                                                            <a class="btn btn-sm btn-spinner btn-info" :href="'{{ url('admin/applicants') }}/{{$applicant->id}}/edit-beneficiary/'+item.id" title="{{ trans('brackets/admin-ui::admin.btn.edit') }}" role="button"><i class="fa fa-edit"></i></a>
                                                        </div>
                                                        <form class="col" @submit.prevent="deleteItem(item.resource_url)">
                                                            <button type="submit" class="btn btn-sm btn-danger" title="{{ trans('brackets/admin-ui::admin.btn.delete') }}"><i class="fa fa-trash-o"></i></button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>

                                        <div class="row" v-if="pagination.state.total > 0">
                                            <div class="col-sm">
                                                <span class="pagination-caption">{{ trans('brackets/admin-ui::admin.pagination.overview') }}</span>
                                            </div>
                                            <div class="col-sm-auto">
                                                <pagination></pagination>
                                            </div>
                                        </div>

                                        <div class="no-items-found" v-if="!collection.length > 0">
                                            <i class="icon-magnifier"></i>
                                            <h3>{{ trans('brackets/admin-ui::admin.index.no_items') }}</h3>
                                            <p>{{ trans('brackets/admin-ui::admin.index.try_changing_items') }}</p>
                                            <a class="btn btn-primary btn-spinner" href="{{ url('admin/applicants/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.beneficiary.actions.create') }}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="row" v-if="pagination.state.total > 0">
                                        
                                            <div class="form-group col-sm-6">
                                                <a class="btn btn-primary btn-sm pull-left m-b-0" href="#postulante" role="button"><i class="fa fa-arrow-left"></i>&nbsp; Anterior</a>
                                            </div>
                                            <div class="form-group col-sm-6">
                                                <a class="btn btn-primary btn-sm pull-right m-b-0" href="#cuestionario" role="button"><i class="fa fa-arrow-right"></i>&nbsp; Siguiente</a>
                                            </div>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </applicant-listing>
            </tab>
            @endif
            @if($roles->contains('coop') || $roles->contains('ama'))
            <tab name="Cuestionario">
                <applicant-question-form
                    :action="'{{ url('admin/applicants/'.$applicant->id.'/applicants-questionnaire/1') }}'"
                    :questions="{{$questions->toJson()}}"
                    :answers="{{ $answers }}"
                    v-cloak
                    inline-template>

                    <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>

                        <div class="row">
                            <div class="col">
                                <div class="card">
                                    <div class="card-header">
                                        <i class="fa fa-plus"></i> {{ trans('admin.applicant.actions.questions') }}
                                    </div>
                                    <div class="card-body">
                                        @include('admin.applicant.components.form-questions')
                                    </div>
                                    <div class="card-footer">
                                        <button id="questionButton" type="submit" class="btn btn-primary" :disabled="submiting">
                                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                                        </button>
                                    </div>
                                    <div class="card-footer">
                                        <a class="btn btn-primary btn-sm pull-left m-b-0" href="#grupo-familiar" role="button"><i class="fa fa-arrow-left"></i>&nbsp; Anterior</a>
                                        <a class="btn btn-primary btn-sm pull-right m-b-0" href="#doc-sociales" role="button"><i class="fa fa-arrow-right"></i>&nbsp; Siguiente</a>
                                    </div>
                                </div>
                            </div>
                        </div

                        <br>

                    </form>

                </applicant-question-form>
            </tab>
            @endif
            @if($roles->contains('coop') || $roles->contains('ama'))
            <tab name="Doc Sociales">
                <applicant-document-listing
                    :data="{{ $socialDocuments->toJson() }}"
                    :url="'{{ url('admin/applicants/documents/'.$applicant->id.'/'.'S') }}'"
                    inline-template>
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-header">
                                    <i class="fa fa-align-justify"></i> {{ trans('admin.applicant-document.actions.index.social') }}
                                    <a class="btn btn-primary btn-spinner btn-sm pull-right m-b-0" href="{{ url('admin/applicants/documents/create/'.$applicant->id.'/'.'S') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.applicant-document.actions.create') }}</a>
                                </div>
                                <div class="card-body" v-cloak>
                                    <div class="card-block">
                                        <form @submit.prevent="">
                                            <div class="row justify-content-md-between">
                                                <div class="col col-lg-7 col-xl-5 form-group">
                                                    <div class="input-group">
                                                        <input class="form-control" placeholder="{{ trans('brackets/admin-ui::admin.placeholder.search') }}" v-model="search" @keyup.enter="filter('search', $event.target.value)" />
                                                        <span class="input-group-append">
                                                <button type="button" class="btn btn-primary" @click="filter('search', search)"><i class="fa fa-search"></i>&nbsp; {{ trans('brackets/admin-ui::admin.btn.search') }}</button>
                                            </span>
                                                    </div>
                                                </div>
                                                <div class="col-sm-auto form-group ">
                                                    <select class="form-control" v-model="pagination.state.per_page">

                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="100">100</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </form>
                                        <table class="table table-hover table-listing">
                                            <thead>
                                            <tr>
                                                <th is='sortable' :column="'applicant_documents.id'">{{ trans('admin.applicant-document.columns.id') }}</th>
                                                <th is='sortable' :column="'document_types.name'">{{ trans('admin.document-type.columns.name') }}</th>
                                                <th is='sortable' :column="'received_at'">{{ trans('admin.applicant-document.columns.received_at') }}</th>
                                                <th></th>
                                            </tr>
                                            <tr v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                                <td class="bg-bulk-info d-table-cell text-center" colspan="5">
                                            <span class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }} @{{ clickedBulkItemsCount }}.  <a href="#" class="text-primary" @click="onBulkItemsClickedAll('/admin/applicant-documents')" v-if="(clickedBulkItemsCount < pagination.state.total)"> <i class="fa" :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i> {{ trans('brackets/admin-ui::admin.listing.check_all_items') }} @{{ pagination.state.total }}</a> <span class="text-primary">|</span> <a
                                                    href="#" class="text-primary" @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>  </span>
                                                    <span class="pull-right pr-2">
                                                <button class="btn btn-sm btn-danger pr-3 pl-3" @click="bulkDelete('/admin/applicant-documents/bulk-destroy')">{{ trans('brackets/admin-ui::admin.btn.delete') }}</button>
                                            </span>

                                                </td>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr v-for="(item, index) in collection" :key="item.id" :class="bulkItems[item.id] ? 'bg-bulk' : ''">

                                                <td>@{{ item.id }}</td>
                                                <td>@{{ item.name }}</td>
                                                <td>@{{ new Date(item.received_at) | dateFormat('DD-MM-YYYY')  }}</td>

                                                <td>
                                                    <div class="row no-gutters">
                                                        <template v-if="item.document_url.length>0">
                                                        <div class="col-auto">
                                                            <a class="btn btn-sm btn-info" target="_blank" :href="item.document_url" title="{{ trans('brackets/admin-ui::admin.btn.document-view') }}" role="button"><i class="fa fa-eye"></i></a>
                                                        </div>
                                                        </template>
                                                        <div class="col-auto">
                                                            <a class="btn btn-sm btn-spinner btn-info" :href="item.resource_url + '/edit'" title="{{ trans('brackets/admin-ui::admin.btn.edit') }}" role="button"><i class="fa fa-edit"></i></a>
                                                        </div>
                                                        <form class="col" @submit.prevent="deleteItem(item.resource_url)">
                                                            <button type="submit" class="btn btn-sm btn-danger" title="{{ trans('brackets/admin-ui::admin.btn.delete') }}"><i class="fa fa-trash-o"></i></button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>

                                        <div class="row" v-if="pagination.state.total > 0">
                                            <div class="col-sm">
                                                <span class="pagination-caption">{{ trans('brackets/admin-ui::admin.pagination.overview') }}</span>
                                            </div>
                                            <div class="col-sm-auto">
                                                <pagination></pagination>
                                            </div>
                                        </div>

                                        <div class="no-items-found" v-if="!collection.length > 0">
                                            <i class="icon-magnifier"></i>
                                            <h3>{{ trans('brackets/admin-ui::admin.index.no_items') }}</h3>
                                            <p>{{ trans('brackets/admin-ui::admin.index.try_changing_items') }}</p>
                                            <a class="btn btn-primary btn-spinner" href="{{ url('admin/applicant-documents/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.applicant-document.actions.create') }}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <a class="btn btn-primary btn-sm pull-left m-b-0" href="#cuestionario" role="button"><i class="fa fa-arrow-left"></i>&nbsp; Anterior</a>
                                    <a class="btn btn-primary btn-sm pull-right m-b-0" href="#doc-financieros" role="button"><i class="fa fa-arrow-right"></i>&nbsp; Siguiente</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </applicant-document-listing>
            </tab>
            @endif
            @if($roles->contains('coop') || $roles->contains('ama'))
            <tab name="Doc Financieros">
                <applicant-document-listing
                    :data="{{ $finDocuments->toJson() }}"
                    :url="'{{ url('admin/applicants/documents/'.$applicant->id.'/'.'F') }}'"
                    inline-template>

                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-header">
                                    <i class="fa fa-align-justify"></i> {{ trans('admin.applicant-document.actions.index.financial') }}
                                    <a class="btn btn-primary btn-spinner btn-sm pull-right m-b-0" href="{{ url('admin/applicants/documents/create/'.$applicant->id.'/'.'F') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.applicant-document.actions.create') }}</a>
                                </div>
                                <div class="card-body" v-cloak>
                                    <div class="card-block">
                                        <form @submit.prevent="">
                                            <div class="row justify-content-md-between">
                                                <div class="col col-lg-7 col-xl-5 form-group">
                                                    <div class="input-group">
                                                        <input class="form-control" placeholder="{{ trans('brackets/admin-ui::admin.placeholder.search') }}" v-model="search" @keyup.enter="filter('search', $event.target.value)" />
                                                        <span class="input-group-append">
                                                <button type="button" class="btn btn-primary" @click="filter('search', search)"><i class="fa fa-search"></i>&nbsp; {{ trans('brackets/admin-ui::admin.btn.search') }}</button>
                                            </span>
                                                    </div>
                                                </div>
                                                <div class="col-sm-auto form-group ">
                                                    <select class="form-control" v-model="pagination.state.per_page">

                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="100">100</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </form>

                                        <table class="table table-hover table-listing">
                                            <thead>
                                            <tr>

                                                <th is='sortable' :column="'applicant_documents.id'">{{ trans('admin.applicant-document.columns.id') }}</th>
                                                <th is='sortable' :column="'document_types.name'">{{ trans('admin.document-type.columns.name') }}</th>
                                                <th is='sortable' :column="'received_at'">{{ trans('admin.applicant-document.columns.received_at') }}</th>

                                                <th></th>
                                            </tr>
                                            <tr v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                                <td class="bg-bulk-info d-table-cell text-center" colspan="5">
                                            <span class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }} @{{ clickedBulkItemsCount }}.  <a href="#" class="text-primary" @click="onBulkItemsClickedAll('/admin/applicant-documents')" v-if="(clickedBulkItemsCount < pagination.state.total)"> <i class="fa" :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i> {{ trans('brackets/admin-ui::admin.listing.check_all_items') }} @{{ pagination.state.total }}</a> <span class="text-primary">|</span> <a
                                                    href="#" class="text-primary" @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>  </span>

                                                    <span class="pull-right pr-2">
                                                <button class="btn btn-sm btn-danger pr-3 pl-3" @click="bulkDelete('/admin/applicant-documents/bulk-destroy')">{{ trans('brackets/admin-ui::admin.btn.delete') }}</button>
                                            </span>

                                                </td>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr v-for="(item, index) in collection" :key="item.id" :class="bulkItems[item.id] ? 'bg-bulk' : ''">

                                                <td>@{{ item.id }}</td>
                                                <td>@{{ item.name }}</td>
                                                <td>@{{ new Date(item.received_at) | dateFormat('DD-MM-YYYY')  }}</td>

                                                <td>
                                                    <div class="row no-gutters">
                                                        <template v-if="item.document_url.length>0">
                                                            <div class="col-auto">
                                                                <a class="btn btn-sm btn-info" target="_blank" :href="item.document_url" title="{{ trans('brackets/admin-ui::admin.btn.document-view') }}" role="button"><i class="fa fa-eye"></i></a>
                                                            </div>
                                                        </template>
                                                        <div class="col-auto">
                                                            <a class="btn btn-sm btn-spinner btn-info" :href="item.resource_url + '/edit'" title="{{ trans('brackets/admin-ui::admin.btn.edit') }}" role="button"><i class="fa fa-edit"></i></a>
                                                        </div>
                                                        <form class="col" @submit.prevent="deleteItem(item.resource_url)">
                                                            <button type="submit" class="btn btn-sm btn-danger" title="{{ trans('brackets/admin-ui::admin.btn.delete') }}"><i class="fa fa-trash-o"></i></button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>

                                        <div class="row" v-if="pagination.state.total > 0">
                                            <div class="col-sm">
                                                <span class="pagination-caption">{{ trans('brackets/admin-ui::admin.pagination.overview') }}</span>
                                            </div>
                                            <div class="col-sm-auto">
                                                <pagination></pagination>
                                            </div>
                                        </div>

                                        <div class="no-items-found" v-if="!collection.length > 0">
                                            <i class="icon-magnifier"></i>
                                            <h3>{{ trans('brackets/admin-ui::admin.index.no_items') }}</h3>
                                            <p>{{ trans('brackets/admin-ui::admin.index.try_changing_items') }}</p>
                                            <a class="btn btn-primary btn-spinner" href="{{ url('admin/applicant-documents/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.applicant-document.actions.create') }}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <a class="btn btn-primary btn-sm pull-left m-b-0" href="#doc-sociales" role="button"><i class="fa fa-arrow-left"></i>&nbsp; Anterior</a>
                                    <a class="btn btn-primary btn-sm pull-right m-b-0" href="#doc-tecnicos" role="button"><i class="fa fa-arrow-right"></i>&nbsp; Siguiente</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </applicant-document-listing>
            </tab>
            @endif
            @if($roles->contains('atc') || $roles->contains('ama'))
            <tab name="Doc Tecnicos">
                <applicant-document-listing
                    :data="{{ $techDocuments->toJson() }}"
                    :url="'{{ url('admin/applicants/documents/'.$applicant->id.'/'.'T') }}'"
                    inline-template>

                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-header">
                                    <i class="fa fa-align-justify"></i> {{ trans('admin.applicant-document.actions.index') }}
                                    <a class="btn btn-primary btn-spinner btn-sm pull-right m-b-0" href="{{ url('admin/applicants/documents/create/'.$applicant->id.'/'.'T') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.applicant-document.actions.create') }}</a>
                                </div>
                                <div class="card-body" v-cloak>
                                    <div class="card-block">
                                        <form @submit.prevent="">
                                            <div class="row justify-content-md-between">
                                                <div class="col col-lg-7 col-xl-5 form-group">
                                                    <div class="input-group">
                                                        <input class="form-control" placeholder="{{ trans('brackets/admin-ui::admin.placeholder.search') }}" v-model="search" @keyup.enter="filter('search', $event.target.value)" />
                                                        <span class="input-group-append">
                                                <button type="button" class="btn btn-primary" @click="filter('search', search)"><i class="fa fa-search"></i>&nbsp; {{ trans('brackets/admin-ui::admin.btn.search') }}</button>
                                            </span>
                                                    </div>
                                                </div>
                                                <div class="col-sm-auto form-group ">
                                                    <select class="form-control" v-model="pagination.state.per_page">

                                                        <option value="10">10</option>
                                                        <option value="25">25</option>
                                                        <option value="100">100</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </form>

                                        <table class="table table-hover table-listing">
                                            <thead>
                                            <tr>

                                                <th is='sortable' :column="'applicant_documents.id'">{{ trans('admin.applicant-document.columns.id') }}</th>
                                                <th is='sortable' :column="'document_types.name'">{{ trans('admin.document-type.columns.name') }}</th>
                                                <th is='sortable' :column="'received_at'">{{ trans('admin.applicant-document.columns.received_at') }}</th>

                                                <th></th>
                                            </tr>
                                            <tr v-show="(clickedBulkItemsCount > 0) || isClickedAll">
                                                <td class="bg-bulk-info d-table-cell text-center" colspan="5">
                                            <span class="align-middle font-weight-light text-dark">{{ trans('brackets/admin-ui::admin.listing.selected_items') }} @{{ clickedBulkItemsCount }}.  <a href="#" class="text-primary" @click="onBulkItemsClickedAll('/admin/applicant-documents')" v-if="(clickedBulkItemsCount < pagination.state.total)"> <i class="fa" :class="bulkCheckingAllLoader ? 'fa-spinner' : ''"></i> {{ trans('brackets/admin-ui::admin.listing.check_all_items') }} @{{ pagination.state.total }}</a> <span class="text-primary">|</span> <a
                                                    href="#" class="text-primary" @click="onBulkItemsClickedAllUncheck()">{{ trans('brackets/admin-ui::admin.listing.uncheck_all_items') }}</a>  </span>

                                                    <span class="pull-right pr-2">
                                                <button class="btn btn-sm btn-danger pr-3 pl-3" @click="bulkDelete('/admin/applicant-documents/bulk-destroy')">{{ trans('brackets/admin-ui::admin.btn.delete') }}</button>
                                            </span>

                                                </td>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr v-for="(item, index) in collection" :key="item.id" :class="bulkItems[item.id] ? 'bg-bulk' : ''">

                                                <td>@{{ item.id }}</td>
                                                <td>@{{ item.name }}</td>
                                                <td>@{{ new Date(item.received_at) | dateFormat('DD-MM-YYYY')  }}</td>

                                                <td>
                                                    <div class="row no-gutters">
                                                        <template v-if="item.document_url.length>0">
                                                            <div class="col-auto">
                                                                <a class="btn btn-sm btn-info" target="_blank" :href="item.document_url" title="{{ trans('brackets/admin-ui::admin.btn.document-view') }}" role="button"><i class="fa fa-eye"></i></a>
                                                            </div>
                                                        </template>
                                                        <div class="col-auto">
                                                            <a class="btn btn-sm btn-spinner btn-info" :href="item.resource_url + '/edit'" title="{{ trans('brackets/admin-ui::admin.btn.edit') }}" role="button"><i class="fa fa-edit"></i></a>
                                                        </div>
                                                        <form class="col" @submit.prevent="deleteItem(item.resource_url)">
                                                            <button type="submit" class="btn btn-sm btn-danger" title="{{ trans('brackets/admin-ui::admin.btn.delete') }}"><i class="fa fa-trash-o"></i></button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>

                                        <div class="row" v-if="pagination.state.total > 0">
                                            <div class="col-sm">
                                                <span class="pagination-caption">{{ trans('brackets/admin-ui::admin.pagination.overview') }}</span>
                                            </div>
                                            <div class="col-sm-auto">
                                                <pagination></pagination>
                                            </div>
                                        </div>

                                        <div class="no-items-found" v-if="!collection.length > 0">
                                            <i class="icon-magnifier"></i>
                                            <h3>{{ trans('brackets/admin-ui::admin.index.no_items') }}</h3>
                                            <p>{{ trans('brackets/admin-ui::admin.index.try_changing_items') }}</p>
                                            <a class="btn btn-primary btn-spinner" href="{{ url('admin/applicant-documents/create') }}" role="button"><i class="fa fa-plus"></i>&nbsp; {{ trans('admin.applicant-document.actions.create') }}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <a class="btn btn-primary btn-sm pull-left m-b-0" href="#doc-financieros" role="button"><i class="fa fa-arrow-left"></i>&nbsp; Anterior</a>
                                    <a class="btn btn-primary btn-sm pull-right m-b-0" href="#calificacion-final" role="button"><i class="fa fa-arrow-right"></i>&nbsp; Siguiente</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </applicant-document-listing>
            </tab>
            @endif
            @if($roles->contains('ama'))
            <tab name="Calificacion Final">
                    <applicant-question-form

                        :action="'{{ url('admin/applicants/'.$applicant->id.'/applicants-questionnaire/2') }}'"
                        :questions="{{$questions2->toJson()}}"
                        :answers="{{ $answers2 }}"

                        v-cloak
                        inline-template>

                        <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>

                            <div class="row">
                                <div class="col">
                                    <div class="card">
                                        <div class="card-header">
                                            <i class="fa fa-plus"></i> {{ trans('admin.applicant.actions.final') }}
                                        </div>
                                        <div class="card-body">
                                            @include('admin.applicant.components.form-questions')
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                            
                                <button  id="finalButton"  type="submit" class="btn btn-primary" :disabled="submiting">
                                    <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                    {{ trans('brackets/admin-ui::admin.btn.save') }}
                                </button>
                            </div>
                            <div class="card-footer">
                                    <a class="btn btn-primary btn-sm pull-left m-b-0" href="#doc-tecnicos" role="button"><i class="fa fa-arrow-left"></i>&nbsp; Anterior</a>
                                    <a class="btn btn-primary btn-sm pull-right m-b-0" href="#confirmar" role="button"><i class="fa fa-arrow-right"></i>&nbsp; Siguiente</a>
                                </div>
                            </div>
                            <br>

                        </form>

                    </applicant-question-form>
            </tab>
            @endif
  
            @if($roles->contains('ama') && isset($applicant->file_number))
            <tab name="Confirmar">
                    <confirm-ama-form
                    :action="'{{ url('admin/applicants/'.$applicant->id.'/confirm-ama') }}'"
                    :data = "{{ $applicant->toJson() }}"
                    :atcs="{{$atcs->toJson()}}"

                    :showrelationships = false
                    v-cloak
                    inline-template>

                    <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>

                        <div class="row">
                            <div class="col">
                                <div class="card">
                                    <div class="card-header">
                                        <i class="fa fa-plus"></i> Confirmar
                                    </div>
                                    <div class="card-body">
                                        @include('admin.applicant.components.form-atc')
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-footer">
                                <button id="btn-ama" type="submit" class="btn btn-primary" :disabled="submiting">
                                    <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                    {{ trans('brackets/admin-ui::admin.btn.save') }}
                                </button>
                            </div>
                        </div>
                        <br>

                    </form>

                </confirm-ama-form>
            </tab>
                @endif
                @if($roles->contains('atc') )
                <tab name="Confirmar">
                        <confirm-atc-form
                            :action="'{{ url('admin/applicants/'.$applicant->id.'/confirm-atc') }}'"
                            v-cloak
                            inline-template>

                            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>
                                <div class="row">
                                    <div class="col">
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="fa fa-plus"></i> Finalizar
                                            </div>
                                            <div class="card-body">
                                                <p>Se finaliza la evaluación técnica y se deriba a AMA</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-footer">
                                        <button id="btn-atc" type="submit" class="btn btn-primary" :disabled="submiting">
                                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                            {{ trans('admin.applicant.actions.finalizar') }}
                                        </button>
                                    </div>
                                </div>
                                <br>
                            </form>
                        </confirm-atc-form>
                    </tab>
                @endif
                @if($roles->contains('coop'))
                <tab name="Confirmar">
                    <confirm-coop-form
                            :action="'{{ url('admin/applicants/'.$applicant->id.'/confirm-copp') }}'"
                            :status="{{$status->toJson()}}"
                            :confirmations="{{$confirmations->toJson()}}"
                            v-cloak
                            inline-template>
                        
                            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>
                                <div class="row">
                                    <div class="col">
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="fa fa-plus"></i> Derivar a AMA
                                            </div>
                                                <div class="row">
                                                    <div class="form-group col-lg-5">
                                                        <label for="statu" >Status Actual</label>
                                                        <input type="text" v-model="form.statu" disabled="disabled" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-lg-5">
                                                        <label for="confirmar">Confirmar</label>
                                                   
                                                        <multiselect
                                                        v-model="form.confirmations"
                                                        :options="confirmations"
                                                        :multiple="false"
                                                        track-by="id"
                                                        label="descri"
                                                        :taggable="true"
                                                        tag-placeholder=""
                                                        placeholder="{{ trans('admin.applicant.actions.search')  }}">
                                                    </multiselect>

                                          

                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group col-lg-12">
                                                        <label for="confirmar">Motivo</label><br/>
                                                        <textarea v-model="form.motive" id="" cols="60" rows="10"></textarea>
                                                    </div>
                                                </div>
                                            <div class="card-body">
                                                <p>Se finaliza la evaluación financiera/social y se deriba a AMA</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-footer">
                                        <button id="btn-coop" type="submit" class="btn btn-primary" :disabled="submiting">
                                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                            Derivar
                                        </button>
                                    </div>
                                </div>
                                <br>
                            </form>
                        </confirm-coop-form>
                        </tab>
                @endif
                @if($roles->contains('ama') &&  !empty($applicant->file_number))
                
                    <tab name="Reasignaciones">
                        <assig-ama-form
                            :action="'{{ url('admin/applicants/'.$applicant->id.'/assig-atc') }}'"
                            :data = "{{ $applicant->toJson() }}"
                            :atcs="{{$atcs->toJson()}}"
                          

                            :showrelationships = false
                            v-cloak
                            inline-template>
                           
                            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>

                                <div class="row">
                                    <div class="col">
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="fa fa-plus"></i> Descalificar soliciante
                                            </div>
                                            <div class="card-body">
                                                @include('admin.applicant.components.form-atc-assig')
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-footer">
                                        <button id="btn-ama" type="submit" class="btn btn-primary" :disabled="submiting">
                                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                                        </button>
                                    </div>
                                </div>
                                <br>

                            </form>

                        </assig-ama-form>
                    </tab>
                    @endif
                    @if($roles->contains('ama') &&  !empty($applicant->file_number))
                
                        <tab name="Descalificar">
                            <decline-ama-form
                            :action="'{{ url('admin/applicants/'.$applicant->id.'/decline-ama') }}'"
                            :data = "{{ $applicant->toJson() }}"
                            :atcs="{{$atcs->toJson()}}"
                          

                            :showrelationships = false
                            v-cloak
                            inline-template>
                           
                            <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>

                                <div class="row">
                                    <div class="col">
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="fa fa-plus"></i> Descalificar soliciante
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="form-group col-lg-6">
                                                            <label for="observations" >Observaciones</label>
                                                            <textarea v-model="form.observations" class="form-control" id="form.observations" name="form.observations" id="" cols="80" rows="10"></textarea>
                                                            {{-- <input  type="text" v-model="form.file_number" v-validate="''" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('file_number'), 'form-control-success': fields.file_number && fields.file_number.valid}" id="file_number" name="file_number" placeholder="Nro. Expendiente"> --}}
                                                            <div v-if="errors.has('observations')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('observations') }}</div>
                                                        </div>
                                                    </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-footer">
                                        <button id="btn-ama" type="submit" class="btn btn-primary" :disabled="submiting">
                                            <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                            {{ trans('brackets/admin-ui::admin.btn.save') }}
                                        </button>
                                    </div>
                                </div>
                                <br>

                            </form>

                        </decline-ama-form>
                    </tab>
                 
                     @endif

        </tabs>
    </div>

    <!-- Modal -->
   {{--  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Seleccionar cooperativa</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
    
            <div class="form-group col-md-6">
                <div class="row">
                    <assig-coop-form
                    :action="'{{ url('admin/applicants/'.$applicant->id.'/assig-coop') }}'"
                    
                    :coops="{{$coops->toJson()}}"
                    v-cloak
                    inline-template>
                       
                    <label for="coops">Asignar Cooperativa</label>
                    <multiselect
                        v-model="form.coops"
                        :options="coops"
                        :multiple="false"
                        track-by="id"
                        label="name"
                        :taggable="true"
                        tag-placeholder=""
                        placeholder="{{ trans('admin.applicant.actions.search')  }}">
                    </multiselect>
            
                    
                    <div v-if="errors.has('coops')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('coops') }}</div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button id="btn-ama" type="submit" class="btn btn-primary" :disabled="submiting">
                <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                {{ trans('brackets/admin-ui::admin.btn.save') }}
            </button>
        </div>
    </assig-coop-form>
      </div>
    </div>
  </div> --}}
  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Seleccionar cooperativa</h5>     
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <assig-coop-form
        :action="'{{ url('admin/applicants/'.$applicant->id.'/assig-coop') }}'"
        :data = "{{ $applicant->toJson() }}"
        inline-template>
        <form class="form-horizontal form-create" method="post" @submit.prevent="onSubmit" :action="action" novalidate>

                <div class="modal-body">                 
                    <div class="form-group col-sm-6">
            
                        <label for="observations" >Observaciones</label>
                        <select class="form-control form-control-sm" name="coop">
                            @foreach($coops as $coop)
                            <option value="{{$coop->id}}">{{$coop->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
        
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
        </form>
    </assig-coop-form>
      </div>
    </div>
  </div>
@endsection
