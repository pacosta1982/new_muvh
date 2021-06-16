<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Imprimir</title>
    <script>

function imprim2(){
    var mywindow = window.open('', 'PRINT', 'height=400,width=600');
    mywindow.document.write('<html><head>');
	mywindow.document.write('<style>.tabla{width:100%;border-collapse:collapse;margin:16px 0 16px 0;}.tabla th{border:1px solid #ddd;padding:4px;background-color:#d4eefd;text-align:left;font-size:15px;}.tabla td{border:1px solid #ddd;text-align:left;padding:6px;}</style>');
    mywindow.document.write('</head><body >');
    mywindow.document.write(document.getElementById('muestra').innerHTML);
    mywindow.document.write('</body></html>');
    mywindow.document.close(); // necesario para IE >= 10
    mywindow.focus(); // necesario para IE >= 10
    mywindow.print();
    mywindow.close();
    return true;}
    </script>
</head>
<body>
    <button type="button" onclick="javascript:imprim2();">Imprimir</button>
   <div id="muestra">


    
   
    <table style="border: solid 1px  ">
        <tbody>
            <tr>
                <th colspan="3">
                    NOMBRE Y APELLIDOS DEL/LA POSTULANTE (Propietario/a de la vivienda): <br>
                    {{$applicant->names}}
                </th>
              </tr>
        <tr>
        <td>C.I. Nº: {{$applicant->government_id}}</td>
        <td >Fecha de Nacimiento: {{ $applicant->birthdate }}</td>
        <td >Estado Civil: {{$applicant->marital_status}} </td>
        <td >Edad:                     </td>
        </tr>
        <tr>
        <td >Nacionalidad: {{$applicant->nationality}}</td>
        <td >Teléfono :               </td>
        <td >Email:</td>
        <td >&nbsp;</td>
        <td >&nbsp;</td>
        </tr>
        <tr>
        <td >Nivel Escolaridad: </td>
        <td >Otro Numero de contacto:</td>
        <td >&nbsp;</td>
        <td >&nbsp;</td>
        <td >&nbsp;</td>
        </tr>
        <tr>
        <td  colspan="2" > Profesion/Actividad: </td>
      
        <td  colspan="2" >Ingreso Mensual:</td>
      
        </tr>
        </tbody>
        </table>
    </div>
    
</body>
</html>