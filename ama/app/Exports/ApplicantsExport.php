<?php

namespace App\Exports;

use App\Models\Applicant;
use App\Models\ApplicantStatus;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class ApplicantsExport implements FromCollection, WithMapping, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    private $status;
    function __construct($status) {

        $this->status = $status;
    }
    public function collection()
    {
        $estados=Applicant::whereNull('applicants.parent_applicant')
    
        ->get();  
        $idApplicant=[];
    foreach ($estados as $value) {
    
        if($value->statuses->status_id==$this->status){
            $idApplicant[]= $value->statuses->applicant_id;
        }
    }
        return Applicant::
            whereIn('applicants.id', $idApplicant)
                
                    ->whereNull('applicants.parent_applicant')
                   ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nombres',
            'Apellidos',
            'Documento',
            'Ciudad',
            'Dirección',
            'Telefono',
            'Beneficiarios',
            'Ingreso Familiar',
            'Fecha de Inscripción',
            'ATC',
            'Cooperativa',
            'Estatdo',
            '80% Enviado CAC',
            '20% Enviado CAC',
            'Nro. Resolución',
        ];
    }

    /**
     * @param Applicant $applicant
     * @return array
     *
     */
    public function map($applicant): array
    {
        $date = Carbon::parse($applicant->created_at);
        return [
            $applicant->id,
            $applicant->names,
            $applicant->last_names,
            $applicant->government_id,
            $applicant->city ? $applicant->city->name:'',
            $applicant->address ? $applicant->address:'',
            $applicant->applicantGetCellphone ? $applicant->applicantGetCellphone->description:'',
            $applicant->beneficiaries->count()+1 ,
            intval($applicant->monthly_income) + 
            ($applicant->conyuge ? 
            intval($applicant->conyuge->monthly_income):
            intval($applicant->monthly_income)),
            $date->format('d/m/Y'),
            $applicant->construction ? $applicant->construction->name:'',
            $applicant->financial ? $applicant->financial->name:'',
            $applicant->statuses->status->name ? $applicant->statuses->status->name:'',
            $applicant->enviocac?Carbon::parse($applicant->enviocac->created_at)->format('d/m/Y'):'',//$applicant->insurance_policy ? $applicant->insurance_policy:'',
            $applicant->envio20cac?Carbon::parse($applicant->envio20cac->created_at)->format('d/m/Y'):'',//$applicant->insurance_policy ? $applicant->insurance_policy:'',
            $applicant->resolution_number?$applicant->resolution_number:'',
            // (item.monthly_income ? parseInt(item.monthly_income)  : 0 ) + (item.conyuge ? parseInt(item.conyuge.monthly_income ? item.conyuge.monthly_income : 0) : 0)
        ];
    }
}
