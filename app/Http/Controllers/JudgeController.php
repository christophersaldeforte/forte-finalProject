<?php

namespace App\Http\Controllers;

use App\Models\Contest;
use App\Models\Judge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class JudgeController extends Controller
{
    public function loginForm()
    {
        return view('judge.login');
    }

    public function login(Request $request)
    {
        $judge = Judge::where('access_code', $request->input('access_code'))->first();

        if (! $judge) {
            Session::flash('error', 'Invalid access code.');

            return redirect()->back();
        }

        session(['judge_id' => $judge->id]);

        return redirect()->route('judge.score');
    }

    public function scorePage()
    {
        $judgeId = session('judge_id');
        $judge = Judge::find($judgeId);

        if (! $judge) {
            return redirect()->route('judge.login');
        }

        $contest = $judge->contest;
        $contest->load(['exposures', 'contestants']);
        $exposure = $contest->exposures->first();

        return view('judge.score', compact('contest', 'judge', 'exposure'));
    }

    public function submitScore(Request $request)
    {
        $judgeId = session('judge_id');
        $judge = Judge::find($judgeId);

        if (! $judge) {
            return redirect()->route('judge.login');
        }

        $request->validate([
            'exposure_id' => 'required|exists:exposures,id',
            'scores' => 'required|array',
        ]);

        foreach ($request->input('scores', []) as $contestantId => $score) {
            $judge->contest->scores()->create([
                'exposure_id' => $request->input('exposure_id'),
                'contestant_id' => $contestantId,
                'judge_id' => $judge->id,
                'criteria_id' => null,
                'score_value' => $score,
                'final_score' => $score,
            ]);
        }

        Session::flash('success', 'Scores submitted successfully.');

        return redirect()->back();
    }

    public function logout()
    {
        session()->forget('judge_id');

        return redirect()->route('judge.login');
    }
}
