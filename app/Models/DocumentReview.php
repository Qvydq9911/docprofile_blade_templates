<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentReview extends Model
{
    protected $fillable = ['document_id', 'reviewer', 'criteria', 'rating', 'comment'];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }
}
