<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Cashier\Cashier;

class Cart extends Model
{
    protected $guarded = [];

    protected $with = ['courses'];

    #--------------------------------------------------SCOPES
    public function scopeSession()
    {
        return $this->where('session_id', session()->getId());
    }

    #================================== RELATIONSHIPS ==============================
    public function courses()
    {
        return $this->belongsToMany(Course::class);
    }
    #===============================================================================


    #--------------------------------------------------HELPER METHODS
    public function total()
    {
        return Cashier::formatAmount($this->courses->sum('price'), env('CASHIER_CURRENCY'));
    }
}
