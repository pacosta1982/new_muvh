@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.applicant.actions.social'))

@section('body')


<div class="container-fluid">
    
    <tabs>
            <tab name="Filtros">
            <applicant-listing
                :data="{{ $data->toJson() }}"
                :url="'{{ url('admin/reports/applicants-by-resolution-social?date_start='.$date_start.'&date_end='.$date_end.'&status='.$status.'') }}'"
                :export-url = "'{{ url('admin/reports/applicants-by-resolution-social/export/') }}'"
                :date_start="{{$date_start}}"
                :date_end="{{$date_end}}"
                :status="{{$status}}"

                inline-template>

                <div class="row">
                    <div class="col">
                        <div class="card">
                            <div class="card-header">

                                <i class="fa fa-align-justify"></i>{{ trans('admin.reports.actions.applicants-by-resolution-social') }}
                                <template v-if="collection.length>0">
                                    <export-button-social  url="{{ url('admin/reports/applicants-by-resolution-social/export/'.$date_start.'/'.$date_end.'/'.$status.'/') }}" text-button="{{ trans('admin.applicant.actions.export') }}"></export-button-social>
                                </template>

                            </div>
                            <div class="card-body" v-cloak>
                                <div class="card-block">
                                    
                                    <form class="form-horizontal form-edit"  v-on:sumit.prevent="">
                                        <div class="row justify-content-md-between">
                                            <div class="col col-lg-7 col-xl-3 form-group">
                                                <div class="form-group">
                                                    <datetime  v-model="form.date_start" :config="datePickerConfig" class="flatpickr" :class="{'form-control-danger': errors.has('date_start'), 'form-control-success': fields.date_from && fields.date_start.valid}" id="date_start" name="date_start" placeholder="Fecha desde"></datetime>
                                                    <div v-if="errors.has('date_start')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('date_start') }}</div>
                                        
                                                    
                                                
                                                </div>
                                                <div class="form-group">
                                                                
                                                    <datetime  v-model="form.date_end" :config="datePickerConfig"  class="flatpickr" :class="{'form-control-danger': errors.has('date_end'), 'form-control-success': fields.date_from && fields.date_end.valid}" id="date_end" name="date_end" placeholder="Fecha hasta"></datetime>
                                                            <div v-if="errors.has('date_end')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('date_end') }}</div>
                                                    
                                                                
                                                        </div>
                                                        <div class="form-group">
                                                                  
                                                            <input type="hidden" v-model="form.txtci" placeholder="Buscar por Numero de Cedula" class="form-control" v-model="form.txtci" name="txtci" > 
                                                            <input type="hidden" v-model="form.status" placeholder="Buscar por Numero de Cedula" class="form-control" v-model="form.status" name="status" > 
                                                           
                                                        </div>
                                                    
                                                        <div class="form-group">
                                                        
                                                            <select  name="status" id="status" class="form-control form-control-success"  placeholder="{{ trans('admin.documents.actions.status')  }}">
                                                                    <option selected value="">Seleccione estados</option>
                                                                @foreach ($statusName as $sn)
                                                                    <option value="{{$sn->id}}">
                                                                        @isset($sn->prefix)
                                                                        {{$sn->prefix}} -

                                                                        @else 
                                                                        {{$sn->prefix}} 
                                                                        
                                                                        @endif
                                                                            {{$sn->name}} 
                                                                        </option>
                                                                @endforeach
                                                            </select>
                                                            
                                                    </div>
                                                <div class="form-group">
                                                {{--  <input class="form-control" placeholder="{{ trans('brackets/admin-ui::admin.placeholder.search-by-resolution') }}" v-model="search" @keyup.enter="filter('search', $event.target.value)" /> --}}
                                                    <span class="input-group-append">
                                                        <button id="btn-reportsocial" type="submit" class="btn btn-primary" >
                                                            <i class="fa fa-search"></i>&nbsp; {{ trans('brackets/admin-ui::admin.btn.search') }}</button>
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
                                </div>
                            
                                    <table class="table table-hover table-listing">
                                        <thead>
                                            <tr>
                                                <th is='sortable' :column="'id'">Nro</th>
                                                <th is='sortable' :column="'file_number'">Expediente</th>
                                                <th is='sortable' :column="'created_at'">Ingreso</th>
                                                <th is='sortable' :column="'names'">Beneficiario</th>
                                                <th is='sortable' :column="'government_id'">CI Nro</th>
                                                <th>Conyuge</th>
                                                <th>CI Nro</th>
                                                <th is='sortable' :column="'marital_status'">Estado Civil</th>
                                                <th is='sortable' :column="'address'">Dirección</th>
                                                <th is='sortable' :column="'neighborhood'">Barrio</th>
                                                <th is='sortable' :column="'status.name'">Status</th>
                                                <th is='sortable' :column="'monthly_income'">Ingreso</th>
                                                <th is='sortable' :column="'constuction.name'">ATC</th>
                                                <th is='sortable' :column="'financial.name'">Coop .</th>
                                                <th is='sortable' :column="'city.name'">Telefono</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(item, index) in collection" :key="item.id" :class="bulkItems[item.id] ? 'bg-bulk' : ''">
                                                <td>@{{ item.id }}</td>
                                                <td>@{{ item.file_number }}</td>
                                                <td style="text-align: center">@{{ item.created_at| formatDate }}</td>
                                                <td>@{{ item.names}}  @{{item.last_names}}</td>
                                                <td>@{{ item.government_id }}</td>
                                                <td>@{{ item.conyuge ? item.conyuge.names : '' | limitCharecters(20) }}</td>
                                                <td>@{{ item.conyuge ? item.conyuge.government_id : '' | limitCharecters(20) }}</td>
                                                <td>@{{ item.marital_status }}</td>
                                                <td>@{{ item.address ? item.address : ''  }}</td>
                                                <td>@{{ item.neighborhood?item.neighborhood:'' }}</td>
                                                <td style="text-align: center">@{{ item.statuses.status.name }}</td>
                                                <td style="text-align: right">@{{ (item.monthly_income ? parseInt(item.monthly_income)  : 0 ) + (item.conyuge ? parseInt(item.conyuge.monthly_income ? item.conyuge.monthly_income : 0) : 0) | numberFormat }}</td>
                                                <td>@{{ item.financial.name }}</td>
                                                <td>@{{ item.construction.name }}</td>
                                                
                                                <td>@{{ item.applicant_get_cellphone?item.applicant_get_cellphone.description:'' }}</td>
                                            {{--    <td>@{{ item }}</td> --}}
                                            <td>
                                                <div class="row no-gutters">
                                                    <div class="col-auto">
                                                        <a class="btn btn-sm btn-spinner btn-info" :href="'../applicants/'+item.id + '/edit'" title="{{ trans('brackets/admin-ui::admin.btn.edit') }}" role="button"><i class="fa fa-pencil"></i></a>
                                                    </div>

                                                {{--     <div class="col-auto">
                                                        <a class="btn btn-sm btn-spinner btn-info" :href="item.resource_url + '/print'" title="{{ trans('brackets/admin-ui::admin.btn.print') }}" role="button"><i class="fa fa-print"></i></a>
                                                    </div> --}}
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
                                            {!! $data->appends(request()->query())->links() !!}
                                            {{-- <pagination></pagination> --}}
                                        </div>
                                    </div>

                                    <div class="no-items-found" v-if="!collection.length > 0">
                                        <i class="icon-magnifier"></i>
                                        <h3>{{ trans('brackets/admin-ui::admin.index.no_items') }}</h3>
                                        <p>{{ trans('brackets/admin-ui::admin.index.try_changing_items') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                
            </applicant-listing>
            </tab> 
        <tab name="Buscar">
            <listing-search-ci
            :url="'{{ url('admin/reports/applicants-by-resolution-social') }}'"
            :action="'{{ url('admin/reports/applicants-by-resolution-social') }}'"
            :finddataurl = "'{{ url('admin/reports') }}'"
            :data="{{$data->toJson()}}"
            v-cloak
            inline-template>
            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-header">
                            <i class="fa fa-align-justify"></i>{{ trans('admin.reports.actions.applicants-by-resolution-social') }}
                        </div>
                        <div class="card-body" v-cloak>
                            <div class="card-block">
                                
                                <form class="form-horizontal form-edit"  v-on:sumit.prevent="">
                                   {{--  <form class="form-horizontal form-edit"  @submit.prevent="onSubmit" > --}}
                                    <div class="row justify-content-md-between">
                                        <div class="col col-lg-7 col-xl-3 form-group">
                                          
                                            <div class="form-group">
                                                                  
                                                <input type="text" v-model="form.txtci" class="form-control" v-model="form.txtci" name="txtci" > 
                                                <input type="hidden" value="0" class="form-control" v-model="form.status" name="status" > 
                                            </div>
                                        
                                            <div class="form-group">
                                               {{--  <input class="form-control" placeholder="{{ trans('brackets/admin-ui::admin.placeholder.search-by-resolution') }}" v-model="search" @keyup.enter="filter('search', $event.target.value)" /> --}}
                                                <span class="input-group-append">
                                                    <button id="btn-buscar" type="submit" class="btn btn-primary" >
                                                        <i class="fa fa-search"></i>&nbsp; {{ trans('brackets/admin-ui::admin.btn.search') }}</button>
                                                </span>
                                            </div>
                                  
                                        </div>
                                        <div class="col-sm-auto form-group ">
                                   
                                        </div>
                                    </div>
                                </form>
                            </div>
                           
                                <table class="table table-hover table-listing">
                                    <thead>
                                        <tr>
                                            <th is='sortable' :column="'id'">Nro</th>
                                            <th is='sortable' :column="'file_number'">Expediente</th>
                                            <th is='sortable' :column="'created_at'">Ingreso</th>
                                            <th is='sortable' :column="'names'">Beneficiario</th>
                                            <th is='sortable' :column="'government_id'">CI Nro</th>
                                            <th>Conyuge</th>
                                            <th>CI Nro</th>
                                            <th is='sortable' :column="'marital_status'">Estado Civil</th>
                                            <th is='sortable' :column="'address'">Dirección</th>
                                            <th is='sortable' :column="'neighborhood'">Barrio</th>
                                            <th is='sortable' :column="'status.name'">Status</th>
                                            <th is='sortable' :column="'monthly_income'">Ingreso</th>
                                            <th is='sortable' :column="'constuction.name'">ATC</th>
                                            <th is='sortable' :column="'financial.name'">Coop .</th>
                                            <th is='sortable' :column="'city.name'">Telefono</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, items) in collection" :key="item.id" :class="bulkItems[item.id] ? 'bg-bulk' : ''">
                                            <td>@{{ item.id }}</td>
                                            <td>@{{ item.file_number }}</td>
                                            <td style="text-align: center">@{{ item.created_at| formatDate }}</td>
                                            <td>@{{ item.names}}  @{{item.last_names}}</td>
                                            <td>@{{ item.government_id }}</td>
                                            <td>@{{ item.conyuge ? item.conyuge.names : '' | limitCharecters(20) }}</td>
                                            <td>@{{ item.conyuge ? item.conyuge.government_id : '' | limitCharecters(20) }}</td>
                                            <td>@{{ item.marital_status }}</td>
                                            <td>@{{ item.address ? item.address : ''  }}</td>
                                            <td>@{{ item.neighborhood?item.neighborhood:'' }}</td>
                                            <td style="text-align: center">@{{ item.statuses.status.name }}</td>
                                            <td style="text-align: right">@{{ (item.monthly_income ? parseInt(item.monthly_income)  : 0 ) + (item.conyuge ? parseInt(item.conyuge.monthly_income ? item.conyuge.monthly_income : 0) : 0) | numberFormat }}</td>
                                            <td>@{{ item.financial.name }}</td>
                                            <td>@{{ item.construction.name }}</td>
                                            
                                            <td>@{{ item.item_get_cellphone?item.applicant_get_cellphone.description:'' }}</td>
                                        {{--    <td>@{{ item }}</td> --}}
                                        <td>
                                            <div class="row no-gutters">
                                                <div class="col-auto">
                                                    <a class="btn btn-sm btn-spinner btn-info" :href="'../applicants/'+item.id + '/edit'" title="{{ trans('brackets/admin-ui::admin.btn.edit') }}" role="button"><i class="fa fa-pencil"></i></a>
                                                </div>

                                            {{--     <div class="col-auto">
                                                    <a class="btn btn-sm btn-spinner btn-info" :href="item.resource_url + '/print'" title="{{ trans('brackets/admin-ui::admin.btn.print') }}" role="button"><i class="fa fa-print"></i></a>
                                                </div> --}}
                                            </div>
                                        </td>
                                        </tr>
                                    </tbody>
                                </table>
    
                             
    
                        
                            </div>{{-- endcard-body --}}
                        </div> {{-- endCARD --}}
                    </div> {{-- endCOL --}}
                </div>    {{-- endrow --}}
            </listing-search-ci>
         </tab> 
               
        
    </tabs> 
    
    
    
</div>

@endsection
