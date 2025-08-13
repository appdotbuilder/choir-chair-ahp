<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\Criterion
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property float $weight
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Evaluation> $evaluations
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CriteriaComparison> $comparisons
 * @property-read int|null $evaluations_count
 * @property-read int|null $comparisons_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Criterion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Criterion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Criterion query()
 * @method static \Illuminate\Database\Eloquent\Builder|Criterion whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Criterion whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Criterion whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Criterion whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Criterion whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Criterion whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Criterion whereWeight($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Criterion active()
 * @method static \Database\Factories\CriterionFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Criterion extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'weight',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'weight' => 'decimal:6',
        'is_active' => 'boolean',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'criteria';

    /**
     * Scope a query to only include active criteria.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the evaluations for this criterion.
     */
    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    /**
     * Get the criteria comparisons for this criterion.
     */
    public function comparisons(): HasMany
    {
        return $this->hasMany(CriteriaComparison::class, 'criterion_a_id');
    }
}