<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PointsLog extends Model
{
    protected $fillable = ['intern_id', 'source', 'points', 'reference_id', 'description'];

    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }
}
