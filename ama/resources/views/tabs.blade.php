<div class="card">
    <h5 class="card-header">TITULAR: {{$applicant->names}} {{$applicant->last_names}} - DOCUMENTO: {{$applicant->government_id}}</h5>
    <div class="card-body">
      <div class="row">
            <div class="form-group col-sm-4">
                <p class="card-text">Ciudad: {{$applicant->city->name}}</p>
            </div>

            <div class="form-group col-sm-4">
                <p class="card-text">Barrio: {{$applicant->neighborhood}}</p>
            </div>
            <div class="form-group col-sm-4">
                <p class="card-text">Direccion: {{$applicant->address}}</p>
            </div>
    </div>
    <div class="row">
            <div class="form-group col-sm-4">
                <p class="card-text">Nacionalidad: {{$applicant->nationality}}</p>
            </div>

            <div class="form-group col-sm-4">
                <p class="card-text">Nacimiento: {{$applicant->birthdate}}</p>
            </div>
            <div class="form-group col-sm-4">
                <p class="card-text">Ingreso Mensual: {{$applicant->monthly_income}}</p>
            </div>
    </div>
    <a href="#" class="btn btn-primary">Editar</a>
    </div>
  </div>

  <!--<div class="card">
    <h5 class="card-header">Conyuge</h5>
    <div class="card-body">
      <div class="row">
            <div class="form-group col-sm-4">
                <p class="card-text">Nombre: {{$applicant->names}}</p>
            </div>

            <div class="form-group col-sm-4">
                <p class="card-text">Apellido: {{$applicant->last_names}}</p>
            </div>
            <div class="form-group col-sm-4">
                <p class="card-text">Cédula: {{$applicant->government_id}}</p>
            </div>
      </div>
    <div class="row">
            <div class="form-group col-sm-4">
                <p class="card-text">Nacionalidad: {{$applicant->nationality}}</p>
            </div>

            <div class="form-group col-sm-4">
                <p class="card-text">Nacimiento: {{$applicant->birthdate}}</p>
            </div>
            <div class="form-group col-sm-4">
                <p class="card-text">Ingreso Mensual: {{$applicant->monthly_income}}</p>
            </div>
    </div>
    <a href="#" class="btn btn-primary">Editar</a>
    </div>
  </div> -->

  <div class="card">
    <h5 class="card-header">Documentos</h5>
    <div class="card-body">

        <applicant-document-listing
                    :data="{{ $techDocuments->toJson() }}"
                    :url="'{{ url('admin/applicants/documents/'.$applicant->id.'/'.'T') }}'"
                    inline-template>

                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-header">
                                    <i class="fa fa-align-justify"></i> {{ trans('admin.applicant-document.actions.edit') }}
                                    <a class="btn btn-primary btn-spinner btn-sm pull-right m-b-0"
                                    href="{{ url('admin/applicants/documents/create/'.$applicant->id.'/'.'T') }}"
                                    role="button">
                                    <i class="fa fa-plus"></i>
                                        &nbsp; {{ trans('admin.applicant-document.actions.create') }}</a>
                                </div>
                                <div class="card-body" >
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

    </div>
  </div>





