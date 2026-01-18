<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChildSpouse extends Model
{
    use HasFactory;
    protected $table = 'child_spouses';

    protected $fillable = [
        'child_id',
        'spouse_name',
        'age',
        'qualification'
    ];

    public function child()
    {
        return $this->belongsTo(
            Children::class,
            'child_id',
            'id'
        );
    }
}
