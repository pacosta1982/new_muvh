<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trust extends Model
{
    protected $fillable = [
        'nro_tr',
        'fecha_tr',
        'construction_entity_id',
    
    ];
    
    protected $with = ['construction','applicant'];
    protected $dates = [
        'fecha_tr',
        'created_at',
        'updated_at',
    
    ];
    
    protected $appends = ['resource_url'];
    public function construction()
    {
        return $this->belongsTo('App\Models\ConstructionEntity', 'construction_entity_id')->withDefault([
            'name' => '',
        ]);
    }



    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/trusts/'.$this->getKey());
    }
}
