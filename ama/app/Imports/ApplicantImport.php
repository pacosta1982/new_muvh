<?php

namespace App\Imports;

use App\Models\Applicant;
use App\Models\ApplicantStatus;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use GuzzleHttp\Client;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Illuminate\Support\Facades\Auth;


class ApplicantImport implements OnEachRow
{

    public function getData($cedula)
    {
        $client = new Client();
        //dd('funciona');
        try {
            $url = "http://" . env("URL_ENV", "192.168.202.43:8080") . "/mbohape-core/sii/security";
            $res = $client->request('POST', $url, [
                'connect_timeout' => 10,
                'http_errors' => true,
                'headers' => ['Content-Type' => 'application/json', 'Accept' => 'application/json'],
                'json' => [
                    'username' => 'senavitatconsultas',
                    'password' => 'S3n4vitat'
                ],
            ]);

            //dd('funca');

            if ($res->getStatusCode() == 200) {
                $json = json_decode($res->getBody(), true);
                $token = $json['token'];

                $url = "http://" . env("URL_ENV", "192.168.202.43:8080") . '/frontend-identificaciones/api/persona/obtenerPersonaPorCedula/' . $cedula;
                $res = $client->request('GET', $url, [
                    'connect_timeout' => 10,
                    'http_errors' => true,
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);

                //dd($res);

                if ($res->getStatusCode() == 200) {
                    $json = json_decode($res->getBody(), true);
                    /*return response()->json([
                            'error' => false,
                            'message' => $json['obtenerPersonaPorNroCedulaResponse']['return']
                        ]);*/
                    //dd
                    return $json['obtenerPersonaPorNroCedulaResponse']['return'];
                } else {
                    /*return response()->json([
                            'error' => true,
                            'message' => 'Error de comunicación en Consulta'
                        ]);*/
                    return [
                        'error' => true
                    ];
                    //dd('error');
                }
            } else {
                /*return response()->json([
                        'error' => true,
                        'message' => 'Error de Autenticación'
                    ]);*/
                //dd('error');
                return [
                    'error' => true
                ];
            }
        } catch (\Exception $exception) {
            /*return response()->json([
                    'error' => true,
                    'message' => 'Error de comunicación'
                ]);*/
            //dd('error');
            return [
                'error' => true
            ];
        }
    }

    public function onRow(Row $row)
    {
        /*$rowIndex = $row->getIndex();
        $row      = $row->toArray();

        $group = Group::firstOrCreate([
            'name' => $row[1],
        ]);*/
        if ($row->getIndex() == 1) {
        } else {

            //dd('123');
            //$datos = $this->getData($row[4]);

            //dd($datos);
            if (!isset($row[2])) {
                $dt = new \DateTime($row[2]);
                $date = $dt->format('Y-d-m');
            } else {
                $date = '2020-12-12';
            }


            $applicant = Applicant::create([
                'names' => $row[3],
                //'last_names' => $datos['apellido'] ? $datos['apellido'] : 'N/A',
                'state_id' => '11',
                'city_id' => $row[37],
                'government_id' => $row[4],
                'construction_entity' => $row[38],
                'address' => $row[7],
                'neighborhood' => $row[8],
                'financial_entity' => $row[36],
                'construction_entity' => $row[38],
                'resolution_number' => $row[25],
                'file_number' => $row[25],
                'origin' => $row[39],
                'financial_entity_eval' => true
                //'created_at' => $date,

            ]);

            ApplicantStatus::create([
                'applicant_id' => $applicant->id,
                'user_id' => Auth::user()->id,
                'status_id' => 1
            ]);

            if ($row[35] == 3) {
                ApplicantStatus::create([
                    'applicant_id' => $applicant->id,
                    'user_id' => Auth::user()->id,
                    'status_id' => 3
                ]);
            }

            if ($row[35] == 14) {
                ApplicantStatus::create([
                    'applicant_id' => $applicant->id,
                    'user_id' => Auth::user()->id,
                    'status_id' => 14
                ]);
            }

            if ($row[5] == 'N/A') {
            } else {
                Applicant::create([
                    'names' => $row[5],
                    'government_id' => $row[4],
                    'parent_applicant' => $applicant->id,
                    'state_id' => '11',
                    'city_id' => $applicant->city_id,
                    'applicant_relationship' => 1
                ]);
            }
        }



        /*$group->users()->create([
            'name' => $row[0],
        ]);*/
    }
}


/*
class ApplicantImport implements
{

    public function model(array $row)
    {
        return new Applicant([
            //
            'names' => $row[3]
        ]);
    }

    public function startRow(): int
    {
        return 2;
    }
}
*/
