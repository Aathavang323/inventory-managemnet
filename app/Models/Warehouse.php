<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Warehouse extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'latitude', 'longitude'];

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
}