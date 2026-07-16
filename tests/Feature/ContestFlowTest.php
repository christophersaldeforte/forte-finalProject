<?php

namespace Tests\Feature;

use App\Models\Contest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContestFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_contest_and_judge_scoring_flow_work(): void
    {
        $response = $this->post('/contests', [
            'name' => 'Miss CCDI 2026',
            'contest_type' => 'single',
            'number_of_judges' => 2,
            'number_of_contestants' => 2,
            'tabulator_name' => 'Freddie Ric',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contests', ['name' => 'Miss CCDI 2026']);

        $contest = Contest::latest()->first();

        $this->post("/contests/{$contest->id}/exposures", [
            'title' => 'Preliminary',
            'order' => 1,
            'is_final' => false,
            'carry_over_percentage' => 0,
            'top_n_qualifiers' => 0,
        ])->assertRedirect();

        $this->post("/contests/{$contest->id}/contestants", [
            'number' => 1,
            'name' => 'Maria',
        ])->assertRedirect();

        $this->post("/contests/{$contest->id}/contestants", [
            'number' => 2,
            'name' => 'Liza',
        ])->assertRedirect();

        $this->post("/contests/{$contest->id}/judges", [
            'name' => 'Judge One',
            'access_code' => 'ABC123',
        ])->assertRedirect();

        $this->post("/contests/{$contest->id}/judges", [
            'name' => 'Judge Two',
            'access_code' => 'XYZ789',
        ])->assertRedirect();

        $this->get("/contests/{$contest->id}/tabulate")->assertStatus(200);

        $this->post('/judge/login', [
            'access_code' => 'ABC123',
        ])->assertRedirect('/judge/score');

        $this->get('/judge/score')->assertStatus(200);
    }
}
