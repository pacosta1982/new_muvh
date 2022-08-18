<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorksTypeCheck extends Model
{
    protected $fillable = [
        'work_id',
        'type_check_id',
        'fecha_check',
    
    ];
    
    
    protected $dates = [
        'created_at',
        'updated_at',
    
    ];
    
    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/works-type-checks/'.$this->getKey());
    }
}
