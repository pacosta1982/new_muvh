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
    private function transformDateTime(string $value, string $format = 'Y-m-d')
    {
        try {
            //$var = preg_split("#/#", $value);
            return Carbon::instance(Date::excelToDateTimeObject($value))->format($format);
        } catch (ErrorException $e) {
            return Carbon::createFromFormat($format, $value);
        }
    }

    protected function formatDateExcel($date)
    { if (gettype($date) === 'double') 
        { 
            $birthday = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($date); return $birthday->format('n/j/Y'); 
        } 
        return $date; 
    }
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
                $test = Date::excelToDateTimeObject($row[2])->format('Y-m-d');
                //dd($test);
                // insert Applicant                
                $applicant = Applicant::create([
                    'names' => ($row[4] !== NULL) ? $row[4] : NULL,
                    'government_id' => ($row[5] !== NULL) ? $row[5] : NULL, 
                    'state_id' => intval(11),
                    'financial_entity_eval' => ($row[41] !== NULL) ? true: false,
                    'city_id' => intval(($row[40] !== NULL) ? $row[40] : NULL),
                    'financial_entity' => intval(($row[39] !== NULL) ? $row[39] : NULL),
                    'construction_entity' => intval(($row[41] !== NULL) ? $row[41] : NULL),
                    'address' => ($row[10] !== NULL) ? $row[10] : NULL,
                    'neighborhood' => ($row[11] !== NULL) ? $row[11] : NULL,
                    'resolution_number' => ($row[26] !== NULL) ? $row[26] : NULL,
                    'file_number' => ($row[20] !== NULL) ? $row[20] : NULL,
                    'origin' => ($row[42] !== NULL) ? $row[42] : NULL//,
                    //'date_register' => ($row[2] !== NULL) ? $row[2] : NULL
                ]);

             

                if ($row[7] !== NULL){
                //dd($Applicantdata2[0]);
                       // insert Applicant
                       
                       $createConyugue= Applicant::create([
                        'names' => ($row[6] !== NULL) ? $row[6] : NULL ,
                        'government_id' => ($row[7] !== NULL) ? $row[7] : NULL,
                        'parent_applicant' => intval($applicant->id),
                        'state_id' => 11,
                        'city_id' => ($row[40] !== NULL) ? $row[40] : NULL,
                        'applicant_relationship' => 1
                    ]);
                }


/*                 $Applicantdata=Applicant::where('government_id', $row[5])->whereNull('created_by')->get();

                print_r($Applicantdata);
                exit; */
                //$descrip=(substr($row[25], 0, 200));
               $createAppStatus= ApplicantStatus::create([
                    'applicant_id' => $applicant->id,
                    'user_id' => Auth::user()->id,
                    'status_id' => ($row[38] !== NULL) ? $row[38] : NULL,
                    'description' => ($row[25] !== NULL) ? $row[25] : NULL,
                    //'created_at' => $row[2] //Date::excelToDateTimeObject($row[2])->format('Y-m-d'),
                    //'updated_at' => $timestamp1,
                    
                ]);
               echo 'Nuevo Registro CI.: '.$row[5];
               echo '<br/>';
               echo 'Registro:'.$applicant->id;
               echo "<hr/>";
               
                
            }else{
               // echo 'Ya existe en DB: '.$Applicantdata[0]['government_id'];
               // echo '<br/>';

             }
            }
                
        }
    
    }
}
