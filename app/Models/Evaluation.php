<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\Evaluation
 *
 * @property int $id
 * @property int $user_id
 * @property int $criterion_id
 * @property int $candidate_a_id
 * @property int $candidate_b_id
 * @property float $comparison_value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Criterion $criterion
 * @property-read \App\Models\Candidate $candidateA
 * @property-read \App\Models\Candidate $candidateB
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Evaluation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Evaluation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Evaluation query()
 * @method static \Illuminate\Database\Eloquent\Builder|Evaluation whereCandidateAId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Evaluation whereCandidateBId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Evaluation whereComparisonValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Evaluation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Evaluation whereCriterionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Evaluation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Evaluation whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Evaluation whereUserId($value)
 * @method static \Database\Factories\EvaluationFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Evaluation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'criterion_id',
        'candidate_a_id',
        'candidate_b_id',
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
     * Get the user that owns the evaluation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the criterion for this evaluation.
     */
    public function criterion(): BelongsTo
    {
        return $this->belongsTo(Criterion::class);
    }

    /**
     * Get candidate A for this evaluation.
     */
    public function candidateA(): BelongsTo
    {
        return $this->belongsTo(Candidate::class, 'candidate_a_id');
    }

    /**
     * Get candidate B for this evaluation.
     */
    public function candidateB(): BelongsTo
    {
        return $this->belongsTo(Candidate::class, 'candidate_b_id');
    }
}