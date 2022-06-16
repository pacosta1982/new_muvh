<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Trust;
use App\Models\Applicant;
use Illuminate\View\View;
use Illuminate\Http\Response;
use App\Models\ConstructionEntity;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use App\Http\Requests\Admin\Trust\IndexTrust;
use App\Http\Requests\Admin\Trust\StoreTrust;
use Symfony\Component\HttpFoundation\Request;
use App\Http\Requests\Admin\Trust\UpdateTrust;
use App\Http\Requests\Admin\Trust\DestroyTrust;
use Brackets\AdminListing\Facades\AdminListing;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Auth\Access\AuthorizationException;
use App\Http\Requests\Admin\Trust\BulkDestroyTrust;

class TrustsController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @param IndexTrust $request
     * @return array|Factory|View
     */
    public function index(IndexTrust $request)
    {
        // create and AdminListing instance for a specific model and
        $data = AdminListing::create(Trust::class)->processRequestAndGet(
            // pass the request with params
            $request,

            // set columns to query
            ['id', 'nro_tr', 'fecha_tr', 'construction_entity_id'],

            // set columns to searchIn
            ['id', 'nro_tr']
        );

        if ($request->ajax()) {
            if ($request->has('bulk')) {
                return [
                    'bulkItems' => $data->pluck('id')
                ];
            }
            return ['data' => $data];
        }

        return view('admin.trust.index', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function create()
    {
        $this->authorize('admin.trust.create');
        $construcctionEntity= ConstructionEntity::all();

        return view('admin.trust.create', ['atcs'=>$construcctionEntity]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param StoreTrust $request
     * @return array|RedirectResponse|Redirector
     */
    public function store(StoreTrust $request)
    {
        //return $request;
        // Sanitize input
        $sanitized = $request->getSanitized();
        
        $sanitized['construction_entity_id'] = $request->getConstructionEntity();
        // Store the Trust
        //return $sanitized;
        $trust = Trust::create($sanitized);

        if ($request->ajax()) {
            return ['redirect' => url('admin/trusts/'.$trust->id.'/edit'), 'message' => trans('brackets/admin-ui::admin.operation.succeeded')];
        }

        return redirect('admin/trusts');
    }

    /**
     * Display the specified resource.
     *
     * @param Trust $trust
     * @throws AuthorizationException
     * @return void
     */
    public function show(Trust $trust)
    {
        $this->authorize('admin.trust.show', $trust);

        // TODO your code goes here
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Trust $trust
     * @throws AuthorizationException
     * @return Factory|View
     */
    public function edit(Trust $trust)
    {
        $this->authorize('admin.trust.edit', $trust);


        return view('admin.trust.edit', [
            'trust' => $trust,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateTrust $request
     * @param Trust $trust
     * @return array|RedirectResponse|Redirector
     */
    public function update(UpdateTrust $request, Trust $trust)
    {
        // Sanitize input
        $sanitized = $request->getSanitized();

        // Update changed values Trust
        $trust->update($sanitized);

        if ($request->ajax()) {
            return [
                'redirect' => url('admin/trusts'),
                'message' => trans('brackets/admin-ui::admin.operation.succeeded'),
            ];
        }

        return redirect('admin/trusts');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param DestroyTrust $request
     * @param Trust $trust
     * @throws Exception
     * @return ResponseFactory|RedirectResponse|Response
     */
    public function destroy(DestroyTrust $request, Trust $trust)
    {
        $trust->delete();

        if ($request->ajax()) {
            return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resources from storage.
     *
     * @param BulkDestroyTrust $request
     * @throws Exception
     * @return Response|bool
     */
    public function addApplicant(Trust $trust, Request $request)
    {
        $data = $request->all();

        $trust->file_number = $data['file_number'];
        $trust->resolution_number = $data['resolution_number'];
        $trust->receiving_file_date = date('Y-m-d');
        $trust->resolution_date = $data['resolution_date'];
        $trust->file_date = $data['file_date'];
       
        if($applicant->save()){}
    }
    public function findApplicant($government_id)
    {
        //return $government_id;
    $data=Applicant::whereNull('applicants.parent_applicant')
    ->where('government_id', $government_id)
    ->get();
    if($data->count()>0){  //si hay datos retorna
        
        return [ 
            'data'=>$data[0],
            'cod'=>1
        ];
    }else{
        return response()->json([
            'cod' => 0,
            'data' => "",
            
        ]);

    }
  
    }
    public function bulkDestroy(BulkDestroyTrust $request) : Response
    {
        DB::transaction(static function () use ($request) {
            collect($request->data['ids'])
                ->chunk(1000)
                ->each(static function ($bulkChunk) {
                    Trust::whereIn('id', $bulkChunk)->delete();

                    // TODO your code goes here
                });
        });

        return response(['message' => trans('brackets/admin-ui::admin.operation.succeeded')]);
    }
}
