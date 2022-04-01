@php
    $totalInscri=0;
    $totalPost=0;
    $totalAdj=0;
    $totalinha=0;
    $totalOtros=0;
@endphp
@foreach ($dataStatus as $item)
@if($item['id']>15 && $item['id']<21 )
      @php
          $totalInscri=$totalInscri+$item['cont'];
      @endphp
@endif
@if($item['id']>20 && $item['id']<24 )           
    @php
        $totalPost=$totalPost+$item['cont'];
    @endphp
@endif
@if($item['id']>23 && $item['id']<29 )           
    @php
        $totalAdj=$totalAdj+$item['cont'];
    @endphp
@endif
@if($item['id']>28 && $item['id']<33 )           
    @php
        $totalinha=$totalinha+$item['cont'];
    @endphp
@endif
@if($item['id']>0 && $item['id']<17 ||  $item['id']==33)             
    @php
        $totalOtros=$totalOtros+$item['cont'];
    @endphp
@endif
@endforeach
<div class="col">
    <div class="card text-white bg-primary text-center">
        <div class="card-body">
        <blockquote class="card-bodyquote">
        <h2>Bienvenido</h2>
        <p>Seleccione una de las siguientes opciones para continuar</p>
        {{-- <footer>
            <div class="row align-items-center">
                <div class="col-6 col-sm-4 col-md-2 col-xl mb-3 mb-xl-0">
                    <a href="/admin/applicants"><button  class="btn btn-lg btn-block btn-square btn-secondary" type="button">Inscripciones
                        <span class="badge badge-primary badge-pill"></span>    
                    </button></a>
                </div>
                <div class="col-6 col-sm-4 col-md-2 col-xl mb-3 mb-xl-0">
                <a href="/admin/reports/applicants-by-resolution-social"><button class="btn btn-lg btn-block btn-square btn-lg btn-success" type="button">Postulaciones 
                    <span class="badge badge-primary badge-pill"></span> </button></a>
                </div>
                <div class="col-6 col-sm-4 col-md-2 col-xl mb-3 mb-xl-0">
                <a href="/admin/applicants/processed"><button class="btn btn-lg btn-block btn-square btn-warning" type="button">Adjudicaciones</button></a>
                </div>
                <div class="col-6 col-sm-4 col-md-2 col-xl mb-3 mb-xl-0">
                    <a href="/admin/applicants/disqualified"><button  class="btn btn-lg btn-block btn-square btn-danger" type="button">Inhabilitaciones</button></a>
                </div>
                </div>
        </footer> --}}
        </blockquote>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-2">
           {{-- bloque 1 --}}
           {{-- {{dd($dataStatus)}} --}}
           
            <button  class="btn btn-lg btn-block btn-square btn-secondary" type="button">Inscripciones
                <span class="badge badge-primary badge-pill">{{$totalInscri}}</span>    
            </button>
            <br>
           <ul class="list-group">
            @foreach ($dataStatus as $item)
            @if($item['id']>15 && $item['id']<21 )
                
            @php
            $id=$item['id'];
        @endphp
           
               <li class="list-group-item d-flex justify-content-between align-items-center">
                   <a class="nav-link"   
                   href="{{ route('admin/applicants/estados', ['status'=>$id]) }}">
                   {{$item['name']}}
                   <span class="badge badge-primary badge-pill">{{$item['cont']}}</span>
               </a>
                 </li>
           @endif
            @endforeach
        </ul>
        </div>

   
        <div class="col-lg-2">
           {{-- bloque 1 --}}
           {{-- {{dd($dataStatus)}} --}}
           <button  class="btn btn-lg btn-block btn-square btn-success" type="button">Postulaciones
            <span class="badge badge-primary badge-pill">{{$totalPost}}</span>    
        </button>
        <br>

           <ul class="list-group">
            @foreach ($dataStatus as $item)
            @if($item['id']>20 && $item['id']<24 )
                
            @php
            $id=$item['id'];
        @endphp
           
               <li class="list-group-item d-flex justify-content-between align-items-center">
                   <a class="nav-link"   
                   href="{{ route('admin/applicants/estados', ['status'=>$id]) }}">
                   {{$item['name']}}
                   <span class="badge badge-primary badge-pill">{{$item['cont']}}</span>
               </a>
                 </li>
           @endif
            @endforeach
        </ul>
        </div>
        <div class="col-lg-2">
           {{-- bloque 1 --}}
           {{-- {{dd($dataStatus)}} --}}
           <button  class="btn btn-lg btn-block btn-square btn-warning" type="button">Adjudicaciones
            <span class="badge badge-primary badge-pill">{{$totalAdj}}</span>    
        </button>
        <br>

           <ul class="list-group">
            @foreach ($dataStatus as $item)
                @if($item['id']>23 && $item['id']<29 )     
                
                @php
                $id=$item['id'];
            @endphp
               
                   <li class="list-group-item d-flex justify-content-between align-items-center">
                       <a class="nav-link"   
                       href="{{ route('admin/applicants/estados', ['status'=>$id]) }}">
                       {{$item['name']}}
                       <span class="badge badge-primary badge-pill">{{$item['cont']}}</span>
                   </a>
                     </li>
               @endif
            @endforeach
        </ul>
        </div>
        <div class="col-lg-2">
           {{-- bloque 1 --}}
           {{-- {{dd($dataStatus)}} --}}
           <button  class="btn btn-lg btn-block btn-square btn-danger" type="button">Inhabilitaciones
            <span class="badge badge-primary badge-pill">{{$totalinha}}</span>    
        </button>
        <br>

           <ul class="list-group">
            @foreach ($dataStatus as $item)
            @if($item['id']>28 && $item['id']<33 )       
                
            @php
            $id=$item['id'];
        @endphp
           
               <li class="list-group-item d-flex justify-content-between align-items-center">
                   <a class="nav-link"   
                   href="{{ route('admin/applicants/estados', ['status'=>$id]) }}">
                   {{$item['name']}}
                   <span class="badge badge-primary badge-pill">{{$item['cont']}}</span>
               </a>
                 </li>
           @endif
            @endforeach
        </ul>
        </div>
        <div class="col-lg-3">
           {{-- bloque 1 --}}
           {{-- {{dd($dataStatus)}} --}}
           <button  class="btn btn-lg btn-block btn-square btn-danger" type="button">Otros Estados
            <span class="badge badge-primary badge-pill">{{$totalOtros}}</span>    
        </button>
        <br>

           <ul class="list-group">
            @foreach ($dataStatus as $item)
            @if($item['id']>0 && $item['id']<17 ||  $item['id']==33)       
                
         @php
             $id=$item['id'];
         @endphp
            
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <a class="nav-link"   
                    href="{{ route('admin/applicants/estados', ['status'=>$id]) }}">
                    {{$item['name']}}
                    <span class="badge badge-primary badge-pill">{{$item['cont']}}</span>
                </a>
                  </li>
            @endif
            @endforeach
        </ul>
        </div>
        </div>



        </div>



