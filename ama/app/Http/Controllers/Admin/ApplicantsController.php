<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ApplicantsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Applicant\BulkDestroyApplicant;
use App\Http\Requests\Admin\Applicant\DestroyApplicant;
use App\Http\Requests\Admin\Applicant\IndexApplicant;
use App\Http\Requests\Admin\Applicant\IndexBeneficiary;
use App\Http\Requests\Admin\Applicant\StoreApplicant;
use App\Http\Requests\Admin\Applicant\UpdateApplicant;
use App\Http\Requests\Admin\ApplicantDocument\IndexApplicantDocument;
use App\Http\Requests\Admin\ApplicantDocument\StoreApplicantDocument;
use App\Http\Requests\Admin\ApplicantDocument\UpdateApplicantDocument;
use App\Models\Applicant;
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

    /**
     * Display a listing of the resource.
     *
     * @param IndexApplicant $request
     * @return array|Factory|View
     */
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
                    coalesce((select sum(beneficiaries.monthly_income) from applicants as beneficiaries
                    inner join applicant_relationships on beneficiaries.applicant_relationship = applicant_relationships.id
                    where beneficiaries.parent_applicant = applicants.id and compute_income = true ) + coalesce(applicants.monthly_income,0),0) as total_monthly_income,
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

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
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

    public function documentUpdate(UpdateApplicantDocument $request, $id, $type)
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

    public function createBeneficiary(Request $request, $id)
    {

        $this->authorize('admin.applicant.create');

        $educationSelect = EducationLevel::all();
        $citySelect = City::all();
        $diseaseSelect = Disease::all();
        $disabilitySelect = Disability::all();
        $contactMethodSelect = ContactMethod::all();
        $applicantId = $id;
        $parent = Applicant::where('id','=',$id)->first();

        $relationshipSelect = ApplicantRelationship::all();


        return view('admin.applicant.create-beneficiary', compact( 'parent','relationshipSelect','applicantId', 'citySelect', 'educationSelect', 'diseaseSelect', 'disabilitySelect', 'contactMethodSelect'));
    }

    public function editBeneficiary(Applicant $applicant, Request $request, $id)
    {

        $this->authorize('admin.applicant.edit');

        $educationSelect = EducationLevel::all();
        $citySelect = City::all();
        $diseaseSelect = Disease::all();
        $disabilitySelect = Disability::all();
        $contactMethodSelect = ContactMethod::all();
        $applicantId = $id;
        $parent = Applicant::where('id','=',$id)->first();
        $relationshipSelect = ApplicantRelationship::all();

        return view('admin.applicant.edit-beneficiary', compact(  'parent','relationshipSelect','applicantId','applicant','citySelect', 'educationSelect', 'diseaseSelect', 'disabilitySelect', 'contactMethodSelect'));

    }

    public function questionnaire(\Illuminate\Http\Request $request)
    {
        dd($request->all());
        exit;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreApplicant $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreApplicant $request)
    {

        // Sanitize input
        $sanitized = $request->getSanitized();

        $sanitized['city_id'] = $request->getCityId();
        $sanitized['education_level'] = $request->getEducationLevelId();


        dd($sanitized);


        $diseases = $sanitized['diseasecomponents'];
        $disabilities = $sanitized['disabilitycomponents'];
        $contactmethods = $sanitized['contactcomponents'];

        // Store the Applicant
        $applicant = Applicant::create($sanitized);

        if($applicant)
        {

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
                if(!is_null($contactmethod['id'])){
                    ApplicantContactMethod::create(['applicant_id' => $applicant->id, 'contact_method_id' => $contactmethod['id']['id'], 'description' => $contactmethod['description']]);
                }
            }

            ApplicantStatus::create([
                'applicant_id' => $applicant->id,
                'user_id' => Auth::user()->id,
                'status_id' => 1
            ]);
        }

        if ($request->ajax()) {
            return ['redirect' => url('admin/applicants/'.$applicant->id.'/edit'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/applicants');
    }

    public function storeBeneficiary(StoreApplicant $request, $id)
    {

        // Sanitize input
        $sanitized = $request->getSanitized();

        /*
  "disease" => array:1 [
    "id" => null
  ]
  "disability" => array:1 [
    "id" => null
  ]
  "contact" => array:2 [
    "id" => null
    "description" => null
  ]
  "datePickerConfig" => array:5 [
    "dateFormat" => "d-m-Y"
    "altInput" => false
    "noCalendar" => true
    "altFormat" => "d.m.Y"
    "locale" => null
  ]
  "diseases" => array:1 [
    0 => array:1 [
      "id" => null
    ]
  ]
  "disabilities" => array:1 [
    0 => array:1 [
      "id" => null
    ]
  ]
  "contacts" => array:1 [
    0 => array:1 [
      "id" => null
    ]
  ]
  "address" => "Tte Molinas"
  "wysiwygMedia" => []
]*/

        $data = $request->all();


        // Store the Applicant
        //$applicant = Applicant::create($sanitized);

        $applicant = Applicant::create([
            "names" => $data["names"],
            "last_names" => $data["last_names"],
            //"birthdate" => $data["birthdate"],
            "gender" => $data["gender"],
            "city_id" => isset($data["city_id"]["id"])?$data["city_id"]["id"]:null,
            "nationality" => $data["nationality"],
            "education_level" => isset($data["education_level"]["id"])?$data["education_level"]["id"]:null,
            "government_id" => $data["government_id"],
            "marital_status" => "M",
            "pregnant" => $data["pregnant"],
            "pregnancy_due_date" => $data["pregnancy_due_date"],
            "parent_applicant" => $id,
            "applicant_relationship" => $data["applicant_relationship"],
            "cadaster" => $data["cadaster"],
            "property_id" => $data["property_id"],
            "occupation" => $data["occupation"],
            "occupation" => $data["occupation"],
        ]);

        if ($request->ajax()) {
            return ['redirect' => url('admin/applicants/'.$id.'/edit#benficiarios'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/applicants');
    }

    /**
     * Display the specified resource.
     *
     * @param Applicant $applicant
     * @throws AuthorizationException
     * @return void
     */
    public function show(Applicant $applicant)
    {
        $this->authorize('admin.applicant.show', $applicant);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Applicant $applicant
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(Applicant $applicant, Request $request)
    {
        $this->authorize('admin.applicant.edit', $applicant);

        $cities = City::all();
        $educationlevels = EducationLevel::all();
        $diseases = Disease::all();
        $disabilities = Disability::all();
        $contactmethods= ContactMethod::all();

        $aux = [];
        foreach ($applicant->applicantDiseases as $key => $disease){
            $aux[$key]['id'] = $disease->disease->toArray();
            $aux[$key]['description'] = '';
        }
        $saveddiseases = $aux;

        $aux = [];
        foreach ($applicant->applicantDisabilities as $key => $disability){
            $aux[$key]['id'] = $disability->disability->toArray();
            $aux[$key]['description'] = '';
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
            $applicantQ = ApplicantQuestionnaire::where('applicant_id',$applicant->id)->where('quiestionnaire_template_id',$questionnaireID)->get();
            if($applicantQ->count()>0){
                $answers = $applicantQ[0]->applicantAnswers;
            }
        }

        $questionnaireID = 2;
        $questions2 = QuestionnaireTemplate::where('id',$questionnaireID)->with('questionnaireTemplateQuestions')->get();
        $answers2 = collect([]);
        if($questions2->count()>0){
            $applicantQ2 = ApplicantQuestionnaire::where('applicant_id',$applicant->id)->where('quiestionnaire_template_id',$questionnaireID)->get();
            if($applicantQ2->count()>0){
                $answers2 = $applicantQ[0]->applicantAnswers;
            }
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

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateApplicant $request
     * @param Applicant $applicant
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateApplicant $request, Applicant $applicant)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        $sanitized['education_level'] = $request->getEducationLevelId();

        // Update changed values Applicant
        $applicant->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/applicants'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/applicants');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyApplicant $request
     * @param Applicant $applicant
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyApplicant $request, Applicant $applicant)
    {
        $applicant->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyApplicant $request
     * @throws Exception
     * @return Response|bool
     */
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

    public function getIdentificaciones($id)
    {

        $client = new Client();

        try {
            $url = "http://10.1.79.7:8080/mbohape-core/sii/security";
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

                $url = 'http://10.1.79.7:8080/frontend-identificaciones/api/persona/obtenerPersonaPorCedula/' . $id;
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

}
