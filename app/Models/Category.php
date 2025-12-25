<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['month_id','name','budget'];

    public function month()
    {
        return $this->belongsTo(Month::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
}
