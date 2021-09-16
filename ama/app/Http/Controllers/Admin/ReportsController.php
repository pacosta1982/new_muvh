<?php

namespace App\Http\Controllers\Admin;

use DB;
use App\Exports\ApplicantsByResolution;
use App\Exports\ApplicantsByResolutionSocial;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Report\IndexReport;
use App\Http\Requests\Admin\Report\SocialReport;
use App\Http\Requests\Admin\Report\CoopReport;
use App\Models\Applicant;
use App\Models\FinancialEntity;
use App\Models\Status;
use App\Models\ApplicantStatus;
use App\Models\ConstructionEntity;
use Brackets\AdminListing\Facades\AdminListing;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Charts\AmaChart;
use App\Charts\AmaChartStatus;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\Admin\Applicant\IndexApplicant;



class ReportsController extends Controller
{

    public function applicantsByResolutionExport($resolution_number)
    {
        return Excel::download(new ApplicantsByResolution($resolution_number), 'applicants.xlsx');
    }
    public function applicantsByResolutionSocialExport($dateto, $datefrom, $status)
    {
        return Excel::download(new ApplicantsByResolutionSocial($dateto, $datefrom, $status), date("Ymd") . '_report_social.xlsx');
    }
    public function applicantsCoopStatusExport($dateto, $datefrom, $dispatched)
    {
        return Excel::download(new applicantsCoopStatusExport($dateto, $datefrom, $dispatched), date("Ymd") . '_report_social.xlsx');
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

            function ($query) use ($resolution) {

                $query
                    ->selectRaw("ROW_NUMBER () OVER (ORDER BY applicants.id) as id, applicants.id as applicantsid, applicants.file_number as file_number,applicants.created_at as admission_data,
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
                    ->whereNull('applicants.parent_applicant')->where('resolution_number', '=', $resolution);
            }

        );

        if ($request->ajax()) {
            return ['data' => $data, 'resolution' => $resolution];
        }


        return view('admin.report.index', ['data' => $data, 'resolution' => $resolution]);
    }
    public function applicantsByCoop(CoopReport $request)
    {

        $data = $request->all();

        $codCoop = $data['coop'] ?? 0;
        $coops = FinancialEntity::all(); // coop report
        //print_r($coops->name);
        $labels = FinancialEntity::all()->pluck('name'); // coop label chart

        $statisticsCoop = Applicant::groupBy('financial_entities.name', 'applicants.financial_entity')
            ->selectRaw('COUNT(applicant_statuses.status_id) sum, financial_entities."name"')
            ->leftJoin('applicant_statuses', 'applicant_statuses.applicant_id', '=', 'applicants.id')
            ->leftJoin('financial_entities', 'financial_entities.id', '=', 'applicants.financial_entity')
            ->leftJoin('statuses', 'statuses.id', '=', 'applicant_statuses.status_id')
            ->pluck('sum', 'financial_entities.name');
        $statisticsCoop2 = Applicant::groupBy('financial_entities.name', 'applicants.financial_entity')
            ->selectRaw('COUNT(applicant_statuses.status_id) sum, financial_entities."name"')
            ->leftJoin('applicant_statuses', 'applicant_statuses.applicant_id', '=', 'applicants.id')
            ->leftJoin('financial_entities', 'financial_entities.id', '=', 'applicants.financial_entity')
            ->leftJoin('statuses', 'statuses.id', '=', 'applicant_statuses.status_id')
            //->where('applicant_statuses.status_id','=',14)
            ->pluck('sum', 'financial_entities.name');

        /*
       $CoopDesc = Applicant::FinaStatus(14, 2)->get();
        return $CoopDesc;
       select COUNT(applicant_statuses.status_id) aprobadoLuque, financial_entities."name"
									from applicants
								LEFT JOIN applicant_statuses on applicant_statuses.applicant_id=applicants.id
								LEFT JOIN financial_entities on financial_entities.id = applicants.financial_entity
								LEFT JOIN statuses on statuses.id=applicant_statuses.status_id
						WHERE
						applicant_statuses.status_id=14

									--and applicant_statuses.applicant_id in(select applicants.id from applicants WHERE applicants.financial_entity=2)
GROUP BY financial_entities."name", applicants.financial_entity

       */

        $chart = new AmaChart;
        $chart->labels($statisticsCoop->keys());
        for ($i = 0; $i <= count($statisticsCoop); $i++) {
            $coloursOne[] = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
        }
        $chart->dataset('Solicitantes por Cooperativa', 'line', $statisticsCoop->values())
            ->backgroundColor('#0ABDF9');
        $chart->dataset('Descalificados por Cooperativa', 'line', $statisticsCoop2->values())
            ->backgroundColor('#28730E');

        //Status data
        $statusData = Status::selectRaw('distinct (statuses.name),
       (select COUNT(applicant_statuses.status_id) from applicant_statuses where applicant_statuses.status_id = statuses.id) as sum')
            ->leftJoin('applicant_statuses', 'applicant_statuses.status_id', '=', 'statuses.id')->pluck('sum', 'statuses.name');

        //return $statusData;

        $statusChart = new AmaChartStatus;
        $statusChart->labels($statusData->keys());
        for ($i = 0; $i <= count($statusData); $i++) {
            $colours2[] = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
        }
        $statusChart->dataset('Solicitantes por Cooperativa', 'pie', $statusData->values())
            ->backgroundColor($colours2);

        //ATC count
        $atcCount = ConstructionEntity::groupBy('construction_entities.name')
            ->selectRaw('construction_entities.name, COUNT(*) as total')
            ->leftJoin('applicants', 'applicants.construction_entity', '=', 'construction_entities.id')->pluck('total', 'construction_entities.name');

        $atcCountChart = new AmaChartStatus;
        $atcCountChart->labels($atcCount->keys());
        for ($i = 0; $i <= count($atcCount); $i++) {
            $colours[] = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
        }
        $atcCountChart->dataset('Atc Asignados', 'bar', $atcCount->values())
            ->backgroundColor($colours);
        //return $atcCount;
        $data = AdminListing::create(Applicant::class)->processRequestAndGet(
            $request,

            ['id', 'file_number', 'admission_data', 'applicant_full_name', 'government_id', 'spouse_data', 'marital_status', 'total_monthly_income', 'construction_entity', 'financial_entity', 'centityname', 'fentityname', 'city_name', 'resolution_number'],
            ['resolution_number'],
            function ($query) use ($codCoop) {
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
                    ->whereNull('applicants.parent_applicant')
                    ->where('financial_entity', '=', $codCoop);
            }
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data, 'codCoop' => $codCoop,  'coops' => json_decode($coops)];
        }

        return view('admin.report.coop-report', ['data' => $data, 'codCoop' => $codCoop, 'chart' => $chart, 'statusChart' => $statusChart, 'atcCountChart' => $atcCountChart, 'labels' => $labels, 'coops' => json_decode($coops)]);
    }
    public function applicantsByResolutionSocial(SocialReport $request, Status $Status)
    {

        $data1 = $request->all();
        //return $data1;
        if ($request->ajax()) {
            return $request;
        }

        //$resolution = $data['search'] ?? 0;
        $date_start = $data1['date_start'] ?? date('Y-m') . '-01';
        $date_end = $data1['date_end'] ?? date('Y-m-d');
        $status = $data1['status'] ?? 0;
        $txtci = $data1['txtci'] ?? 0;
       

     
        $statuName = Status::all();
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(Applicant::class)
        ->processRequestAndGet(
            $request,

            ['id', 'file_number', 'neighborhood', 'address', 'names','last_names', 'government_id',  'marital_status', 'construction_entity', 'financial_entity',   'resolution_number', 'created_at'],
            ['government_id'],

            function ($query) use ($date_start, $date_end, $status, $txtci) {
                $start = Carbon::parse($date_start);
                $end = Carbon::parse($date_end);
                //return Applicant::
                /*$query
                    ->selectRaw("ROW_NUMBER () OVER (ORDER BY applicants.id) as id,applicants.file_number as file_number,applicants.created_at as admission_data,
                    applicants.names||' '||applicants.last_names as applicant_full_name, applicants.government_id as government_id,
                    (select b.names||' '||b.last_names||'-'||b.government_id from applicants b where b.parent_applicant = applicants.id and b.applicant_relationship = 1 ) as spouse_data, applicants.marital_status as marital_status,
                    applicants.address as address,
                    applicants.neighborhood as neighborhood,

                    (select ap.description from applicant_statuses ap where ap.applicant_id= applicants.id and  ap.status_id=1 ) as description,
                    coalesce((select sum(beneficiaries.monthly_income) from applicants as beneficiaries
                    inner join applicant_relationships on beneficiaries.applicant_relationship = applicant_relationships.id
                    where beneficiaries.parent_applicant = applicants.id and compute_income = true ) + coalesce(applicants.monthly_income,0),0) as total_monthly_income,
                    construction_entity, financial_entity, construction_entities.name as centityname, 
                    financial_entities.name as fentityname, cities.name as city_name, applicants.resolution_number
                    ")
                    ->leftJoin('cities', 'applicants.city_id', '=', 'cities.id')
                    ->leftJoin('construction_entities', 'applicants.construction_entity', '=', 'construction_entities.id')
                    ->leftJoin('financial_entities', 'applicants.financial_entity', '=', 'financial_entities.id')*/
                    if($txtci !='0' || $txtci!=0){
                        $strtxtci = str_replace(".", "", $txtci);
                        $query->where('government_id','=', $strtxtci);
                       
                    }else{

                 
                    $query->whereNull('applicants.parent_applicant');
                    if($status!=0){
                        $query->whereIn('applicants.id', ApplicantStatus::where('status_id', '=', $status)->pluck('applicant_id')->toArray());

                    }
                    
                    $query->with('applicantGetCellphone','city');
                    $query->whereBetween('applicants.created_at', [$date_start . ' 00:00:00',  $date_end. ' 23:59:59']);
                    // $query->whereBetween('applicants.created_at', [$start->format('Y-m-d') . ' 00:00:00', $end->format('Y-m-d') . ' 23:59:59']);
                    $query->get();
                }
            }

        );
        //return $data;

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data, 'date_start' => $date_start, 'date_end' => $date_end, 'statusName' => $statuName, 'statusCod'=>$status];
        }

      /*   if ($request->ajax()) {
            //return $request->all();
            return ['data' => $data, 'dateto' => $dateto, 'datefrom' => $datefrom];
        } */

        return view('admin.report.social', ['data' => $data, 'date_start' => $date_start, 'date_end' => $date_end, 'statusName' => $statuName, 'statusCod'=>$status]);
    }
    
    public function searchci($government_id)
    {
        return $request->all();
    $data = AdminListing::create(Applicant::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'names',  'last_names', 'government_id', 'city_id', 'monthly_income', 'construction_entity', 'financial_entity', 'created_at'],

            // set columns to searchIn
            ['id', 'names', 'last_names', 'government_id', 'city_id'],
            function ($query) use ($government_id) {

                $query->where('government_id', $government_id);
                $query->whereNull('applicants.parent_applicant');
            }
        );
return $data;
        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.applicant.social', ['data' => $data]);
    }
    public function applicantsCoopStatus(SocialReport $request)
    {

        $data = $request->all();
        // return date('Y-m-d');
        if ($request->ajax()) {
            return $request;
        }
        //return $request;

        //$resolution = $data['search'] ?? 0;
        $dateto = $data['date_to'] ?? date('Y-m') . '-01';
        $datefrom = $data['date_from'] ?? date('Y-m-d');
        $send = $request->dispatched ?? '';
        $entity = Auth::user()->construction_entity;
        $typeReport = $data['type_report'];


        $financialEntity = Auth::user()->financial_entity;
        //$date_from = $data['date_from'] ?? '';
        //if()
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(Applicant::class)->processRequestAndGet(

            $request,

            ['id', 'file_number', 'admission_data', 'applicant_full_name', 'government_id', 'spouse_data', 'marital_status', 'total_monthly_income', 'construction_entity', 'financial_entity', 'centityname', 'fentityname', 'city_name', 'resolution_number'],
            ['resolution_number'],

            function ($query) use ($dateto, $datefrom, $send, $financialEntity, $typeReport, $entity) {
                $start = Carbon::parse($dateto);
                $end = Carbon::parse($datefrom);
                $query
                    ->selectRaw("ROW_NUMBER () OVER (ORDER BY applicants.id) as id,
                    applicants.id as applicantsid,
                    applicants.file_number as file_number,
                    applicants.created_at as admission_data,
                    applicants.names||' '||applicants.last_names as applicant_full_name,
                    applicants.government_id as government_id,
                    (select b.names||' '||b.last_names||'-'||b.government_id from applicants b where b.parent_applicant = applicants.id and b.applicant_relationship = 1 ) as spouse_data,
                    applicants.marital_status as marital_status,
                    applicants.address as address,
                    applicants.neighborhood as neighborhood,
                    -- applicants.financial_entity_eval as dispatched,
                    (CASE
                    WHEN financial_entity_eval = true THEN 'Enviado'
                    WHEN financial_entity_eval = false THEN 'Pendiente'
                    END ) as dispatched,
                    -- applicants.financial_entity_eval as dispatched,
                    (CASE
                    WHEN construction_entity_eval = true THEN 'Enviado'
                    WHEN construction_entity_eval = false THEN 'Pendiente'
                    END ) as dispatched2,
                    (select ap.description from applicant_statuses ap where ap.applicant_id= applicants.id and  ap.status_id=1 ) as description,
                    coalesce((select sum(beneficiaries.monthly_income) from applicants as beneficiaries
                    inner join applicant_relationships on beneficiaries.applicant_relationship = applicant_relationships.id
                    where beneficiaries.parent_applicant = applicants.id and compute_income = true ) + coalesce(applicants.monthly_income,0),0) as total_monthly_income,
                    construction_entity,
                    financial_entity,
                    construction_entities.name as centityname,
                    financial_entities.name as fentityname,
                    cities.name as city_name,
                    applicants.resolution_number
                    ")
                    ->leftJoin('cities', 'applicants.city_id', '=', 'cities.id')
                    ->leftJoin('construction_entities', 'applicants.construction_entity', '=', 'construction_entities.id')
                    ->leftJoin('financial_entities', 'applicants.financial_entity', '=', 'financial_entities.id');
                //->whereNull('applicants.parent_applicant');



                if ($typeReport == 'coop') {
                    $query
                        ->where('applicants.financial_entity', '=', $financialEntity);
                    if ($send) {
                        $query->where('applicants.financial_entity_eval', $send);
                    }
                }
                if ($typeReport == 'atc') {
                    $query
                        ->where('applicants.construction_entity', '=', $entity)
                        ->whereNotNull('applicants.file_number')
                        ->whereNotNull('applicants.resolution_number');
                    if ($send) {
                        $query->where('applicants.construction_entity_eval', $send);
                    }
                }

                if (isset($data['date_to'])) {
                    $query->whereBetween('applicants.created_at', [$dateto . ' 00:00:00', $datefrom . ' 23:59:59']);
                } else {
                    $query->whereBetween('applicants.created_at', [$start->format('Y-m-d') . ' 00:00:00', $end->format('Y-m-d') . ' 23:59:59']);
                }
            }

        );

        if ($request->ajax()) {
            //return $request->all();
            return ['data' => $data, 'date_to' => $dateto, 'date_from' => $datefrom];
        }


        return view('admin.report.coop-status', ['data' => $data, 'date_to' => Carbon::parse($dateto)->format('d-m-Y'), 'date_from' => Carbon::parse($datefrom)->format('d-m-Y')]);
    }
}
