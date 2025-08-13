<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\CriteriaComparison
 *
 * @property int $id
 * @property int $user_id
 * @property int $criterion_a_id
 * @property int $criterion_b_id
 * @property float $comparison_value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Criterion $criterionA
 * @property-read \App\Models\Criterion $criterionB
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|CriteriaComparison newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CriteriaComparison newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CriteriaComparison query()
 * @method static \Illuminate\Database\Eloquent\Builder|CriteriaComparison whereComparisonValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CriteriaComparison whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CriteriaComparison whereCriterionAId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CriteriaComparison whereCriterionBId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CriteriaComparison whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CriteriaComparison whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CriteriaComparison whereUserId($value)
 * @method static \Database\Factories\CriteriaComparisonFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class CriteriaComparison extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'criterion_a_id',
        'criterion_b_id',
        'comparison_value',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'comparison_value' => 'decimal:4',
    ];

    /**
     * Get the user that owns the criteria comparison.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get criterion A for this comparison.
     */
    public function criterionA(): BelongsTo
    {
        return $this->belongsTo(Criterion::class, 'criterion_a_id');
    }

    /**
     * Get criterion B for this comparison.
     */
    public function criterionB(): BelongsTo
    {
        return $this->belongsTo(Criterion::class, 'criterion_b_id');
    }
}