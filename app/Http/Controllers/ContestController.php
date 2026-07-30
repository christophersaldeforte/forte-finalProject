<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\Contestant;
use App\Models\Criterion;
use App\Models\Exposure;
use App\Models\Judge;
use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ContestController extends Controller
{
    public function index()
    {
        $contests = Contest::latest()->get();

        return view('contests.index', compact('contests'));
    }

    public function create()
    {
        return view('contests.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'contest_type' => 'required|in:single,double,group',
            'number_of_judges' => 'required|integer|min:1',
            'number_of_contestants' => 'required|integer|min:1',
            'tabulator_name' => 'nullable|string|max:255',
        ]);

        $contest = Contest::create($data);
        Session::flash('success', 'Contest created successfully.');

        return redirect()->route('contests.show', $contest);
    }

    public function show(Contest $contest)
    {
        $contest->load(['exposures.criteria', 'contestants', 'judges']);

        return view('contests.show', compact('contest'));
    }

    public function tabulate(Contest $contest)
    {
        $contest->load(['exposures.criteria', 'contestants', 'judges']);
        $exposure = $contest->exposures->first();

        $totals = [];
        if ($exposure) {
            $totals = $contest->scores()
                ->where('exposure_id', $exposure->id)
                ->get()
                ->groupBy('contestant_id')
                ->map(fn ($group) => $group->sum('final_score'))
                ->toArray();
        }

        return view('contests.tabulate', compact('contest', 'exposure', 'totals'));
    }

    public function storeExposure(Contest $contest, Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'order' => 'required|integer|min:1',
            'is_final' => 'nullable|boolean',
            'carry_over_percentage' => 'nullable|numeric',
            'top_n_qualifiers' => 'nullable|integer|min:0',
        ]);

        $data['is_final'] = $data['is_final'] ?? false;
        $data['carry_over_percentage'] = $data['carry_over_percentage'] ?? 0;
        $data['top_n_qualifiers'] = $data['top_n_qualifiers'] ?? 0;

        $contest->exposures()->create($data);

        return back();
    }

    public function storeContestant(Contest $contest, Request $request)
    {
        $data = $request->validate([
            'number' => 'required|integer|min:1',
            'name' => 'required|string|max:255',
            'second_name' => 'nullable|string|max:255',
            'team_name' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:20',
        ]);

        $contest->contestants()->create($data);

        return back();
    }

    public function storeJudge(Contest $contest, Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'access_code' => 'required|string|max:255|unique:judges',
        ]);

        $contest->judges()->create($data);

        return back();
    }

    public function storeCriterion(Exposure $exposure, Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'weight_percentage' => 'nullable|numeric',
            'min_score' => 'nullable|numeric',
            'max_score' => 'nullable|numeric',
            'sort_order' => 'nullable|integer|min:1',
        ]);

        $exposure->criteria()->create($data);

        return back();
    }

    public function submitScores(Contest $contest, Request $request)
    {
        $request->validate([
            'judge_id' => 'required|exists:judges,id',
            'exposure_id' => 'required|exists:exposures,id',
            'scores' => 'required|array',
        ]);

        foreach ($request->input('scores', []) as $contestantId => $scoreInput) {
            if (is_array($scoreInput)) {
                foreach ($scoreInput as $criterionId => $scoreValue) {
                    if (! is_numeric($scoreValue)) {
                        continue;
                    }

                    $criterion = Criterion::find($criterionId);
                    if (! $criterion) {
                        continue;
                    }

                    $finalScore = $scoreValue * ($criterion->weight_percentage / 100);

                    Score::create([
                        'contest_id' => $contest->id,
                        'exposure_id' => $request->input('exposure_id'),
                        'contestant_id' => $contestantId,
                        'judge_id' => $request->input('judge_id'),
                        'criteria_id' => $criterion->id,
                        'score_value' => $scoreValue,
                        'final_score' => $finalScore,
                    ]);
                }

                continue;
            }

            if (! is_numeric($scoreInput)) {
                continue;
            }

            Score::create([
                'contest_id' => $contest->id,
                'exposure_id' => $request->input('exposure_id'),
                'contestant_id' => $contestantId,
                'judge_id' => $request->input('judge_id'),
                'criteria_id' => null,
                'score_value' => $scoreInput,
                'final_score' => $scoreInput,
            ]);
        }

        return back();
    }
}
