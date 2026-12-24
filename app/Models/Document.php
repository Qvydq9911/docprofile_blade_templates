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

    public function reviews() { return $this->hasMany(\App\Models\DocumentReview::class); }

    private ?array $_rs = null;
    public function ratingSummary(): array
    {
        if ($this->_rs !== null) return $this->_rs;
        $r = $this->reviews()->selectRaw("avg(rating) a, count(*) c")->first();
        return $this->_rs = ["avg" => round((float)($r->a ?? 0), 1), "count" => (int)($r->c ?? 0)];
    }

    public function criteriaSummary(): array
    {
        $reviews = $this->reviews()->get();
        $names = ["Полнота метаданных", "Качество файла", "Содержимое", "Востребованность"];
        $result = [];
        foreach ($names as $crit) {
            $cr = $reviews->where("criteria", $crit);
            if ($cr->isEmpty()) continue;
            $avg = round($cr->avg("rating"), 1);
            $result[] = [
                "name" => $crit,
                "rating" => $avg,
                "percent" => round($avg / 5 * 100),
                "count" => $cr->count(),
                "comments" => $cr->pluck("comment")->filter()->values()->take(2)->toArray(),
            ];
        }
        return [
            "criteria" => $result,
            "total_score" => count($result) ? round(array_sum(array_column($result, "percent")) / count($result)) : 0,
            "reviews_count" => $reviews->count(),
        ];
    }

}
