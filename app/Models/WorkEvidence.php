<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkEvidence extends Model
{
    protected $table = 'work_evidences';

    protected $fillable = ['assignment_id', 'photo_before', 'photo_after', 'description'];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }
}
