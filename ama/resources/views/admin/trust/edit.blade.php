@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.trust.actions.edit', ['name' => $trust->id]))

@section('body')

    <div class="container-xl">
        <div class="card">

            <trust-form
                :action="'{{ $trust->resource_url }}'"
                :data="{{ $trust->toJson() }}"
                :trust="{{$trust}}"
                v-cloak
                inline-template>
            
                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="action" novalidate>


                    <div class="card-header">
                        <i class="fa fa-pencil"></i> Solicitud de Transferencia Aporte 100%
                    </div>

                    <div class="card-body">
                        @include('admin.trust.components.form-elements-edit')
                    </div>
                    
                    @if(Request::path()=='admin/applicants/create')
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary" :disabled="submiting">
                                <i class="fa" :class="submiting ? 'fa-spinner' : 'fa-download'"></i>
                                {{ trans('brackets/admin-ui::admin.btn.save') }}
                            </button>
                        </div>
                    @else
                    
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                            <i class="fa fa-plus"></i>&nbsp; Otorgar Subsidio
                        </button>

                    @endif
                </form>
                
        </trust-form>
        <table class="table table-hover table-listing">
            <tr>
              <th>Company</th>
              <th>Contact</th>
              <th>Country</th>
            </tr>
            <tr>
              <td>Alfreds Futterkiste</td>
              <td>Maria Anders</td>
              <td>Germany</td>
            </tr>
            <tr>
              <td>Centro comercial Moctezuma</td>
              <td>Francisco Chang</td>
              <td>Mexico</td>
            </tr>
          </table>
        </div>
    
</div>

<!-- Modal 1 -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Seleccionar cooperativa</h5>     
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <trust-form-modal
        :action="'{{ url('admin/trusts/add-applicant') }}'"
        :data="{{ $trust->toJson() }}"
        :trust="{{$trust}}"
        v-cloak
        inline-template>
        <form class="form-horizontal form-create" method="post"  action="/../admin/trusts/add-applicant/{{$trust->id}}" >
            <input type="hidden" name="_token" id="token" value="{{ csrf_token() }}">
                <div class="modal-body">                 
                    <div class="row">
                        <div class="form-group">
                        <label for="">Nro de Cedula</label>
                                <div class="col-md-9 col-xl-10">
                                    <div class="input-group-append">
                                        <input type="text" required v-model="form.government_id" v-validate="'required'" @input="validate($event)" class="form-control" :class="{'form-control-danger': errors.has('government_id'), 'form-control-success': fields.government_id && fields.government_id.valid}" id="government_id" name="government_id" placeholder="{{ trans('admin.applicant.columns.government_id') }}">
                                        <div class="input-group-append">
                                            <button @click="findApplicant" class="btn btn-info" type="button"><i class="fa fa-search"></i></button>
                                        </div>
                                        <div v-if="errors.has('government_id')" class="form-control-feedback form-text" v-cloak>@{{ errors.first('government_id') }}</div>
                                    </div>
                                </div>
                                
                            </div>
                            <div v-if="listApplicant">
                                <h3>Nombres: @{{listApplicant.names}} @{{listApplicant.last_names}}</h3>
                                <h3>Ci.Nro: @{{listApplicant.government_id}} </h3>
                            </div>
                            
                        </div>
                    </div>
                    <input type="hidden" v-model="trust_id" id="trust_id" name="trust_id" >
                    <input type="hidden" v-model="applicant_id" id="applicant_id" name="applicant_id" >
                <div class="modal-footer">
                    <button id="btn-guardar" type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button v-if="listApplicant.id" id="btn-guardar" type="submit" class="btn btn-primary">Guardar</button>
                </div>
        </form>
        </trust-form-modal>
  
      </div>
    </div>
  </div>

@endsection