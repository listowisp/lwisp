<?php

namespace App\Models;

use App\Models\Concerns\TracksUserStamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;
    use TracksUserStamps;

    protected $table = 'locations';

    // Adjust fillable fields to match your vtims schema

   protected $fillable = [
    'tenant_id',
    'parent_id',
    'label',
    'type',
    'address_line1',
    'address_line2',
    'city',
    'region',
    'postal_code',
    'country',
    'latitude',
    'longitude',
    'meta',
    'created_at',
    'updated_at',
    'created_by',
    'updated_by',
   ];

}

