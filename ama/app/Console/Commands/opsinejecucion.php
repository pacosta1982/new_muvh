<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Applicant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class opsinejecucion extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'op:ej';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Postulantes con Ordenes de pagos y sin ser Ejecutadas';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $applicants = [];
         $result=Applicant::whereNull('applicants.parent_applicant')->get();
         $idApplicant=[];
         foreach ($result as $value) {
         
             if($value->statuses->status_id==41){
                 $idApplicant[]= $value->statuses->applicant_id;
             }
         }
         $result=Applicant::whereNull('applicants.parent_applicant')
         ->whereIn('applicants.id', $idApplicant)
         ->get();
    
         foreach ($result as $value) {

            $fecha1 = date_create();
            
            $fecha2 = date_create(Carbon::parse($value->enviocac->created_at)->format('Y-m-d') );
            $dias = date_diff($fecha1, $fecha2)->format('%R%a');
            //Storage::append("archivo.txt", $dias); 
      

                if ($dias <= 60 ) {
                    $polizas[] = [
                        'id' => $value->id,
                        'ci' => $value->applicant->government_id,
                        'titular' => $value->applicant->names." ".$value->applicant->last_names,
                        'poliza' => $value['nro_poliza'],
                        'concepto' => $value['concepto'],
                        'vencimiento' => $value['fecha_vencimiento'],
                        'dias' => $value['dias'],
                    ];
                }
            }
    }
}
