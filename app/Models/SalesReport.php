<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class SalesReport extends Model
{
    protected $table = 'sales';


    protected $fillable = [
        'user_id',
        'invoice',
        'total',
        'paid',
        'change',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}