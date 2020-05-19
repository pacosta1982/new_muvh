<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialEntity extends Model
{
    protected $fillable = [
        'name',

    ];


    protected $dates = [
        'created_at',
        'updated_at',

    ];

    public function adminUsers()
    {
        return $this->hasMany('App\Models\AdminUser', 'financial_entity');
    }

    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/financial-entities/'.$this->getKey());
    }
}
