<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InsurancePolicy extends Model
{
    protected $fillable = [
        'nro_poliza',
        'concepto',
        'fecha_vigencia',
        'fecha_vencimiento',
        'fecha_desembolso',
        'importe',
        'applicant_id',
        'insurance_entity_id',
        'construction_entity_id',
    
    ];
    
    
    protected $dates = [
        'fecha_vigencia',
        'fecha_vencimiento',
        'fecha_desembolso',
        'created_at',
        'updated_at',
    
    ];
    
    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/insurance-policies/'.$this->getKey());
    }
}
