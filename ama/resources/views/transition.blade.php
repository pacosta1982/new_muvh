@extends('brackets/admin-ui::admin.layout.usersys')

@section('title', trans('admin.applicant.actions.trakings'))

@section('body')

<div class="card text-white bg-primary text-center">
    <div class="card-body">
    <blockquote class="card-bodyquote">
    <h2>Resumen de Postulación</h2>

    <!--<footer>
        <div class="row align-items-center">
            <div class="col-6 col-sm-4 col-md-2 col-xl mb-3 mb-xl-0">
                <a href="/applicants"><button  class="btn btn-lg btn-block btn-square btn-secondary" type="button">Postulantes</button></a>
            </div>
            <div class="col-6 col-sm-4 col-md-2 col-xl mb-3 mb-xl-0">
            <a href="/reports/applicants-by-resolution-social"><button class="btn btn-lg btn-block btn-square btn-lg btn-success" type="button">Reportes</button></a>
            </div>
            <div class="col-6 col-sm-4 col-md-2 col-xl mb-3 mb-xl-0">
            <a href="/applicants/processed"><button class="btn btn-lg btn-block btn-square btn-warning" type="button">{{ trans('admin.applicant.history') }}</button></a>
            </div>
        </div>
    </footer>-->
    </blockquote>
    </div>
</div>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Importante!</strong> Una vez enviado ya no podras modificar los datos de postulación.
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="form-group col-sm-4">
                <h4><strong>Titular</strong></h4>
            </div>

        </div>
        <div class="row">
            <div class="form-group col-sm-4">
                <p class="card-text">Nombre: {{$applicant->names}}</p>
            </div>

            <div class="form-group col-sm-4">
                <p class="card-text">Apellido: {{$applicant->last_names}}</p>
            </div>
            <div class="form-group col-sm-4">
                <p class="card-text">Documento: {{$applicant->government_id}}</p>
            </div>
    </div>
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
    @if ($conyuge)
    <div class="row">
        <div class="form-group col-sm-4">
            <h4><strong>Conyuge</strong></h4>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-sm-4">
            <p class="card-text">Nombre: {{$conyuge->names}}</p>
        </div>

        <div class="form-group col-sm-4">
            <p class="card-text">Apellido: {{$conyuge->last_names}}</p>
        </div>
        <div class="form-group col-sm-4">
            <p class="card-text">Documento: {{$conyuge->government_id}}</p>
        </div>
</div>
    <div class="row">
            <div class="form-group col-sm-4">
                <p class="card-text">Nacionalidad: {{$conyuge->nationality}}</p>
            </div>

            <div class="form-group col-sm-4">
                <p class="card-text">Nacimiento: {{$conyuge->birthdate}}</p>
            </div>
            <div class="form-group col-sm-4">
                <p class="card-text">Ingreso Mensual: {{$conyuge->monthly_income}}</p>
            </div>
    </div>
    <div class="row">
        <div class="form-group col-sm-4">
            <h4><strong>Documentos Adjuntos</strong></h4>
        </div>
    </div>
    <table class="table table-hover table-listing">
        <thead>
        <tr>
            <th >{{ trans('admin.applicant-document.columns.id') }}</th>
            <th >{{ trans('admin.document-type.columns.name') }}</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
            @foreach ($used as $item)
            <tr>
                <td>{{$item->id}}</td>
                <td>{{$item->name}}</td>
                <td></td>
            </tr>
            @endforeach


        </tbody>
    </table>
    @endif
    <a href="/transitionsave"><button  class="btn btn-lg btn-block text-white btn-square bg-info btn-secondary" type="button"><i class="fa fa-paper-plane"></i> Enviar</button></a>
  </div>

@endsection
