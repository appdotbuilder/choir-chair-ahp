<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEvaluationRequest;
use App\Models\Candidate;
use App\Models\Criterion;
use App\Models\CriteriaComparison;
use App\Models\Evaluation;
use App\Services\AhpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AhpController extends Controller
{
    /**
     * The AHP service instance.
     */
    protected AhpService $ahpService;

    /**
     * Create a new controller instance.
     */
    public function __construct(AhpService $ahpService)
    {
        $this->ahpService = $ahpService;
    }

    /**
     * Display the main AHP interface.
     */
    public function index()
    {
        $candidates = Candidate::active()->orderBy('name')->get();
        $criteria = Criterion::active()->orderBy('name')->get();
        $results = $this->ahpService->calculateFinalScores();
        
        // Get user's existing evaluations if authenticated
        $userEvaluations = [];
        $userCriteriaComparisons = [];
        
        if (Auth::check()) {
            $userEvaluations = Evaluation::where('user_id', Auth::id())
                ->get()
                ->groupBy(['criterion_id', 'candidate_a_id']);
                
            $userCriteriaComparisons = CriteriaComparison::where('user_id', Auth::id())
                ->get()
                ->keyBy(function ($item) {
                    return $item->criterion_a_id . '_' . $item->criterion_b_id;
                });
        }

        return Inertia::render('welcome', [
            'candidates' => $candidates,
            'criteria' => $criteria,
            'results' => $results,
            'userEvaluations' => $userEvaluations,
            'userCriteriaComparisons' => $userCriteriaComparisons,
            'ahpScale' => [
                ['value' => 1, 'label' => 'Equal Importance', 'description' => 'Two activities contribute equally to the objective'],
                ['value' => 2, 'label' => 'Weak or slight', 'description' => 'Experience and judgment slightly favor one activity'],
                ['value' => 3, 'label' => 'Moderate Importance', 'description' => 'Experience and judgment strongly favor one activity'],
                ['value' => 4, 'label' => 'Moderate plus', 'description' => 'One activity is favored very strongly'],
                ['value' => 5, 'label' => 'Strong Importance', 'description' => 'One activity is favored very strongly'],
                ['value' => 6, 'label' => 'Strong plus', 'description' => 'One activity is strongly favored'],
                ['value' => 7, 'label' => 'Very Strong', 'description' => 'An activity is very strongly dominant'],
                ['value' => 8, 'label' => 'Very, very strong', 'description' => 'The evidence favoring one activity is of highest possible order'],
                ['value' => 9, 'label' => 'Extreme Importance', 'description' => 'The evidence favoring one activity is of highest possible order'],
            ],
        ]);
    }

    /**
     * Store a candidate evaluation.
     */
    public function store(StoreEvaluationRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        // Check if evaluation already exists and update, or create new
        Evaluation::updateOrCreate(
            [
                'user_id' => $data['user_id'],
                'criterion_id' => $data['criterion_id'],
                'candidate_a_id' => $data['candidate_a_id'],
                'candidate_b_id' => $data['candidate_b_id'],
            ],
            ['comparison_value' => $data['comparison_value']]
        );

        return redirect()->back()->with('success', 'Evaluation saved successfully.');
    }


}