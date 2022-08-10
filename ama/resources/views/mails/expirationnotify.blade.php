<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
    <title>Llamado de emergencia</title>
    <style type="text/css">
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
    </style>
</head>
<body>

Hola  <i>{{ $data->receiver }}</i>,
<p>Este es el reporte de vencimiento de polizas: </p>
<p><u>Polizas proximas a vencer:</u></p>
<div>
<table >
    <thead>
        <tr>
            <th style="text-align: center">Poliza</th>
            <th style="text-align: left">Titular</th>
            <th style="text-align: left">Concepto</th>
            <th style="text-align: center">Vencimiento</th>
        </tr>

    </thead>
    <tbody>
@foreach ($data->polizas as $item)
<tr>
    <td style="text-align: center">{{$item['poliza']}}</td>
    <td style="text-align: left">{{$item['titular']}}</td>
    <td style="text-align: left">{{$item['concepto']}}</td>
    <td style="text-align: center">{{  date('d/m/Y',strtotime($item['vencimiento']))}}</td>
</tr>
@endforeach
    </tbody>
</table>
</div>
<br/>
Muchas Gracias,
<br/>
<i>Sistema AMA</i>
</body>
</html>
