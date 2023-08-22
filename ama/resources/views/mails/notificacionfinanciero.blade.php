<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
    <title></title>
    <style type="text/css">
        .tg {
            border-collapse: collapse;
            border-color: #93a1a1;
            border-spacing: 0;
        }

        .tg td {
            background-color: #fdf6e3;
            border-color: #93a1a1;
            border-style: solid;
            border-width: 0px;
            color: #002b36;
            font-family: Arial, sans-serif;
            font-size: 14px;
            overflow: hidden;
            padding: 7px 7px;
            word-break: normal;
        }

        .tg th {
            background-color: #657b83 !important;
            border-color: #93a1a1;
            border-style: solid;
            border-width: 0px;
            color: #fdf6e3;
            font-family: Arial, sans-serif;
            font-size: 14px;
            font-weight: normal;
            overflow: hidden;
            padding: 7px 7px;
            word-break: normal;
        }

        .tg .tg-0lax {
            text-align: left;
            vertical-align: top
        }
    </style>
</head>

<body>

    Buenas,
    <p><u>Alerta de notificaciones CAC</u></p>
    <div>

        <h3>14 DIAS ENVIADO 20% ({{ $data->mayor15dias }})</h3>
        <style type="text/css">
            .tg {
                border-collapse: collapse;
                border-color: #93a1a1;
                border-spacing: 0;
                width: 100%;
            }

            .tg td {
                background-color: #fdf6e3;
                border-color: #93a1a1;
                border-style: solid;
                border-width: 0px;
                color: #002b36;
                font-family: Arial, sans-serif;
                font-size: 14px;
                overflow: hidden;
                padding: 7px 7px;
                word-break: normal;
            }

            .tg th {
                background-color: #657b83;
                border-color: #93a1a1;
                border-style: solid;
                border-width: 0px;
                color: #fdf6e3;
                font-family: Arial, sans-serif;
                font-size: 14px;
                font-weight: normal;
                overflow: hidden;
                padding: 7px 7px;
                word-break: normal;
            }

            .tg .tg-0lax {
                text-align: left;
                vertical-align: top
            }
        </style>
        <table class="tg">
            <thead>

                <tr>
                    <th class="tg-0lax">ID</th>
                    <th class="tg-0lax">CI.</th>
                    <th class="tg-0lax">Titular</th>
                    <th class="tg-0lax">ATC</th>
                    <th class="tg-0lax">Cooperativa</th>
                    <th class="tg-0lax">Estado</th>
                    <th class="tg-0lax">Fecha de estado</th>
                    <th class="tg-0lax">Dias</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($data->applicantsSEjecucion as $item)
                    @php
                        $id = $item['id'];
                    @endphp
                    <tr>
                        <td class="tg-0lax"><a target="_blank"
                                href="https://ama.muvh.gov.py/admin/applicants/{{ $id }}/edit">{{ $item['id'] }}
                            </a></td>
                        <td class="tg-0lax">{{ $item['ci'] }}</td>
                        <td class="tg-0lax">{{ $item['titular'] }}</td>
                        <td class="tg-0lax">{{ $item['atc'] }}</td>
                        <td class="tg-0lax">{{ $item['coop'] }}</td>
                        <td class="tg-0lax">{{ $item['estado'] }}</td>
                        <td class="tg-0lax">{{ date('d/m/Y', strtotime($item['fecha_estado'])) }}</td>
                        <td class="tg-0lax">{{ $item['dias'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <br>
        <h3>14 DIAS ENVIADO 80% ({{ $data->mayor30dias }})</h3>
        <table class="tg">
            <thead>

                <tr>
                    <th class="tg-0lax">ID</th>
                    <th class="tg-0lax">CI.</th>
                    <th class="tg-0lax">Titular</th>
                    <th class="tg-0lax">ATC</th>
                    <th class="tg-0lax">Cooperativa</th>
                    <th class="tg-0lax">Estado</th>
                    <th class="tg-0lax">Fecha de estado</th>
                    <th class="tg-0lax">Dias</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($data->applicantsSCulminar as $item)
                    @php
                        $id = $item['id'];
                    @endphp
                    <tr>
                        <td class="tg-0lax"><a target="_blank"
                                href="https://ama.muvh.gov.py/admin/applicants/{{ $id }}/edit">{{ $item['id'] }}
                            </a></td>
                        <td class="tg-0lax">{{ $item['ci'] }}</td>
                        <td class="tg-0lax">{{ $item['titular'] }}</td>
                        <td class="tg-0lax">{{ $item['atc'] }}</td>
                        <td class="tg-0lax">{{ $item['coop'] }}</td>
                        <td class="tg-0lax">{{ $item['estado'] }}</td>
                        <td class="tg-0lax">{{ date('d/m/Y', strtotime($item['fecha_estado'])) }}</td>
                        <td class="tg-0lax">{{ $item['dias'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
    <br />
    Muchas Gracias,
    <br />
    <i>Sistema AMA</i>
</body>

</html>
