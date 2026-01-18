<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leads extends Model
{
    use HasFactory;
    protected $table = 'leads';

    protected $fillable = [
        'name',
        'phone',
        'organization',
        'address',
        'email',
        'age',
        'father_name',
        'qualification',
        'father_age',
        'mother_name',
        'mother_age',
        'married_status',
        'business_name',
        'job_name',
        'wife_name',
        'wife_age',
        'wife_qualification'
    ];


    public function children()
    {
        return $this->hasMany(
            Children::class,
            'lead_id', // FK in children table
            'id'       // PK in leads table
        );
    }
}
