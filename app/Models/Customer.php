<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    //
    protected $table = 'customers';
    protected $fillable = ['name', 'email', 'company_id', 'created_by', 'updated_by'];

    protected static function booted(): void
    {
        static::observe(\App\Observers\UserActionsObserver::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
}
