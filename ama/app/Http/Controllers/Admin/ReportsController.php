<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ApplicantsByResolution;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Report\IndexReport;
use App\Models\Applicant;
use Brackets\AdminListing\Facades\AdminListing;
use Maatwebsite\Excel\Facades\Excel;

class ReportsController extends Controller
{

    public function applicantsByResolutionExport($resolution_number)
    {
        return Excel::download(new ApplicantsByResolution($resolution_number), 'applicants.xlsx');
    }

    public function applicantsByResolution(IndexReport $request)
    {

        $data = $request->all();

        $resolution = $data['search'] ?? 0;

        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(Applicant::class)->processRequestAndGet(

            $request,

            ['id', 'file_number', 'admission_data', 'applicant_full_name', 'government_id', 'spouse_data', 'marital_status', 'total_monthly_income', 'construction_entity', 'financial_entity', 'centityname', 'fentityname', 'city_name', 'resolution_number'],
            ['resolution_number'],

            function ($query) use ($resolution){

                $query
                    ->selectRaw("ROW_NUMBER () OVER (ORDER BY applicants.id) as id,applicants.file_number as file_number,applicants.created_at as admission_data,
                    applicants.names||' '||applicants.last_names as applicant_full_name, applicants.government_id as government_id,
                    (select b.names||' '||b.last_names||'-'||b.government_id from applicants b where b.parent_applicant = applicants.id and b.applicant_relationship = 1 ) as spouse_data, applicants.marital_status as marital_status,
                    coalesce(coalesce((select sum(beneficiaries.monthly_income) from applicants as beneficiaries
                    inner join applicant_relationships on beneficiaries.applicant_relationship = applicant_relationships.id
                    where beneficiaries.parent_applicant = applicants.id and compute_income = true ),0) + coalesce(applicants.monthly_income,0),0) as total_monthly_income,
                    construction_entity, financial_entity, construction_entities.name as centityname, financial_entities.name as fentityname, cities.name as city_name, applicants.resolution_number
                    ")
                    ->leftJoin('cities', 'applicants.city_id', '=', 'cities.id')
                    ->leftJoin('construction_entities', 'applicants.construction_entity', '=', 'construction_entities.id')
                    ->leftJoin('financial_entities', 'applicants.financial_entity', '=', 'financial_entities.id')
                    ->whereNull('applicants.parent_applicant')->where('resolution_number','=', $resolution);

            }

        );

        if ($request->ajax()) {
            return ['data' => $data, 'resolution' => $resolution];
        }

        return view('admin.report.index', ['data' => $data, 'resolution' => $resolution]);

    }

}
