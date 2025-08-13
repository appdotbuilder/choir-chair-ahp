<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\Criterion;
use App\Models\CriteriaComparison;
use App\Models\Evaluation;
use Illuminate\Support\Collection;

class AhpService
{
    /**
     * Calculate final AHP scores for all candidates.
     *
     * @return array
     */
    public function calculateFinalScores(): array
    {
        $candidates = Candidate::active()->get();
        $criteria = Criterion::active()->get();

        if ($candidates->isEmpty() || $criteria->isEmpty()) {
            return [];
        }

        // Calculate criteria weights
        $criteriaWeights = $this->calculateCriteriaWeights($criteria);

        // Calculate candidate scores for each criterion
        $candidateScores = [];
        foreach ($criteria as $criterion) {
            $scores = $this->calculateCandidateScoresForCriterion($candidates, $criterion);
            foreach ($scores as $candidateId => $score) {
                if (!isset($candidateScores[$candidateId])) {
                    $candidateScores[$candidateId] = 0;
                }
                $candidateScores[$candidateId] += $score * $criteriaWeights[$criterion->id];
            }
        }

        // Format results with candidate information
        $results = [];
        foreach ($candidateScores as $candidateId => $score) {
            $candidate = $candidates->find($candidateId);
            if ($candidate) {
                $results[] = [
                    'id' => $candidate->id,
                    'name' => $candidate->name,
                    'description' => $candidate->description,
                    'score' => round($score, 4),
                ];
            }
        }

        // Sort by score descending
        usort($results, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return $results;
    }

    /**
     * Calculate weights for criteria based on pairwise comparisons.
     *
     * @param Collection $criteria
     * @return array
     */
    public function calculateCriteriaWeights(Collection $criteria): array
    {
        $n = $criteria->count();
        $matrix = $this->buildComparisonMatrix($criteria, CriteriaComparison::class);
        
        if (empty($matrix)) {
            // If no comparisons exist, assign equal weights
            $equalWeight = 1.0 / $n;
            return $criteria->pluck('id')->mapWithKeys(function ($id) use ($equalWeight) {
                return [$id => $equalWeight];
            })->toArray();
        }

        return $this->calculateEigenvectorWeights($matrix, $criteria->pluck('id')->toArray());
    }

    /**
     * Calculate candidate scores for a specific criterion.
     *
     * @param Collection $candidates
     * @param Criterion $criterion
     * @return array
     */
    public function calculateCandidateScoresForCriterion(Collection $candidates, Criterion $criterion): array
    {
        $n = $candidates->count();
        
        // Build comparison matrix for this criterion
        $matrix = [];
        $candidateIds = $candidates->pluck('id')->toArray();
        
        foreach ($candidateIds as $i => $candidateAId) {
            $matrix[$i] = [];
            foreach ($candidateIds as $j => $candidateBId) {
                if ($i === $j) {
                    $matrix[$i][$j] = 1.0;
                } else {
                    // Get average comparison value from all users
                    $comparison = Evaluation::where('criterion_id', $criterion->id)
                        ->where('candidate_a_id', $candidateAId)
                        ->where('candidate_b_id', $candidateBId)
                        ->avg('comparison_value');
                    
                    if ($comparison !== null) {
                        $matrix[$i][$j] = (float) $comparison;
                    } else {
                        // Check reverse comparison
                        $reverseComparison = Evaluation::where('criterion_id', $criterion->id)
                            ->where('candidate_a_id', $candidateBId)
                            ->where('candidate_b_id', $candidateAId)
                            ->avg('comparison_value');
                        
                        $matrix[$i][$j] = $reverseComparison ? 1.0 / (float) $reverseComparison : 1.0;
                    }
                }
            }
        }

        if (empty($matrix)) {
            // If no evaluations exist, assign equal scores
            $equalScore = 1.0 / $n;
            return array_combine($candidateIds, array_fill(0, $n, $equalScore));
        }

        return $this->calculateEigenvectorWeights($matrix, $candidateIds);
    }

    /**
     * Build comparison matrix from pairwise comparisons.
     *
     * @param Collection $items
     * @param string $comparisonClass
     * @return array
     */
    public function buildComparisonMatrix(Collection $items, string $comparisonClass): array
    {
        $n = $items->count();
        $matrix = [];
        $itemIds = $items->pluck('id')->toArray();
        
        foreach ($itemIds as $i => $itemAId) {
            $matrix[$i] = [];
            foreach ($itemIds as $j => $itemBId) {
                if ($i === $j) {
                    $matrix[$i][$j] = 1.0;
                } else {
                    // Get average comparison value from all users
                    $comparison = $comparisonClass::where('criterion_a_id', $itemAId)
                        ->where('criterion_b_id', $itemBId)
                        ->avg('comparison_value');
                    
                    if ($comparison !== null) {
                        $matrix[$i][$j] = (float) $comparison;
                    } else {
                        // Check reverse comparison
                        $reverseComparison = $comparisonClass::where('criterion_a_id', $itemBId)
                            ->where('criterion_b_id', $itemAId)
                            ->avg('comparison_value');
                        
                        $matrix[$i][$j] = $reverseComparison ? 1.0 / (float) $reverseComparison : 1.0;
                    }
                }
            }
        }

        return $matrix;
    }

    /**
     * Calculate eigenvector weights using the geometric mean method.
     *
     * @param array $matrix
     * @param array $itemIds
     * @return array
     */
    public function calculateEigenvectorWeights(array $matrix, array $itemIds): array
    {
        $n = count($matrix);
        $weights = [];
        
        // Calculate geometric mean for each row
        for ($i = 0; $i < $n; $i++) {
            $product = 1.0;
            for ($j = 0; $j < $n; $j++) {
                $product *= $matrix[$i][$j];
            }
            $weights[$i] = pow($product, 1.0 / $n);
        }
        
        // Normalize weights
        $sum = array_sum($weights);
        if ($sum > 0) {
            for ($i = 0; $i < $n; $i++) {
                $weights[$i] /= $sum;
            }
        }
        
        // Map to item IDs
        $result = [];
        for ($i = 0; $i < $n; $i++) {
            $result[$itemIds[$i]] = $weights[$i];
        }
        
        return $result;
    }

    /**
     * Calculate consistency ratio for a comparison matrix.
     *
     * @param array $matrix
     * @return float
     */
    public function calculateConsistencyRatio(array $matrix): float
    {
        $n = count($matrix);
        if ($n < 3) return 0.0;
        
        // Random consistency index values
        $ri = [0, 0, 0.58, 0.90, 1.12, 1.24, 1.32, 1.41, 1.45, 1.49];
        
        // Calculate lambda max (simplified approximation)
        $weights = array_values($this->calculateEigenvectorWeights($matrix, array_keys($matrix)));
        $weightedSum = array_fill(0, $n, 0);
        
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $weightedSum[$i] += $matrix[$j][$i] * $weights[$j];
            }
        }
        
        $lambdaMax = 0;
        for ($i = 0; $i < $n; $i++) {
            if ($weights[$i] !== 0) {
                $lambdaMax += $weightedSum[$i] / $weights[$i];
            }
        }
        $lambdaMax /= $n;
        
        $ci = ($lambdaMax - $n) / ($n - 1);
        $cr = $n < count($ri) ? $ci / $ri[$n - 1] : 0;
        
        return $cr;
    }
}