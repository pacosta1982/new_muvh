<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ApplicantsExport;
use App\Library\ValidateDocuments;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Applicant\BulkDestroyApplicant;
use App\Http\Requests\Admin\Applicant\DestroyApplicant;
use App\Http\Requests\Admin\Applicant\IndexApplicant;
use App\Http\Requests\Admin\Applicant\IndexBeneficiary;
use App\Http\Requests\Admin\Applicant\StoreApplicant;
use App\Http\Requests\Admin\Applicant\StoreBeneficiary;
use App\Http\Requests\Admin\Applicant\UpdateBeneficiary;
use App\Http\Requests\Admin\Applicant\UpdateApplicant;
use App\Http\Requests\Admin\ApplicantDocument\IndexApplicantDocument;
use App\Http\Requests\Admin\ApplicantDocument\StoreApplicantDocument;
use App\Http\Requests\Admin\ApplicantDocument\UpdateApplicantDocument;
use App\Models\Applicant;
use App\Models\ApplicantAnswer;
use App\Models\ApplicantContactMethod;
use App\Models\ApplicantDisability;
use App\Models\ApplicantDisease;
use App\Models\ApplicantDocument;
use App\Models\ApplicantQuestionnaire;
use App\Models\ApplicantRelationship;
use App\Models\ApplicantStatus;
use App\Models\City;
use App\Models\ConstructionEntity;
use App\Models\ContactMethod;
use App\Models\Disability;
use App\Models\Disease;
use App\Models\DocumentType;
use App\Models\EducationLevel;
use App\Models\QuestionnaireTemplate;
use App\Models\QuestionnaireTemplateQuestion;
use Brackets\AdminListing\Facades\AdminListing;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;
use Maatwebsite\Excel\Facades\Excel;


class ApplicantsController extends Controller
{

    /* Applicants */

    public function index(IndexApplicant $request)
    {

        $financialEntity = Auth::user()->financial_entity;
        $constructionEntity = Auth::user()->construction_entity;

        $roles = Auth::user()->getRoleNames();

        $data = AdminListing::create(Applicant::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'names', 'last_names', 'government_id', 'city_name', 'total_beneficiaries', 'total_monthly_income', 'construction_entity', 'financial_entity', 'centityname', 'fentityname'],

            // set columns to searchIn
            ['id', 'names', 'last_names', 'government_id', 'cities.name', 'construction_entities.name', 'financial_entities.name' ],
            function ($query) use ($financialEntity, $constructionEntity, $roles){

                $query
                    ->selectRaw('applicants.id as id,applicants.names as names,applicants.last_names as last_names,applicants.government_id as government_id,cities.name as city_name,
                    (select count(*) from applicants as beneficiaries where beneficiaries.parent_applicant = applicants.id ) as total_beneficiaries,
                    coalesce(coalesce((select sum(beneficiaries.monthly_income) from applicants as beneficiaries
                    inner join applicant_relationships on beneficiaries.applicant_relationship = applicant_relationships.id
                    where beneficiaries.parent_applicant = applicants.id and compute_income = true ),0) + coalesce(applicants.monthly_income,0),0) as total_monthly_income,
                    construction_entity, financial_entity, construction_entities.name as centityname, financial_entities.name as fentityname
                    ')
                    ->leftJoin('cities', 'applicants.city_id', '=', 'cities.id')
                    ->leftJoin('construction_entities', 'applicants.construction_entity', '=', 'construction_entities.id')
                    ->leftJoin('financial_entities', 'applicants.financial_entity', '=', 'financial_entities.id')
                    ->whereNull('applicants.parent_applicant')
                    ->with('financial','construction');

                    if(isset($constructionEntity)){
                        $query
                            ->where('applicants.construction_entity','=', $constructionEntity)
                            ->where('applicants.construction_entity_eval',0);
                    }

                    if(isset($financialEntity)){
                        $query
                            ->where('applicants.financial_entity','=', $financialEntity)
                            ->where('applicants.financial_entity_eval',0);
                    }

                    if(!isset($financialEntity) && !isset($constructionEntity)){
                        $query
                            ->where('applicants.financial_entity_eval',1);
                    }

            }
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.applicant.index', ['data' => $data]);
    }

    public function processed(IndexApplicant $request)
    {

        $financialEntity = Auth::user()->financial_entity;
        $constructionEntity = Auth::user()->construction_entity;

        $roles = Auth::user()->getRoleNames();

        $data = AdminListing::create(Applicant::class)->processRequestAndGet(
        // pass the request with params
            $request,

            // set columns to query
            ['id', 'names', 'last_names', 'government_id', 'city_name', 'total_beneficiaries', 'total_monthly_income', 'construction_entity', 'financial_entity', 'centityname', 'fentityname'],

            // set columns to searchIn
            ['id', 'names', 'last_names', 'government_id', 'cities.name', 'construction_entities.name', 'financial_entities.name' ],
            function ($query) use ($financialEntity, $constructionEntity, $roles){

                $query
                    ->selectRaw('applicants.id as id,applicants.names as names,applicants.last_names as last_names,applicants.government_id as government_id,cities.name as city_name,
                    (select count(*) from applicants as beneficiaries where beneficiaries.parent_applicant = applicants.id ) as total_beneficiaries,
                    coalesce(coalesce((select sum(beneficiaries.monthly_income) from applicants as beneficiaries
                    inner join applicant_relationships on beneficiaries.applicant_relationship = applicant_relationships.id
                    where beneficiaries.parent_applicant = applicants.id and compute_income = true ),0) + coalesce(applicants.monthly_income,0),0) as total_monthly_income,
                    construction_entity, financial_entity, construction_entities.name as centityname, financial_entities.name as fentityname
                    ')
                    ->leftJoin('cities', 'applicants.city_id', '=', 'cities.id')
                    ->leftJoin('construction_entities', 'applicants.construction_entity', '=', 'construction_entities.id')
                    ->leftJoin('financial_entities', 'applicants.financial_entity', '=', 'financial_entities.id')
                    ->whereNull('applicants.parent_applicant')
                    ->with('financial','construction');

                if(isset($constructionEntity)){
                    $query
                        ->where('applicants.construction_entity','=', $constructionEntity);
                }

                if(isset($financialEntity)){
                    $query
                        ->where('applicants.financial_entity','=', $financialEntity);
                }

            }
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.applicant.index', ['data' => $data]);
    }

    public function export(){
        return Excel::download(new ApplicantsExport, 'applicants.xlsx');
    }

    public function create(Request $request)
    {

        $this->authorize('admin.applicant.create');

        $cities = City::all();
        $educationlevels = EducationLevel::all();
        $diseases = Disease::all();
        $disabilities = Disability::all();
        $contactmethods= ContactMethod::all();

        return view('admin.applicant.create', compact( 'cities', 'educationlevels', 'diseases', 'disabilities', 'contactmethods'));

    }

    public function store(StoreApplicant $request)
    {

        // Sanitize input
        $sanitized = $request->getSanitized();

        $sanitized['city_id'] = $request->getCityId();
        $sanitized['education_level'] = $request->getEducationLevelId();
        $sanitized['financial_entity'] = Auth::user()->financial_entity;

        $diseases = $sanitized['diseasecomponents'];
        $disabilities = $sanitized['disabilitycomponents'];
        $contactmethods = $sanitized['contactcomponents'];

        // Store the Applicant
        $applicant = Applicant::create($sanitized);

        if($applicant)
        {
            try{


                foreach($diseases as $disease){
                    if(!is_null($disease['id'])){
                        ApplicantDisease::create(['applicant_id' => $applicant->id, 'disease_id' => $disease['id']['id']]);
                    }
                }

                foreach($disabilities as $disability){
                    if(!is_null($disability['id'])){
                        ApplicantDisability::create(['applicant_id' => $applicant->id, 'disability_id' => $disability['id']['id']]);
                    }
                }

                foreach($contactmethods as $contactmethod){
                    if(!is_null($contactmethod['id']) && !is_null($contactmethod['description']) && strlen($contactmethod['description'])>0){
                        ApplicantContactMethod::create(['applicant_id' => $applicant->id, 'contact_method_id' => $contactmethod['id']['id'], 'description' => $contactmethod['description']]);
                    }
                }
            }catch (\Exception $exception){
                dd($exception->getMessage());
            }

            ApplicantStatus::create([
                'applicant_id' => $applicant->id,
                'user_id' => Auth::user()->id,
                'status_id' => 1
            ]);
        }

        if ($request->ajax()) {
            return ['redirect' => url('admin/applicants/'.$applicant->id.'/edit#benficiarios'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/applicants');
    }

    public function edit(Applicant $applicant, Request $request)
    {

        $this->authorize('admin.applicant.edit', $applicant);

        $cities = City::all();
        $educationlevels = EducationLevel::all();
        $diseases = Disease::all();
        $disabilities = Disability::all();
        $contactmethods= ContactMethod::all();
        $atcs = ConstructionEntity::all();

        $aux = [];
        foreach ($applicant->applicantDiseases as $key => $disease){
            $aux[$key]['id'] = $disease->disease->toArray();
        }
        $saveddiseases = $aux;

        $aux = [];
        foreach ($applicant->applicantDisabilities as $key => $disability){
            $aux[$key]['id'] = $disability->disability->toArray();
        }
        $saveddisabilities = $aux;

        $aux = [];
        foreach ($applicant->applicantContactMethods as $key => $method){
            $aux[$key]['id'] = $method->contactMethod->toArray();
            $aux[$key]['description'] = $method->toArray()['description'];
        }
        $savedcontactmethods = $aux;

        $questionnaireID = 1;
        $questions = QuestionnaireTemplate::where('id',$questionnaireID)->with('questionnaireTemplateQuestions')->get();
        $answers = collect([]);
        if($questions->count()>0){
            $answers = ApplicantAnswer::where('applicant_id',$applicant->id)->where('questionnaire_template_id',$questionnaireID)->get();
        }

        $questionnaireID = 2;
        $questions2 = QuestionnaireTemplate::where('id',$questionnaireID)->with('questionnaireTemplateQuestions')->get();
        $answers2 = collect([]);
        if($questions2->count()>0){
            $answers2 = ApplicantAnswer::where('applicant_id',$applicant->id)->where('questionnaire_template_id',$questionnaireID)->get();
        }

        $applicantID=$applicant->id;
        $documentType='S';

        $socialDocuments = AdminListing::create(ApplicantDocument::class)->processRequestAndGet(
            $request,
            ['applicant_documents.id', 'document_types.name', 'received_at'],
            ['applicant_documents.id', 'document_types.name'],
            function ($query) use ($applicantID,$documentType){
                $query
                    ->leftJoin('document_types', 'document_types.id', '=', 'applicant_documents.document_id')
                    ->where('applicant_documents.applicant_id', '=', $applicantID)
                    ->where('document_types.type','=',$documentType);
            }
        );

        $documentType='F';

        $finDocuments = AdminListing::create(ApplicantDocument::class)->processRequestAndGet(
            $request,
            ['applicant_documents.id', 'document_types.name', 'received_at'],
            ['applicant_documents.id', 'document_types.name'],
            function ($query) use ($applicantID,$documentType){
                $query
                    ->leftJoin('document_types', 'document_types.id', '=', 'applicant_documents.document_id')
                    ->where('applicant_documents.applicant_id', '=', $applicantID)
                    ->where('document_types.type','=',$documentType);
            }
        );

        $documentType='T';

        $techDocuments = AdminListing::create(ApplicantDocument::class)->processRequestAndGet(
            $request,
            ['applicant_documents.id', 'document_types.name', 'received_at'],
            ['applicant_documents.id', 'document_types.name'],
            function ($query) use ($applicantID,$documentType){
                $query
                    ->leftJoin('document_types', 'document_types.id', '=', 'applicant_documents.document_id')
                    ->where('applicant_documents.applicant_id', '=', $applicantID)
                    ->where('document_types.type','=',$documentType);
            }
        );

        // create and AdminListing instance for a specific model and
        $beneficiaries = AdminListing::create(Applicant::class)->processRequestAndGet(
        // pass the request with params
            $request,
            // set columns to query
            ['applicants.id', 'names', 'last_names', 'government_id', 'monthly_income', 'applicant_relationship'],
            // set columns to searchIn
            ['applicants.id', 'names', 'last_names', 'government_id', 'applicant_relationships.name'],
            function ($query) use ($applicantID){
                $query
                    ->leftJoin('applicant_relationships','applicant_relationship','=','applicant_relationships.id')
                    ->where('parent_applicant','=',$applicantID);
            }
        );

        return view('admin.applicant.edit', [
            'applicant' => $applicant,
            'educationlevels' => $educationlevels,
            'diseases' => $diseases,
            'disabilities' => $disabilities,
            'contactmethods' => $contactmethods,
            'cities' => $cities,
            'atcs' => $atcs,
            'saveddiseases' => json_encode($saveddiseases),
            'saveddisabilities' => json_encode($saveddisabilities),
            'savedcontactmethods' => json_encode($savedcontactmethods),
            'questions' => $questions,
            'answers' => $answers,
            'questions2' => $questions2,
            'answers2' => $answers2,
            'socialDocuments' => $socialDocuments,
            'finDocuments' => $finDocuments,
            'techDocuments' => $techDocuments,
            'beneficiaries' => $beneficiaries,
        ]);
    }

    public function update(UpdateApplicant $request, Applicant $applicant)
    {

        $sanitized = $request->getSanitized();

        $sanitized['city_id'] = $request->getCityId();
        $sanitized['education_level'] = $request->getEducationLevelId();

        $diseases = $sanitized['diseasecomponents'];
        $disabilities = $sanitized['disabilitycomponents'];
        $contactmethods = $sanitized['contactcomponents'];

        ApplicantDisease::where('applicant_id', $applicant->id)->delete();
        ApplicantDisability::where('applicant_id', $applicant->id)->delete();
        ApplicantContactMethod::where('applicant_id', $applicant->id)->delete();

        // Update changed values Applicant
        if($applicant->update($sanitized)){
            foreach($diseases as $disease){
                if(!is_null($disease['id'])){
                    ApplicantDisease::create(['applicant_id' => $applicant->id, 'disease_id' => $disease['id']['id']]);
                }
            }

            foreach($disabilities as $disability){
                if(!is_null($disability['id'])){
                    ApplicantDisability::create(['applicant_id' => $applicant->id, 'disability_id' => $disability['id']['id']]);
                }
            }

            foreach($contactmethods as $contactmethod){
                if(!is_null($contactmethod['id']) && !is_null($contactmethod['description']) && strlen($contactmethod['description'])>0){
                    ApplicantContactMethod::create(['applicant_id' => $applicant->id, 'contact_method_id' => $contactmethod['id']['id'], 'description' => $contactmethod['description']]);
                }
            }
        }

        if ($request->ajax()) {
            return ['redirect' => url('admin/applicants/'.$applicant->id.'/edit#benficiarios'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/applicants');
    }

    public function show(Applicant $applicant)
    {
        $this->authorize('admin.applicant.show', $applicant);

        // TODO your code goes here
    }

    public function destroy(DestroyApplicant $request, Applicant $applicant)
    {
        $applicant->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    public function bulkDestroy(BulkDestroyApplicant $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    Applicant::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }

    /* Fin Applicants */


    /* Documents */

    public function indexDocuments(IndexApplicantDocument $request, $id, $type)
    {

        $applicantID = $id;
        $documentType = $type;

        $data = AdminListing::create(ApplicantDocument::class)->processRequestAndGet(
            $request,
            ['applicant_documents.id', 'document_types.name', 'received_at'],
            ['applicant_documents.id', 'document_types.name'],
            function ($query) use ($applicantID,$documentType){
                $query
                    ->leftJoin('document_types', 'document_types.id', '=', 'applicant_documents.document_id')
                    ->where('applicant_documents.applicant_id', '=', $applicantID)
                    ->where('document_types.type','=',$documentType);
            }
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.applicant-document.index', ['data' => $data]);

    }

    public function documentCreate(Request $request, $id, $type)
    {

        $this->authorize('admin.applicant-document.create');

        $applicantID = $id;

        $used = ApplicantDocument::leftJoin('document_types', 'document_types.id', '=', 'applicant_documents.document_id')
            ->where('applicant_id','=',$applicantID)
            ->where('document_types.type','=',$type)
            ->pluck('document_types.id')->toArray();

        $documents = DocumentType::where('type' , '=' , $type)
            ->whereNotIn('id', $used)->get();

        return view('admin.applicant-document.create', compact('applicantID', 'documents', 'type'));

    }

    public function storeApplicantDocument(StoreApplicantDocument $request, $id)
    {

        $sanitized = $request->getSanitized();

        $sanitized['document_id'] = $request->getDocumentId();

        $applicantDocument = ApplicantDocument::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/applicants/'.$id.'/edit'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/applicant-documents');
    }

    public function documentUpdate(UpdateApplicantDocument $request, ApplicantDocument $applicantDocument)
    {

        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values ApplicantDocument
        $applicantDocument->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/applicant-documents'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/applicant-documents');

    }

    /* Fin Documents */

    /* Beneficiary */

    public function indexBeneficiary(IndexBeneficiary $request, $id)
    {

        $applicantID = $id;

        $data = AdminListing::create(Applicant::class)->processRequestAndGet(
            $request,
            // set columns to query
            ['applicants.id', 'names', 'last_names', 'government_id', 'monthly_income', 'applicant_relationship'],
            // set columns to searchIn
            ['applicants.id', 'names', 'last_names', 'government_id', 'applicant_relationships.name'],
            function ($query) use ($applicantID){
                $query
                    ->leftJoin('applicant_relationships','applicant_relationship','=','applicant_relationships.id')
                    ->where('parent_applicant','=',$applicantID);
            }
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.applicant.index', ['data' => $data]);

    }

    public function createBeneficiary(Request $request, Applicant $applicant)
    {

        $this->authorize('admin.applicant.create');

        $educationlevels = EducationLevel::all();
        $diseases = Disease::all();
        $disabilities = Disability::all();
        $contactmethods= ContactMethod::all();
        $applicantrelationships = ApplicantRelationship::all();

        return view('admin.applicant.create-beneficiary', compact( 'applicant','applicantrelationships', 'educationlevels', 'diseases', 'disabilities', 'contactmethods'));

    }

    public function storeBeneficiary(StoreBeneficiary $request, Applicant $applicant)
    {

        $sanitized = $request->getSanitized();

        $sanitized['applicant_relationship'] = $request->getApplicantRelationshipId();
        $sanitized['education_level'] = $request->getEducationLevelId();
        $sanitized['parent_applicant'] = $applicant->id;

        $diseases = $sanitized['diseasecomponents'];
        $disabilities = $sanitized['disabilitycomponents'];
        $contactmethods = $sanitized['contactcomponents'];

        // Store the Applicant
        $beneficiary = Applicant::create($sanitized);

        if($beneficiary)
        {
            try{

                foreach($diseases as $disease){
                    if(!is_null($disease['id'])){
                        ApplicantDisease::create(['applicant_id' => $beneficiary->id, 'disease_id' => $disease['id']['id']]);
                    }
                }

                foreach($disabilities as $disability){
                    if(!is_null($disability['id'])){
                        ApplicantDisability::create(['applicant_id' => $beneficiary->id, 'disability_id' => $disability['id']['id']]);
                    }
                }

                foreach($contactmethods as $contactmethod){
                    if(!is_null($contactmethod['id']) && !is_null($contactmethod['description']) && strlen($contactmethod['description'])>0){
                        ApplicantContactMethod::create(['applicant_id' => $beneficiary->id, 'contact_method_id' => $contactmethod['id']['id'], 'description' => $contactmethod['description']]);
                    }
                }
            }catch (\Exception $exception){
                dd($exception->getMessage());
            }

        }

        if ($request->ajax()) {
            return ['redirect' => url('admin/applicants/'.$applicant->id.'/edit#benficiarios'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/applicants');
    }

    public function editBeneficiary(Applicant $applicant, Request $request, Applicant $beneficiary)
    {

        $this->authorize('admin.applicant.edit');

        $educationlevels = EducationLevel::all();
        $diseases = Disease::all();
        $disabilities = Disability::all();
        $contactmethods= ContactMethod::all();
        $applicantrelationships = ApplicantRelationship::all();

        $aux = [];
        foreach ($beneficiary->applicantDiseases as $key => $disease){
            $aux[$key]['id'] = $disease->disease->toArray();
        }
        $saveddiseases = json_encode($aux);

        $aux = [];
        foreach ($beneficiary->applicantDisabilities as $key => $disability){
            $aux[$key]['id'] = $disability->disability->toArray();
        }
        $saveddisabilities = json_encode($aux);

        $aux = [];
        foreach ($beneficiary->applicantContactMethods as $key => $method){
            $aux[$key]['id'] = $method->contactMethod->toArray();
            $aux[$key]['description'] = $method->toArray()['description'];
        }
        $savedcontactmethods = json_encode($aux);

        return view('admin.applicant.edit-beneficiary', compact(  'beneficiary',
            'applicant',
            'educationlevels',
            'diseases',
            'disabilities',
            'contactmethods',
            'applicantrelationships',
            'saveddiseases',
            'saveddisabilities',
            'savedcontactmethods'
        ));

    }

    public function updateBeneficiary(UpdateBeneficiary $request, Applicant $applicant, Applicant $beneficiary)
    {

        $sanitized = $request->getSanitized();

        $sanitized['applicant_relationship'] = $request->getApplicantRelationshipId();
        $sanitized['education_level'] = $request->getEducationLevelId();

        $diseases = $sanitized['diseasecomponents'];
        $disabilities = $sanitized['disabilitycomponents'];
        $contactmethods = $sanitized['contactcomponents'];

        ApplicantDisease::where('applicant_id', $beneficiary->id)->delete();
        ApplicantDisability::where('applicant_id', $beneficiary->id)->delete();
        ApplicantContactMethod::where('applicant_id', $beneficiary->id)->delete();

        // Update changed values Applicant
        if($beneficiary->update($sanitized)){
            foreach($diseases as $disease){
                if(!is_null($disease['id'])){
                    ApplicantDisease::create(['applicant_id' => $beneficiary->id, 'disease_id' => $disease['id']['id']]);
                }
            }

            foreach($disabilities as $disability){
                if(!is_null($disability['id'])){
                    ApplicantDisability::create(['applicant_id' => $beneficiary->id, 'disability_id' => $disability['id']['id']]);
                }
            }

            foreach($contactmethods as $contactmethod){
                if(!is_null($contactmethod['id']) && !is_null($contactmethod['description']) && strlen($contactmethod['description'])>0){
                    ApplicantContactMethod::create(['applicant_id' => $beneficiary->id, 'contact_method_id' => $contactmethod['id']['id'], 'description' => $contactmethod['description']]);
                }
            }
        }

        if ($request->ajax()) {
            return ['redirect' => url('admin/applicants/'.$applicant->id.'/edit#benficiarios'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/applicants');
    }

    /* Fin Beneficiary */

    public function questionnaire(\Illuminate\Http\Request $request, Applicant $applicant, $template)
    {

        $this->authorize('admin.applicant.edit');
        $data = $request->all();
        $questions = $data['questions'];

        ApplicantAnswer::where('applicant_id',$applicant->id)->where('questionnaire_template_id',$template)->delete();

        foreach ($questions as $question){
            ApplicantAnswer::create([
                'answer' => $question['value'],
                'extended_value' => $question['comment_text'],
                'question_id' => $question['id'],
                'received_at' => $question['received_at_value'],
                'questionnaire_template_id' => $question['template'],
                'applicant_id' => $applicant->id
            ]);
        }

        if ($request->ajax()) {
            return ['notify' => ['type' => 'success', 'title' => 'Atención', 'message' => 'Respuestas actualizadas' ]];
        }

    }


    public function getIdentificaciones($id)
    {

        $client = new Client();

        try {
            $url = "http://192.168.202.43:8080/mbohape-core/sii/security";
            $res = $client->request('POST', $url, [
                'connect_timeout' => 10,
                'http_errors' => true,
                'headers' => ['Content-Type' => 'application/json', 'Accept' => 'application/json'],
                'json' => [
                    'username' => 'senavitatconsultas',
                    'password' => 'S3n4vitat'
                ],
            ]);

            if ($res->getStatusCode() == 200) {
                $json = json_decode($res->getBody(), true);
                $token = $json['token'];

                $url = 'http://192.168.202.43:8080/frontend-identificaciones/api/persona/obtenerPersonaPorCedula/' . $id;
                $res = $client->request('GET', $url, [
                    'connect_timeout' => 10,
                    'http_errors' => true,
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ],
                ]);

                if ($res->getStatusCode() == 200) {
                    $json = json_decode($res->getBody(), true);
                    return response()->json([
                        'error' => false,
                        'message' => $json['obtenerPersonaPorNroCedulaResponse']['return']
                    ]);
                } else {
                    return response()->json([
                        'error' => true,
                        'message' => 'Error de comunicación en Consulta'
                    ]);
                }

            } else {
                return response()->json([
                    'error' => true,
                    'message' => 'Error de Autenticación'
                ]);
            }
        }catch (\Exception $exception){
            return response()->json([
                'error' => true,
                'message' => 'Error de comunicación'
            ]);
        }

    }

    public function hadBenefit($id)
    {

        $client = new Client();

        try{
            $url = "http://192.168.98.192:8000/api/getexpe/".$id;
            $res = $client->request('GET', $url, [
                'connect_timeout' => 10,
                'http_errors' => true,
                'headers' => ['Content-Type' => 'application/json', 'Accept' => 'application/json'],
            ]);

            if($res->getStatusCode()==200){
                $json=json_decode($res->getBody(),true);
                return response()->json([
                    'error' => false,
                    'message' => $json
                ]);
            }else{
                return response()->json([
                    'error' => true,
                    'message' => 'Error de Consulta'
                ]);
            }
        }catch (\Exception $exception){
            return response()->json([
                'error' => true,
                'message' => 'Error de comunicación'
            ]);
        }
    }

    public function confirmCoop(Applicant $applicant, Request $request)
    {

        $applicantID=$applicant->id;
        $type='S';
        $document = ApplicantDocument::leftJoin('document_types', 'document_types.id', '=', 'applicant_documents.document_id')
        ->where('applicant_id','=',$applicantID)
        ->where('document_types.type','=',$type)
        ->pluck('document_types.id')->toArray();

        $message="";
        $error=0;
        //return ['notify' => ['type' => 'success', 'title' => 'Atención', 'message' => 'dafdadsf' ]];
        //return $document;
        if(!in_array(1,$document)){
            $message.="<br> * Fotocopia de Cédula de Identidad (solicitante, cónyuge/pareja) ";
            $error=1;
        }
        if(!in_array(2,$document)){
            $message.="<br> * Certificado de nacimiento original o copia autenticada, de los hijos/as menores de edad ";
            $error=1;
        }
        if(!in_array(3,$document)){
            $message.="<br> * Documentos que acrediten la tenencia legal del inmueble (a nombre del solicitante) ";
            $error=1;
        }
        if(!in_array(4,$document)){
            $message.="<br> * Justificación de ingreso ";
            $error=1;
        }
        if(!in_array(5,$document)){
            $message.="<br> * Nota para postulación al Aporte Estatal (Subsidio) ";
            $error=1;
        }
        if(!in_array(6,$document)){
            $message.="<br> * Formulario de Inscripción (firmado por el solicitante) ";
            $error=1;
        }
        if(!in_array(7,$document)){
            $message.="<br> * Fotos de la vivienda a ser refaccionada o ampliada";
            $error=1;
        }
        //financial document
        $typefinancial='F';
        $financialDocument = ApplicantDocument::leftJoin('document_types', 'document_types.id', '=', 'applicant_documents.document_id')
        ->where('applicant_id','=',$applicantID)
        ->where('document_types.type','=',$typefinancial)
        ->pluck('document_types.id')->toArray();
        if(!in_array(14,$financialDocument)){
            $message.="<br> * Constancia de ahorro expedido por la IF/CAC o de aporte en especie según el caso";
            $error=1;
        }
        if(!in_array(15,$financialDocument)){
            $message.="<br> * Constancia de aprobación microcrédito";
            $error=1;
        }
        //financial document
        if(trim($applicant->marital_status)=='CA'){
            if(!in_array(16, $document)){
                $message.="<br> * Persona no posee documento de casado ";
                $error=1;
            }
        }
        if(trim($applicant->marital_status)=='CO'){
            if(!in_array(17, $document)){
                $message.="<br> * Constancia de Unión de Hecho, emitida por el Juzgado de paz o declaración jurada de unión de hecho ";
                $error=1;
            }
        }
        if(trim($applicant->marital_status)=='VI'){
            if(!in_array(19, $document)){
                $message.="<br> * Certificado del Acta de defunción (En caso de no contar con C.I. Actualizada) ";
                $error=1;
            }
        }
        if(trim($applicant->marital_status)=='DI'){
            if(!in_array(18, $document)){
                $message.="<br> * Sentencia Definitiva (S.D.) de divorcio o separación de bienes o constancia de haber iniciado tramite de divorcio ";
                $error=1;
            }
        }
        if(trim($applicant->nationality)!='PARAGUAYA'){
            if(!in_array(20, $document)){
                $message.="<br> * Fotocopia autenticada de Cédula Paraguaya o radicación permanente ";
                $error=1;
            }
        }

        $parent=Applicant::where('parent_applicant',$applicantID)->where('applicant_relationship',13)->get();

        if($parent->count()>0){
            if(!in_array(21, $document)){
                $message.="<br> * Constancia emitida por el Juzgado de paz o declaracion jurada de Hijo Sósten ";
                $error=1;
            }

        }

        $disease=ApplicantDisease::where('applicant_id',$applicantID)->get();
        if($disease->count()>0){
            if(!in_array(23, $document)){
                $message.="<br> * Certificado Médico, expedido por MSPYBS ";
                $error=1;
            }
        }
        $disability=ApplicantDisability::where('applicant_id',$applicantID)->get();
        if($disability->count()>0){
            if(!in_array(22, $document)){
                $message.="<br> * Certificado de Discapacidad expedido por SENADIS ";
                $error=1;
            }
        }

        if($applicant->pregnant==true){
            if(!in_array(24, $document)){
                $message.="<br> * Certificado del médico tratante ";
                $error=1;
            }
        }
        if ($request->ajax() && $error==1) {
            return ['notify' => ['type' => 'success', 'title' => 'Atención', 'message' => $message ]];
        }


                 $applicant->financial_entity_eval = true;
        $applicant->save();

        if ($request->ajax()) {
            return ['redirect' => url('admin/applicants'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/applicants');


            $applicant->financial_entity_eval = true;
            $applicant->save();

            if ($request->ajax()) {
                return ['redirect' => url('admin/applicants'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
            }

            return redirect('admin/applicants');




    }

    public function confirmAtc(Applicant $applicant, Request $request)
    {
        $applicantID=$applicant->id;
        $type='T';
        $document = ApplicantDocument::leftJoin('document_types', 'document_types.id', '=', 'applicant_documents.document_id')
        ->where('applicant_id','=',$applicantID)
        ->where('document_types.type','=',$type)
        ->pluck('document_types.id')->toArray();
        //return $document;
        $message="";
        $error=0;

        if(!in_array(8,$document)){
            $message.="<br> * Presentación del Proyecto";
            $error=1;
        }
        if(!in_array(9,$document)){
            $message.="<br> * Cómputo métrico y presupuestario";
            $error=1;
        }
        if(!in_array(10,$document)){
            $message.="<br> * Planilla Diagnóstico déficit cualitativo";
            $error=1;
        }
        if(!in_array(11,$document)){
            $message.="<br> * Cronograma";
            $error=1;
        }
        if(!in_array(12,$document)){
            $message.="<br> * Resumen Ejecutivo";
            $error=1;
        }
        if(!in_array(13,$document)){
            $message.="<br> * Planos";
            $error=1;
        }
        if ($request->ajax() && $error==1) {
            return ['notify' => ['type' => 'success', 'title' => 'Atención', 'message' => $message ]];
        }


      $applicant->construction_entity_eval = true;
        $applicant->save();

        if ($request->ajax()) {
            return ['redirect' => url('admin/applicants'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/applicants');
    }



    public function confirmAma(Applicant $applicant, Request $request){
/*
         $val=new ValidateDocuments('S', $applicant->id, 1);
        $reply= $val->social();
        //print_r($reply) ;
        //return $val->documents(7);
        if ($request->ajax() && $reply['error']==1) {
            return ['notify' => ['type' => 'success', 'title' => 'Atención', 'message' => addslashes($reply['message']) ]];
        }
*/

         $applicantID=$applicant->id;
        $type='S';
        $document = ApplicantDocument::leftJoin('document_types', 'document_types.id', '=', 'applicant_documents.document_id')
        ->where('applicant_id','=',$applicantID)
        ->where('document_types.type','=',$type)
        ->pluck('document_types.id')->toArray();

        $message="";
        $error=0;

        if(!in_array(1,$document)){
            $message.="<br> * Fotocopia de Cédula de Identidad (solicitante, cónyuge/pareja) ";
            $error=1;
        }
        if(!in_array(2,$document)){
            $message.="<br> * Certificado de nacimiento original o copia autenticada, de los hijos/as menores de edad ";
            $error=1;
        }
        if(!in_array(3,$document)){
            $message.="<br> * Documentos que acrediten la tenencia legal del inmueble (a nombre del solicitante) ";
            $error=1;
        }
        if(!in_array(4,$document)){
            $message.="<br> * Justificación de ingreso ";
            $error=1;
        }
        if(!in_array(5,$document)){
            $message.="<br> * Nota para postulación al Aporte Estatal (Subsidio) ";
            $error=1;
        }
        if(!in_array(6,$document)){
            $message.="<br> * Formulario de Inscripción (firmado por el solicitante) ";
            $error=1;
        }
        if(!in_array(7,$document)){
            $message.="<br> * Fotos de la vivienda a ser refaccionada o ampliada";
            $error=1;
        }
        //financial document
        $typefinancial='F';
        $financialDocument = ApplicantDocument::leftJoin('document_types', 'document_types.id', '=', 'applicant_documents.document_id')
        ->where('applicant_id','=',$applicantID)
        ->where('document_types.type','=',$typefinancial)
        ->pluck('document_types.id')->toArray();
        if(!in_array(14,$financialDocument)){
            $message.="<br> * Constancia de ahorro expedido por la IF/CAC o de aporte en especie según el caso";
            $error=1;
        }
        if(!in_array(15,$financialDocument)){
            $message.="<br> * Constancia de aprobación microcrédito";
            $error=1;
        }
        //financial document
        if(trim($applicant->marital_status)=='CA'){
            if(!in_array(16, $document)){
                $message.="<br> * Persona no posee documento de casado ";
                $error=1;
            }
        }
        if(trim($applicant->marital_status)=='CO'){
            if(!in_array(17, $document)){
                $message.="<br> * Constancia de Unión de Hecho, emitida por el Juzgado de paz o declaración jurada de unión de hecho ";
                $error=1;
            }
        }
        if(trim($applicant->marital_status)=='VI'){
            if(!in_array(19, $document)){
                $message.="<br> * Certificado del Acta de defunción (En caso de no contar con C.I. Actualizada) ";
                $error=1;
            }
        }
        if(trim($applicant->marital_status)=='DI'){
            if(!in_array(18, $document)){
                $message.="<br> * Sentencia Definitiva (S.D.) de divorcio o separación de bienes o constancia de haber iniciado tramite de divorcio ";
                $error=1;
            }
        }
        if(trim($applicant->nationality)!='PARAGUAYA'){
            if(!in_array(20, $document)){
                $message.="<br> * Fotocopia autenticada de Cédula Paraguaya o radicación permanente ";
                $error=1;
            }
        }

        $parent=Applicant::where('parent_applicant',$applicantID)->where('applicant_relationship',13)->get();

        if($parent->count()>0){
            if(!in_array(21, $document)){
                $message.="<br> * Constancia emitida por el Juzgado de paz o declaracion jurada de Hijo Sósten ";
                $error=1;
            }

        }

        $disease=ApplicantDisease::where('applicant_id',$applicantID)->get();
        if($disease->count()>0){
            if(!in_array(23, $document)){
                $message.="<br> * Certificado Médico, expedido por MSPYBS ";
                $error=1;
            }
        }
        $disability=ApplicantDisability::where('applicant_id',$applicantID)->get();
        if($disability->count()>0){
            if(!in_array(22, $document)){
                $message.="<br> * Certificado de Discapacidad expedido por SENADIS ";
                $error=1;
            }
        }

        if($applicant->pregnant==true){
            if(!in_array(24, $document)){
                $message.="<br> * Certificado del médico tratante ";
                $error=1;
            }
        }
        if ($request->ajax() && $error==1) {
            return ['notify' => ['type' => 'success', 'title' => 'Atención', 'message' => $message ]];
        }

        $data = $request->all();
        $applicant->file_number = $data['file_number'];
        $applicant->resolution_number = $data['resolution_number'];

        $applicant->construction_entity = $data['atc']['id'] ? $data['atc']['id'] :  null;
        $applicant->save();


        if ($request->ajax()) {
            return ['redirect' => url('admin/applicants'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/applicants');


    }

}
