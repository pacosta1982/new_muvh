<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicantsTrust extends Model
{
    protected $fillable = [
        'applicant_id',
        'trust_id',
    
    ];
    
    
    protected $dates = [
        'created_at',
        'updated_at',
    
    ];
    
    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/applicants-trusts/'.$this->getKey());
    }
}
