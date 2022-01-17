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
        //$Applicantdata2=Array();
        if ($row->getIndex() == 1  || $row->getIndex() == 2) {
        } else {
            if($row->getIndex() == 2001){
                exit;
                echo 'Cerrado llego mas del 2001';
            }
            if ($row[5] !== NULL){ // si no esta vacio en el EXCEL 
            //dd($row[5]);

            $Applicantdata=Applicant::where('government_id', trim($row[5]))->get();
            //$Applicantdata=Applicant::where('government_id', $row[5])
            //->whereNull('applicants.parent_applicant')->pluck('id'); // busca nro de cedula 
        
            if( $Applicantdata->count()==0){  //si no existe ningun registro con este ID
                //dd($Applicantdata[0]);
                echo "<hr/>";
                echo "Cedulas a actualizar : ".$row[5];
                echo "<br/>";
                echo "Fila :". $row->getIndex();
                echo "<br/>";

                echo "<hr/>";
             
                // insert Applicant
                $CISoli=trim($row[5]);
                $applicant = Applicant::create([
                    'names' => $row[4],
                    'government_id' => "$CISoli", 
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
    
                ]); 
               
                $Applicantdata2=Applicant::where('government_id', $row[5])
                ->whereNull('applicants.parent_applicant')->get();
                //dd($Applicantdata2[0]);
                       // insert Applicant
                        $CIConyu=trim($row[6]);
                       Applicant::create([
                        'names' => "$CIConyu",
                        'government_id' => trim($row[7]),
                        'parent_applicant' => $Applicantdata2[0]['id'],
                        'state_id' => '11',
                        'city_id' => $row[40],
                        'applicant_relationship' => 1
                    ]);
               



                //$descrip=(substr($row[25], 0, 200));
                ApplicantStatus::create([
                    'applicant_id' => $Applicantdata2[0]['id'],
                    'user_id' => Auth::user()->id,
                    'status_id' => $row[38],
                    'description' => $row[25],
                    //'created_at' => $this->transformDateTime($row[2]) //Date::excelToDateTimeObject($row[2])->format('Y-m-d'),
                    //'updated_at' => $timestamp1,
                    
                ]);
               echo 'Nuevo Registro CI.: '.$row[5];
               echo '<br/>';
                
                
            }else{
               // echo 'Ya existe en DB: '.$Applicantdata[0]['government_id'];
               // echo '<br/>';

             }
            }
                
        }
    
    }
}
