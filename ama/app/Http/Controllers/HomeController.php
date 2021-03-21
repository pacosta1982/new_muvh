<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Applicant;
use App\Models\City;
use App\Models\EducationLevel;
use App\Http\Requests\StoreApplicantUser;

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
    public function index()
    {

        $applicant = Applicant::where('created_by',Auth::user()->id)->first();
        //dd($applicant);
        return view('home', compact('applicant'));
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

        $applicant = Applicant::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('home/'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('home');

    }
}
