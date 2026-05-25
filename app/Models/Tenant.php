<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Tenant extends Model
{
    protected $connection = 'mongodb';

    protected $collection = 'tenants';

    protected $fillable = [
        'name',
        'slug',
        'owner_email',
        'metadata',
    ];
}
