@extends('brackets/admin-ui::admin.layout.default')

@section('title', trans('admin.applicant.actions.index'))

@section('body')

<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-header">
                <h1>Estadísticas</h1>
                
            </div>
            <div class="card-body" v-cloak>
                <div class="card-block">
                    @php($roles = Auth::user()->getRoleNames())
                    @if($roles->contains('ama'))

                    <div class="row justify-content-md-between">

                    <div class="row justify-content-md-between">
                        <div class="container-fluid">
                            <div class="fade-in">
                                <div class="row">
                                    <div class="col-sm-6 col-lg-4">
                                        <div class="card text-white bg-primary">
                                            <div class="card-body pb-0">
                                                <div class="btn-group float-right">
                                                    <button class="btn btn-transparent dropdown-toggle p-0" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <svg class="c-icon">
                                                            <use xlink:href="assets/icons/coreui/free-symbol-defs.svg#cui-settings"></use>
                                                        </svg>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item" href="#">Action</a><a class="dropdown-item" href="#">Another action</a><a class="dropdown-item" href="#">Something else here</a></div>
                                                </div>
                                            <div class="text-value-lg">{{$financial}}</div>
                                                <div>En Cooperativas</div>
                                            </div>
                                            <div class="c-chart-wrapper mt-3 mx-3" style="height:70px;">
                                                <canvas class="chart" id="card-chart1" height="70"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.col-->
                                    <div class="col-sm-6 col-lg-4">
                                        <div class="card text-white bg-info">
                                            <div class="card-body pb-0">
                                                <button class="btn btn-transparent p-0 float-right" type="button">
                                                    <svg class="c-icon">
                                                        <use xlink:href="assets/icons/coreui/free-symbol-defs.svg#cui-location-pin"></use>
                                                    </svg>
                                                </button>
                                            <div class="text-value-lg">{{$applicant}}</div>
                                                <div>Total de Solicitantes</div>
                                            </div>
                                            <div class="c-chart-wrapper mt-3 mx-3" style="height:70px;">
                                                <canvas class="chart" id="card-chart2" height="70"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.col-->
                                    <div class="col-sm-6 col-lg-4">
                                        <div class="card text-white bg-warning">
                                            <div class="card-body pb-0">
                                                <div class="btn-group float-right">
                                                    <button class="btn btn-transparent dropdown-toggle p-0" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <svg class="c-icon">
                                                            <use xlink:href="assets/icons/coreui/free-symbol-defs.svg#cui-settings"></use>
                                                        </svg>
                                                    </button>
                                                    {{-- <div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item" href="#">Action</a><a class="dropdown-item" href="#">Another action</a><a class="dropdown-item" href="#">Something else here</a></div> --}}
                                                </div>
                                                <div class="text-value-lg">{{$construction}}</div>
                                                <div>ATC</div>
                                            </div>
                                            <div class="c-chart-wrapper mt-3" style="height:70px;">
                                                <canvas class="chart" id="card-chart3" height="70"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.col-->
                                </div>
                                <!-- /.row-->
                            </div>
                        </div>
                    </div>
                        <div class="col col-lg-7 col-xl-5 form-group">
                                       {{--  <canvas id="my-chart" width="200" height="200"></canvas> --}}
                                       <line-chart
                                       :applicant="{{ $applicant }}"
                                       :financial="{{  $financial }}"
                                       :construction="{{  $construction }}"
                                        inline-template>

                                       ></line-chart>
                                       
                                    </div>
                    </div>
                    @endif
                    @if($roles->contains('coop'))
                    <div class="col col-lg-7 col-xl-5 form-group">
                        {{--  <canvas id="my-chart" width="200" height="200"></canvas> --}}
                        <line-chart
                        :applicant="{{ $applicant }}"
                        :financial="{{  $financial }}"
                        :construction="{{  $construction }}"
                        inline-template>
                        
                        ></line-chart>
                        
                    </div>
                    @endif
                    @if($roles->contains('atc'))
                    <div class="col col-lg-7 col-xl-5 form-group">
                        {{--  <canvas id="my-chart" width="200" height="200"></canvas> --}}
                        <line-chart
                        :applicant="{{ $applicant }}"
                        :financial="{{  $financial }}"
                        :construction="{{  $construction }}"
                        inline-template>
                        
                        ></line-chart>
                        
                    </div>
                    @endif
                </div>
        </div>
    </div>
</div>

@endsection
