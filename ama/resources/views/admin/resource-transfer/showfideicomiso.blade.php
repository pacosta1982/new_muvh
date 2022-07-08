
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <style type="text/css">
        .tg  {border-collapse:collapse;border-spacing:0;width:100%;}
        .tg td{border-color:black;border-style:solid;border-width:1px;font-family:Arial, sans-serif;font-size:14px;
          overflow:hidden;padding:10px 5px;word-break:normal;}
        .tg th{border-color:black;border-style:solid;border-width:1px;font-family:Arial, sans-serif;font-size:14px;
          font-weight:normal;overflow:hidden;padding:10px 5px;word-break:normal;}
        .tg .tg-0pky{border-color:inherit;text-align:left;vertical-align:top}
        </style>
        <h3 style="text-align: center">FORMULARIO DE ORDEN DE TRANSFERENCIA DE RECURSOS</h3>
      
        <table class="tg">
        <thead>
          <tr>
            <th  style="text-align: center" class="tg-0pky" colspan="4"> {{$resourceTransfer->typeorder->title}}</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="tg-0pky">Entidad:</td>
            <td class="tg-0pky" colspan="3">Ministerio de Urbanismo, Vivienda y Habitad (MUVH)</td>
          </tr>
          <tr>
            <td class="tg-0pky">Nro. de Solicitud</td>
            <td class="tg-0pky">{{$resourceTransfer->nro_solictud_rt}}</td>
            <td class="tg-0pky">Fecha de Emisión</td>
            <td class="tg-0pky">{{date('d/m/Y', strtotime($resourceTransfer->fecha_rt))}}</td>
           
          </tr>
          <tr>
            <td class="tg-0pky"  style="text-align: center" colspan="4"> <b> Datos para la Transferencia</b></td>
          </tr>
          <tr>
            <td class="tg-0pky">Beneficiario:</td>
            <td class="tg-0pky" colspan="3">{{$resourceTransfer->construction->razon_social}} </td>
          </tr>
          <tr>
            <td class="tg-0pky">RUC:</td>
            <td class="tg-0pky" colspan="3">{{$resourceTransfer->construction->const_ruc}}</td>
          </tr>

          <tr>
            <td class="tg-0pky">Nro. de Cta. Bancaria:</td>
            <td class="tg-0pky" colspan="3">{{$resourceTransfer->construction->cta_cte}}</td>
          </tr>
          <tr>
            <td class="tg-0pky">Banco:</td>
            <td class="tg-0pky" colspan="3">{{$resourceTransfer->construction->bank_name}}</td>
          </tr>
          <tr>
            <td class="tg-0pky"  style="text-align: center" colspan="3"><b>Concepto de la Transferencia</b></td>
            <td class="tg-0pky" style="text-align: center"><b>Importe Guaranies</b></td>
          </tr>
          <tr>
            <td class="tg-0pky" colspan="3">
              @foreach ($applicant as $item)
              <p>
                {{$item->applicant->names}} &nbsp; {{$item->applicant->last_names}} &nbsp; 
                CI:  {{$item->applicant->government_id}}  &nbsp; &nbsp; &nbsp; 
                @if($resourceTransfer->type_order_id==1)
                Gs. 7.000.000
                @else
                Gs. 28.000.000
                @endif
              </p>
                  <br>
              @endforeach
             
            </td>
            <td class="tg-0pky" style="text-align: center;" >{{number_format($mount,0, '.', '.')}}</td>
          </tr>
          <tr>
            <td class="tg-0pky" colspan="4">Importe en letras: Guaraníes {{$numeroTexto}}</td>
          </tr>
        </tbody>
        </table>

        <br>
        <br>
    
    
    
        <style type="text/css">
          .tg2  {border-collapse:collapse;border-spacing:0;width:100%;}
          .tg2 td{border-color:black;border-style:solid;border-width:1px;font-family:Arial, sans-serif;font-size:14px;
            overflow:hidden;padding:10px 5px;word-break:normal;}
          .tg2 th{border-color:black;border-style:solid;border-width:1px;font-family:Arial, sans-serif;font-size:14px;
            font-weight:normal;overflow:hidden;padding:10px 5px;word-break:normal;}
          .tg2 .tg2-nx8p{font-size:18px;text-align:left;vertical-align:top}
          .tg2 .tg2-13pz{font-size:18px;text-align:center;vertical-align:top}
          </style>
          <div style="margin: 0 auto;">
          <table class="tg2">
          <thead>
            <tr>
              <th class="tg2-nx8p"><br><br><br></th>
              <th class="tg2-nx8p"><br><br><br></th>

              
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="tg2-13pz">Lic. María Gloria Páez<br>Dirección General de la <br>UEP - BID</td>
              <td class="tg2-13pz">Lic. Arnaldo Andrés Lezcano<br>Dirección General de <br>Administración y Finanzas</td>
              
            </tr>
          </tbody>
          </table>
</body>
</html>