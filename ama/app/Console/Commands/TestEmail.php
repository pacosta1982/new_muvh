<?php

namespace App\Console\Commands;

use App\Models\InsurancePolicy;
use App\Mail\ExpirationNotify;
use App\Mail\EmailStatus;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;


class TestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:email';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envio de correo electronico con alertas';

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

        $polizas = [];
        $result = InsurancePolicy::where('culminado','!=', true)
                ->get();


        foreach ($result as $key => $value) {
            $fecha1 = date_create();
            $fecha2 = date_create($value['fecha_vencimiento']);
            $dias = date_diff($fecha1, $fecha2)->format('%R%a');
            //Storage::append("archivo.txt", $dias);

            if ($dias <= 60 ) {
                $polizas[] = [
                    'id' => $value->id,
                    'ci' => $value->applicant->government_id,
                    'titular' => $value->applicant->names." ".$value->applicant->last_names,
                    'poliza' => $value['nro_poliza'],
                    'atc'=> $value->applicant->construction->name,
                    'coop'=> $value->applicant->financial->name,
                    'concepto' => $value['concepto'],
                    'vencimiento' => $value['fecha_vencimiento'],
                    'dias' => $value['dias'],
                ];
            }
        }

        $objDemo = new \stdClass();
        //$objDemo->name = 'TEST';
        $objDemo->polizas = $polizas;
        $objDemo->sender = 'Equipo AMA';
        //$objDemo->obs = 'TEST';
        $objDemo->receiver = 'SANDRA';
        Mail::to('fcardozo@muvh.gov.py')->send(new ExpirationNotify($objDemo));
        sleep(10);
        Mail::to('emaciel@muvh.gov.py')->send(new ExpirationNotify($objDemo));
        sleep(10);
        Mail::to('eledezma@muvh.gov.py')->send(new ExpirationNotify($objDemo));
        sleep(10);
        Mail::to('saruiz@muvh.gov.py')->send(new ExpirationNotify($objDemo));
        sleep(10);
        Mail::to('mpaez@muvh.gov.py')->send(new ExpirationNotify($objDemo));

    }
}
