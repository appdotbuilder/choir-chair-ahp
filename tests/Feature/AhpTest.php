<?php

use App\Models\Candidate;
use App\Models\Criterion;
use App\Models\Evaluation;
use App\Models\User;
use App\Services\AhpService;

beforeEach(function () {
    $this->seed();
});

test('homepage displays ahp interface', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->component('welcome')
        ->has('candidates')
        ->has('criteria')
        ->has('results')
        ->has('ahpScale')
    );
});

test('authenticated user can submit evaluation', function () {
    $user = User::factory()->create();
    $candidate1 = Candidate::first();
    $candidate2 = Candidate::skip(1)->first();
    $criterion = Criterion::first();

    $response = $this->actingAs($user)->post('/evaluations', [
        'criterion_id' => $criterion->id,
        'candidate_a_id' => $candidate1->id,
        'candidate_b_id' => $candidate2->id,
        'comparison_value' => 5,
    ]);

    $response->assertRedirect();
    
    expect(Evaluation::where([
        'user_id' => $user->id,
        'criterion_id' => $criterion->id,
        'candidate_a_id' => $candidate1->id,
        'candidate_b_id' => $candidate2->id,
        'comparison_value' => 5,
    ])->exists())->toBeTrue();
});

test('guest cannot submit evaluation', function () {
    $candidate1 = Candidate::first();
    $candidate2 = Candidate::skip(1)->first();
    $criterion = Criterion::first();

    $response = $this->post('/evaluations', [
        'criterion_id' => $criterion->id,
        'candidate_a_id' => $candidate1->id,
        'candidate_b_id' => $candidate2->id,
        'comparison_value' => 5,
    ]);

    $response->assertRedirect('/login');
});

test('ahp service calculates scores', function () {
    $user = User::factory()->create();
    $candidates = Candidate::take(3)->get();
    $criterion = Criterion::first();

    // Create some evaluations
    Evaluation::create([
        'user_id' => $user->id,
        'criterion_id' => $criterion->id,
        'candidate_a_id' => $candidates[0]->id,
        'candidate_b_id' => $candidates[1]->id,
        'comparison_value' => 3,
    ]);

    Evaluation::create([
        'user_id' => $user->id,
        'criterion_id' => $criterion->id,
        'candidate_a_id' => $candidates[0]->id,
        'candidate_b_id' => $candidates[2]->id,
        'comparison_value' => 5,
    ]);

    $ahpService = new AhpService();
    $results = $ahpService->calculateFinalScores();

    expect($results)->toBeArray();
    expect($results)->not->toBeEmpty();
    expect($results[0])->toHaveKeys(['name', 'score']);
});

test('evaluation validation works', function () {
    $user = User::factory()->create();

    // Test missing data
    $response = $this->actingAs($user)->post('/evaluations', []);
    $response->assertSessionHasErrors(['criterion_id', 'candidate_a_id', 'candidate_b_id', 'comparison_value']);

    // Test same candidates
    $candidate = Candidate::first();
    $criterion = Criterion::first();
    
    $response = $this->actingAs($user)->post('/evaluations', [
        'criterion_id' => $criterion->id,
        'candidate_a_id' => $candidate->id,
        'candidate_b_id' => $candidate->id,
        'comparison_value' => 5,
    ]);
    $response->assertSessionHasErrors(['candidate_b_id']);

    // Test invalid comparison value
    $candidate1 = Candidate::first();
    $candidate2 = Candidate::skip(1)->first();
    
    $response = $this->actingAs($user)->post('/evaluations', [
        'criterion_id' => $criterion->id,
        'candidate_a_id' => $candidate1->id,
        'candidate_b_id' => $candidate2->id,
        'comparison_value' => 15,
    ]);
    $response->assertSessionHasErrors(['comparison_value']);
});