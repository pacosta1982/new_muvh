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
        'culminado',
    
    ];
    
    
    protected $dates = [
        'fecha_vigencia',
        'fecha_vencimiento',
        'fecha_desembolso',
       
        'created_at',
        'updated_at',
    
    ];
    protected $with = ['insuranceEntity','construction', 'applicant'];
    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */
    public function insuranceEntity()
    {
        /*return $this->belongsTo(City::class, 'city_id', 'id')->withDefault([
            'name' => '',
        ]);;*/
        return $this->belongsTo('App\Models\InsuranceEntity');
    }
    public function construction()
    {
        return $this->belongsTo('App\Models\ConstructionEntity', 'construction_entity_id')->withDefault([
            'name' => '',
        ]);
    }
    public function applicant()
    {
        return $this->belongsTo('App\Models\Applicant', 'applicant_id')->withDefault([
            'names' => '',
        ]);
    }

    public function getResourceUrlAttribute() {
        return url('/admin/insurance-policies/'.$this->getKey());
    }



}
