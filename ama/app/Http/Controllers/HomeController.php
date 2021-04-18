<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Applicant;
use App\Models\City;
use App\Models\EducationLevel;
use App\Models\DocumentType;
use App\Models\ApplicantDocument;
use App\Models\ApplicantStatus;
use App\Http\Requests\StoreApplicantUser;
use App\Http\Requests\StoreApplicantUserDocument;
use Brackets\AdminListing\Facades\AdminListing;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {

        $applicant = Applicant::where('created_by',Auth::user()->id)->first();
        if ($applicant){
        $applicantID = $applicant->id;


        $conyuge = Applicant::where('parent_applicant',$applicantID)
        ->where('applicant_relationship', 1)
        ->first();


        $techDocuments = AdminListing::create(ApplicantDocument::class)->processRequestAndGet(
            $request,
            ['applicant_documents.id', 'document_types.name', 'received_at'],
            ['applicant_documents.id', 'document_types.name'],
            function ($query) use ($applicantID) {
                $query
                    ->leftJoin('document_types', 'document_types.id', '=', 'applicant_documents.document_id')
                    ->where('applicant_documents.applicant_id', '=', $applicantID);
                    //->where('document_types.type', '=', $documentType);
            }
        );


        }else{
            $techDocuments = [];
            $conyuge = [];
        }
        //dd($techDocuments->toJson());
        return view('home', compact('applicant','techDocuments','conyuge'));
    }


    public function create()
    {
        $cities = City::all();
        $educationlevels = EducationLevel::all();
        return view('create', compact('cities','educationlevels'));
    }

    public function store(StoreApplicantUser $request)
    {

        $sanitized = $request->getSanitized();
        $sanitized['city_id'] = $request->getCityId();
        $sanitized['education_level'] = $request->getEducationLevelId();
        //$sanitized['created_by'] = Auth::user()->id;

        $applicant = Applicant::create($sanitized);

        ApplicantStatus::create([
            'applicant_id' => $applicant->id,
            'user_id' => Auth::user()->id,
            'status_id' => 1
        ]);

        if ($request->ajax()) {
            return ['redirect' => url('home/'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('home');

    }

    public function documentCreate(Request $request, $id, $type)
    {

        //$this->authorize('admin.applicant-document.create');

        $applicantID = $id;

        $used = ApplicantDocument::leftJoin('document_types', 'document_types.id', '=', 'applicant_documents.document_id')
            ->where('applicant_id', '=', $applicantID)
            ->where('document_types.type', '=', $type)
            ->pluck('document_types.id')->toArray();



        $documents = DocumentType::where('type', '=', $type)
            ->whereNotIn('id', $used)->get();

        return view('userapplicantdocument.create', compact('applicantID', 'documents', 'type'));
    }

    public function storeApplicantDocument(StoreApplicantUserDocument $request, $id)
    {

        $sanitized = $request->getSanitized();

        $sanitized['document_id'] = $request->getDocumentId();

        $applicantDocument = ApplicantDocument::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('home'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('home');
    }

    public function transition()
    {
        $applicant = Applicant::where('created_by',Auth::user()->id)->first();
        $applicantID = $applicant->id;
        $conyuge = Applicant::where('parent_applicant',$applicantID)
        ->where('applicant_relationship', 1)
        ->first();

        $used = ApplicantDocument::leftJoin('document_types', 'document_types.id', '=', 'applicant_documents.document_id')
            ->where('applicant_id', '=', $applicantID)
            ->where('document_types.type', '=', 'S')
            ->get();
            //->pluck('document_types.id')->toArray();

            //dd($used);

        return view('transition', compact('applicant','conyuge','used'));
    }

    public function storeTransition()
    {

        $applicant = Applicant::where('created_by',Auth::user()->id)->first();

        ApplicantStatus::create([
            'applicant_id' => $applicant->id,
            'user_id' => Auth::user()->id,
            'status_id' => 3
        ]);

        return redirect('home');

    }
}
