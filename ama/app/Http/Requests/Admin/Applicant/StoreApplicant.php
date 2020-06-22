<?php

namespace App\Http\Requests\Admin\Applicant;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreApplicant extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.applicant.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'names' => ['required', 'string'],
            'last_names' => ['required', 'string'],
            'birthdate'  => ['required', 'date'],
            'gender' => ['required', 'string'],
            'city_id' => ['required', 'string'],
            'education_level' => ['required', 'string'],
            'government_id' => ['required', 'string'],
            'marital_status' => ['required', 'string'],
            'pregnant' => ['required', 'string'],
            'pregnancy_due_date' => ['required', 'string'],
            'parent_applicant' => ['required', 'string'],
            'applicant_relationship' => ['required', 'string'],
            'cadaster ' => ['required', 'string'],
            'property_id' => ['required', 'string'],
            'occupation ' => ['required', 'string'],
            'monthly_income' => ['required', 'string'],
            'nationality' => ['required', 'string'],
            'address' => ['required', 'string'],
            'neighborhood' => ['required', 'string']
        ];

    }

    /**
    * Modify input data
    *
    * @return array
    */
    public function getSanitized(): array
    {
        $sanitized = $this->validated();

        //Add your code for manipulation with request data here

        return $sanitized;
    }

    public function getEducationLevelId()
    {
        if ($this->has('education_level')) {
            return $this->get('education_level')['id'];
        }
        return null;
    }

    public function getCityId()
    {
        if ($this->has('city_id')) {
            return $this->get('city_id')['id'];
        }
        return null;
    }
}
