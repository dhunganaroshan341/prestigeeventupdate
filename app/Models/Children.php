<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Children extends Model
{
    use HasFactory;
    protected $table = 'childrens';

    protected $fillable = [
        'lead_id',
        'name',
        'gender',
        'age',
        'qualification',
        'location',
        'married',
    ];


    public function lead()
    {
        return $this->belongsTo(
            Leads::class,
            'lead_id',
            'id'
        );
    }


    // Relationship to spouse
    public function spouse()
    {
        return $this->hasOne(
            ChildSpouse::class,
            'child_id', // foreign key in child_spouses
            'id'        // local key in children table
        );
    }
    // public function spouse()
    // {
    //     return $this->hasOne(
    //         ChildSpouse::class,
    //         'child_id', // ✅ EXPLICIT FK
    //         'id'
    //     );
    // }
}
