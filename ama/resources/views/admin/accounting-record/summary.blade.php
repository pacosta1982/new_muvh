
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
  <header>
    <img src="{{ public_path('logo-cab-transf-recursos.jpg') }}" >
  </header>
  <footer>
    <img src="{{ public_path('logo-pie-transf-recursos.png') }}" width=" 750px" >
</footer>
<main>
    <style type="text/css">

        .tg  {border-collapse:collapse;border-spacing:0;width:75%;margin: -10px 120px}
        .tg td{border-color:black;border-style:solid;border-width:1px;font-family:Calibri;font-size:10px;
          overflow:hidden;padding:10px 5px;word-break:normal;}
        .tg th{border-color:black;border-style:solid;border-width:1px;font-family:Calibri;font-size:10x;
          font-weight:normal;overflow:hidden;padding:10px 5px;word-break:normal;}
        .tg .tg-0pky{border-color:inherit;text-align:left;vertical-align:top}
        .tg .tg-za14{border-color:inherit;text-align:center;vertical-align:bottom}
        header {
                position: fixed;
                top: -30px;
                left: 90px;
                right: 0px;
                height: 50px;
                font-size: 20px !important;

    
            }
         
            footer {
                position: fixed; 
                bottom: 40px; 
                left: 0px; 
                right: 0px;
                height: 50px; 
                font-size: 20px !important;
            }
            .noBorder {
                border:none !important;
            }
        </style>
      
<br>
<br>
        <h5 style="text-align: center; margin: 20px 10px">Resumen Contable</h5>

        <table class="tg">
          <thead>
            <tr>
              <th class="tg-bzci" colspan="4"><span style="font-weight:bold">Resumen Contable</span></th>
            </tr>
          </thead>
          <tbody>
            <tr>                                                              
              <td class="tg-0lax"><span style="font-weight:bold">Ingresos: </span>{{number_format($ingresos,0, '.', '.')}}</td>
              <td class="tg-0lax"><span style="font-weight:bold">Desembolsos:</span> {{number_format($egresos,0, '.', '.')}}</td>
              <td class="tg-0lax"><span style="font-weight:bold">Saldo: </span>{{number_format($balance,0, '.', '.')}}</td>
              <td class="tg-0lax"><span style="font-weight:bold">Subsidios Disponibles:</span>{{number_format($subsidios,0, '.', '.')}}</td>
            </tr>
          </tbody>
          </table>
      
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
    
    
   
        <style type="text/css">
          .tg2  {border-collapse:collapse;border-spacing:0;width:75%;margin: -10px 120px}
          .tg2 td{border-color:black;border-style:solid;border-width:1px;font-family:Calibri;font-size:12px;
            overflow:hidden;padding:10px 5px;word-break:normal;}
          .tg2 th{border-color:black;border-style:solid;border-width:1px;font-family:Calibri;font-size:12px;
            font-weight:normal;overflow:hidden;padding:10px 5px;word-break:normal;}
          .tg2 .tg2-nx8p{font-size:12px;text-align:left;vertical-align:top}
          .tg2 .tg2-13pz{font-size:12px;text-align:center;vertical-align:top}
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
        </main>
</body>
</html>