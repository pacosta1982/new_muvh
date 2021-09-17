<?php

namespace App\Imports;


use App\Models\Applicant;
use App\Models\ApplicantStatus;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;
use GuzzleHttp\Client;

class ApplicantsNewImport implements OnEachRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function onRow(Row $row)
    {
        
        if ($row->getIndex() == 1) {
        } else {

            $Applicantdata=Applicant::where('government_id', $row[5])
            ->whereNull('applicants.parent_applicant')->pluck('id');
            //dd(strlen($Applicantdata[0]));
            if(empty($Applicantdata[0])){
                //dd($Applicantdata[0]);
               

                // insert Applicant
                $applicant = Applicant::create([
                    'names' => $row[4],
                    'government_id' => trim($row[5]), 
                    'state_id' => '11',
                    'financial_entity_eval' => true,
                    'city_id' => $row[27],
                    'financial_entity' => $row[39],
                    'construction_entity' => $row[41],
                    'address' => $row[10],
                    'neighborhood' => $row[11],
                    'resolution_number' => $row[26],
                    'file_number' => $row[20],
                    'origin' => $row[42],
    
                ]); 
               
                $Applicantdata2=Applicant::where('government_id', $row[5])
                ->whereNull('applicants.parent_applicant')->pluck('id');
               
                       // insert Applicant
                       Applicant::create([
                        'names' => trim($row[6]),
                        'government_id' => trim($row[7]),
                        'parent_applicant' => $Applicantdata2[0],
                        'state_id' => '11',
                        'city_id' => $row[26],
                        'applicant_relationship' => 1
                    ]);
               



                $descrip=(substr($row[25], 0, 200));
                ApplicantStatus::create([
                    'applicant_id' => $Applicantdata2[0],
                    'user_id' => Auth::user()->id,
                    'status_id' => $row[26],
                    'description' => $row[24],
                    //'created_at' => $this->transformDateTime($row[2]) //Date::excelToDateTimeObject($row[2])->format('Y-m-d'),
                    //'updated_at' => $timestamp1,
                    
                ]); 
                
                
            }else{
                

            }
            //$datos = $this->getData($row[4]);

            //dd($datos);
            /*if (!isset($row[2])) {
                $dt = new \DateTime($row[2]);
                $date = $dt->format('Y-d-m');
            } else {
                $date = '2020-12-12';
            }*/
            //$test = Date::excelToDateTimeObject($row[2])->format('Y-m-d');
            //dd($test);
            //dd($row[2]);
            //$dt = new \DateTime($test);
            //dd($dt);
            //dd(strval($row[0]));

/*             $applicant = Applicant::create([
                'names' => $row[4],
                'government_id' => $row[5],
                'state_id' => '11',
                'financial_entity_eval' => true,
                'city_id' => $row[40],
                'financial_entity' => $row[39],
                'construction_entity' => $row[41],
                'address' => $row[10],
                'neighborhood' => $row[11],
                'resolution_number' => $row[26],
                'file_number' => $row[20],
                'origin' => $row[42],

            ]); */
            //dd(\DateTime::createFromFormat('Y-m-d H:i:s', $row[2]) . ' hola ' . $row[2]);
/*             if ($row[2] !== NULL) {
                // it's a date

                ApplicantStatus::create([
                    'applicant_id' => $applicant->id,
                    'user_id' => Auth::user()->id,
                    'status_id' => 1,
                    'created_at' => $this->transformDateTime($row[2]) //Date::excelToDateTimeObject($row[2])->format('Y-m-d'),
                    //'updated_at' => $timestamp1,

                ]);
            } else {
                ApplicantStatus::create([
                    'applicant_id' => $applicant->id,
                    'user_id' => Auth::user()->id,
                    'status_id' => 1,
                    //'created_at' => $timestamp1,
                    //'updated_at' => $timestamp1,

                ]);
            } */

            //$dateString = $row[2];
            //$timestamp = strtotime(str_replace("/", "-", $dateString));
            /*if ($row[2] == NULL) {
                ApplicantStatus::create([
                    'applicant_id' => $applicant->id,
                    'user_id' => Auth::user()->id,
                    'status_id' => 1,
                    //'created_at' => $timestamp1,
                    //'updated_at' => $timestamp1,

                ]);
            } else {

                if (\DateTime::createFromFormat('Y-m-d H:i:s', $row[2]) !== FALSE) {
                    // it's a date
                  }else{
                    ApplicantStatus::create([
                        'applicant_id' => $applicant->id,
                        'user_id' => Auth::user()->id,
                        'status_id' => 1,
                        //'created_at' => $timestamp1,
                        //'updated_at' => $timestamp1,

                    ]);
                  }*/

            /*try {
                    $date1 = $row[2];
                    $timestamp1 = strtotime($date1);
                } catch (\Throwable $th) {
                    dd($timestamp1);
                }*/

            //echo $timestamp1;
            /*
                ApplicantStatus::create([
                    'applicant_id' => $applicant->id,
                    'user_id' => Auth::user()->id,
                    'status_id' => 1,
                    'created_at' => $timestamp1,
                    //'updated_at' => $timestamp1,

                ]);
            }*/




            /*if ($row[35] == 3) {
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
            }*/

            /*if ($row[5] == 'N/A') {
            } else {
                Applicant::create([
                    'names' => $row[6],
                    'government_id' => $row[7],
                    'parent_applicant' => $applicant->id,
                    'state_id' => '11',
                    'city_id' => $applicant->city_id,
                    'applicant_relationship' => 1
                ]);
            }*/
        }
    
    }
}
