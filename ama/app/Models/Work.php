<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    protected $fillable = [
        'fecha_ws',
        'applicant_id',
        'supervisor_id',
    
    ];
    
    
    protected $dates = [
        'fecha_ws',
        'created_at',
        'updated_at',
    
    ];
    
    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/works/'.$this->getKey());
    }
}
