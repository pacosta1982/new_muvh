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
    public function collection()
    {

        return Applicant::/*selectRaw('applicants.id as id,
                    applicants.names as names,
                    applicants.last_names as last_names,applicants.
                    government_id as government_id,
                    cities.name as city_name,
                    (select description from applicant_contact_methods a where a.contact_method_id=1 and applicant_id = applicants.id ) as phone,
                    coalesce((select count(*) from applicants as beneficiaries where beneficiaries.parent_applicant = applicants.id ),0)::numeric as total_beneficiaries,
                    coalesce((select sum(beneficiaries.monthly_income) from applicants as beneficiaries
                    inner join applicant_relationships on beneficiaries.applicant_relationship = applicant_relationships.id
                    where beneficiaries.parent_applicant = applicants.id and compute_income = true ) + coalesce(applicants.monthly_income,0),0) as total_monthly_income
                    ')*/
            //->leftJoin('cities', 'applicants.city_id', '=', 'cities.id')
            whereIn('applicants.id', ApplicantStatus::where('status_id', '=', 3)->pluck('applicant_id')->toArray())
            ->with('city')
            ->whereNull('applicants.parent_applicant')
            ->whereNotNull('applicants.created_by')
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
            'Telefono',
            'Beneficiarios',
            'Ingreso Familiar',
            'Fecha de Inscripción',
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
            $applicant->city->name,
            $applicant->applicantGetCellphone ? $applicant->applicantGetCellphone->description:'',
            $applicant->beneficiaries->count()+1 ,
            intval($applicant->monthly_income) + 
            ($applicant->conyuge ? 
            intval($applicant->conyuge->monthly_income):
            intval($applicant->monthly_income)),
            $date->format('d/m/Y'),
            // (item.monthly_income ? parseInt(item.monthly_income)  : 0 ) + (item.conyuge ? parseInt(item.conyuge.monthly_income ? item.conyuge.monthly_income : 0) : 0)
        ];
    }
}
