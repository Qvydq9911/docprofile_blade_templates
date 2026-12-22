<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'user_id',
        'number',
        'title',
        'category',
        'document_date',
        'file_path',
        'original_name',
        'extension',
        'file_size',
        'downloads_count',
        'type',
        'content',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
