@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.applicant.actions.index'))

@section('body')

  
        @php
            //print_r($labels)
        @endphp
        {{-- <line-chart :chart-data="datacollection" :height="100"></line-chart> --}}
        <button onclick="location.reload()" class="btn-primary" >
            Actualizar <i class="fa fa-repeat"></i>
       </button>
       <h2>Asignaciones de ATC</h2>
       {!! $atcCountChart->container() !!}
       {!! $atcCountChart->script() !!}
   
    
    
    


@endsection
