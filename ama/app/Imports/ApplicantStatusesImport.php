<?php

namespace App\Imports;


use App\Models\Applicant;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

class ApplicantStatusesImport implements OnEachRow, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function onRow(Row $row)
    {
        $conexion = pg_connect("host=localhost dbname=newprodu user=postgres password=123");
        $restul = $this->verificarCi((trim($row['cins']) !='') ? trim($row['cins']) : NULL);
        if(count($restul)>0){ // si es o es porque no encontro similitud en db
                    $ID=$restul[0]['id'];
                    //$resulAppStatus=$this->buscaIDapplicant($ID);
                    //$estadoBD=$resulAppStatus[0]['status_id'];
                    //print_r($estadoBD);
                    $estadoEXCEL=$row['estado']!=''?$row['estado']:1;
                    //if($estadoBD!=$estadoEXCEL){

                        $created_at = Carbon::now();
                        $updated_at = Carbon::now();
                        $estado=$row['estado']!=''?$row['estado']:1;
                        $observaciones=$row['observaciones']!=''?$row['observaciones']:NULL;
                        $sql3="INSERT INTO applicant_statuses (applicant_id, user_id, status_id,  description, created_at, updated_at) values($ID,3, $estado, '$observaciones', '$created_at', '$updated_at')";
                        echo $sql3;
                        echo '<br>';
                        echo '<br>';
                        pg_query( $conexion, $sql3 );
                   

                   // }
        }
    }
        public function verificarCi($ci){
            $Applicantdata=Applicant::where('government_id', "$ci")
            ->whereNull('applicants.parent_applicant')->get();
            return $Applicantdata;
            
        }

}
