<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyReview extends Model
{
    protected $fillable = ['company_id', 'reviewer', 'criteria', 'rating', 'comment'];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
