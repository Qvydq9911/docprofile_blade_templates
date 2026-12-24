<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'full_name',
        'inn',
        'kpp',
        'ogrn',
        'address',
        'director_name',
        'status',
        'user_id',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'company_user_favorites')
            ->withTimestamps();
    }
    public function reviews() { return $this->hasMany(\App\Models\CompanyReview::class); }
    private ?array $ratingCache = null;
    public function ratingSummary(): array { if ($this->ratingCache !== null) return $this->ratingCache; $r = $this->reviews()->selectRaw("avg(rating) a, count(*) c")->first(); return $this->ratingCache = ["avg" => round($r->a ?? 0, 1), "count" => $r->c ?? 0]; }

    public function criteriaSummary(): array
    {
        $reviews = $this->reviews()->get();
        $names = ["Полнота реквизитов", "Наличие документов", "Актуальность данных", "Качество карточки"];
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
