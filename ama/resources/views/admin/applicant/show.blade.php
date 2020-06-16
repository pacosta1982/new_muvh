@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.applicant.actions.edit', ['name' => $postulante->id]))

@section('body')

    <div class="container-xl">
        <div class="card" style="padding: 2em">
            <address>
                
                <strong>Nombre: </strong>{{ $postulante->names }} {{ $postulante->last_names }}<br>
                <strong>Cedula: </strong>{{$postulante->government_id}}<br>
                <strong>Estado civil:</strong> {{$postulante->marital_status}}<br>
                
                
            </address>
                    <div class="box-header">
                        
                        <h3 class="box-title"> <i class="	fa fa-file-text"></i> Cuestionarios Postulantes</h3>
                    </div>
            <applicant-form
                v-cloak
                inline-template>

                <form role="form" action="{{ url('/filtros') }}" method="post" >
                    {!! csrf_field() !!}
                            <input type="hidden" name="id" value="{!! $postulante->id !!}">
                            <div class="form-group">
                                <div class="row">
                                    <br>
                                    <div class="col-md-4">
                                        <label style="margin-top: 9px;color: #000 !important">Cuenta con casa propia?</label>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <div class="form-group">
                                                            <input type="radio" name="q4" id="q4" value="t"  required>
                                                            Si
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" name="q4" id="q4" value="f"    required>
                                                        No
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                    <input type="text" name="q4_text" class="form-control" value="" placeholder="Observaciones...">
                                    </div>
                                </div>
                            </div>
                
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label style="margin-top: 9px;color: #000 !important">La casa donde vive, ¿cuenta con titulo de propiedad a su
                                            nombre?</label>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" name="q5" id="q5" value="t"  required>
                                                        Si
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" name="q5" id="q5" value="f"  required>
                                                        No
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="q5_text" class="form-control" value="" placeholder="Ingrese Estado...">
                                    </div>
                                </div>
                            </div>
                
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label style="margin-top: 9px;color: #000 !important">¿Tiene pagado el 70% o más de su Propiedad?</label>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" name="q6" id="q6" value="t"  required>
                                                        Si
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" name="q6" id="q6" value="f">       No
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="q6_text" class="form-control" value="" placeholder="Observaciones ...">
                                    </div>
                                </div>
                            </div>
                
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label style="margin-top: 9px;color: #000 !important">Recibio alguna vez subsidio habitacional del estado</label>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" name="q7" id="q7" value="t"  required>
                                                        Si
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" name="q7" id="q7" value="f"  required>
                                                        No
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="q7_text" class="form-control" value="" placeholder="Especificar ...">
                                    </div>
                                </div>
                            </div>
                
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label style="margin-top: 9px;color: #000 !important">Trabaja Actualmente?</label>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" name="q8" id="q8" value="t" required>
                                                        Si
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" name="q8" id="q8" value="f" required>
                                                        No
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="q8_text" class="form-control" value="" placeholder="Ingreso Mensual ...">
                                    </div>
                                </div>
                            </div>
                
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label style="margin-top: 9px;color: #000 !important">¿Podría Contar con un Ahorro Previo?</label>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" name="q9" id="q9" value="t" required>
                                                        Si
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" name="q9" id="q9" value="f"  required>
                                                        No
                                                    </label>
                                                </div>                                        
                                            </div>
                                    </div>
                                </div>
                                    <div class="col-md-4">
                                        <input type="text" name="q9_text" class="form-control" value="" placeholder="Observaciones ...">
                                    </div>
                            </div>
                            </div>
                
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label style="margin-top: 9px;color: #000 !important">¿Es sujeto de crédito?</label>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" name="q10" id="q10" value="t"  required>
                                                        Si
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" name="q10" id="q10" value="f" required>
                                                        No
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="q10_text" class="form-control" value="" placeholder="Observaciones ...">
                                    </div>
                                </div>
                            </div>
                
                            <div class="form-group" style="">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label style="margin-top: 9px;color: #000 !important">Recibio alguna vez su conyuge/pareja subsidio habitacional del estado</label>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="row">
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" name="q11" id="q11" value="t" required>
                                                        Si
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="radio">
                                                    <label>
                                                        <input type="radio" name="q11" id="q11" value="f" required>
                                                        No
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="q11_text" class="form-control" value=""  placeholder="Especificar ...">
                                    </div>
                                </div>
                            </div>
                
                
                            <button type="submit" class="btn btn-primary pull-right">Guardar</button>
                        </form>
<style type="text/css">
    label {
    color: #000 !important;
}
    </style>
        </applicant-form>

        </div>

</div>

@endsection
