<?php

namespace App\Http\Controllers;

use App\Models\Appraisal;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AppraisalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role.permission:appraisal.manage')->only(['index', 'show']);
        $this->middleware('role.permission:appraisal.create')->only(['create', 'store']);
        $this->middleware('role.permission:appraisal.edit')->only(['edit', 'update']);
        $this->middleware('role.permission:appraisal.delete')->only(['destroy']);
    }

    /**
     * Display a listing of appraisals with Departmental KPIs.
     */
    public function index()
    {
        // Fetch appraisals with eager loading
        $appraisals = Appraisal::with(['staff', 'reviewer'])
            ->orderBy('review_date', 'desc')
            ->paginate(15);

        // Intelligence KPIs: Calculate Department Health
        $kpis = [
            'avg_org_score'  => Appraisal::avg('final_score') ?? 0,
            'total_reviews'  => Appraisal::count(),
            'top_performers' => Appraisal::where('final_score', '>=', 8.5)->count(),
            'needs_growth'   => Appraisal::where('final_score', '<', 5.0)->count(),
        ];
        $setting = Setting::first();

        return view('hrm.appraisal.index', compact('appraisals', 'kpis', 'setting'));
    }

    /**
     * Show the interactive radar-chart form.
     */
    public function create()
    {
        $staffs = Staff::where('status', 'active')->get();
        $setting = Setting::first();

        return view('hrm.appraisal.create', compact('staffs', 'setting'));
    }

    /**
     * Store appraisal with auto-calculated metrics.
     */
    public function store(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'period'   => 'required|string|max:255',
            'technical_skill' => 'required|integer|min:1|max:10',
            'communication'   => 'required|integer|min:1|max:10',
            'teamwork'        => 'required|integer|min:1|max:10',
            'reliability'     => 'required|integer|min:1|max:10',
        ]);

        $final_score = $this->calculateFinalScore($request);
        $rating_label = $this->determineLabel($final_score);

        Appraisal::create(array_merge($request->all(), [
            'reviewer_id'  => Auth::id(),
            'review_date'  => now(),
            'final_score'  => $final_score,
            'rating_label' => $rating_label
        ]));

        return redirect()->route('appraisal.index')->with('success', 'Performance intelligence committed.');
    }

    /**
     * Show the detailed Performance Dashboard for an employee.
     */
    public function show(Appraisal $appraisal)
    {
        $appraisal->load(['staff', 'reviewer']);
        $setting = Setting::first();

        // Intelligence: Pull previous review for comparison (Trend Analysis)
        $previousReview = Appraisal::where('staff_id', $appraisal->staff_id)
            ->where('id', '<', $appraisal->id)
            ->orderBy('id', 'desc')
            ->first();

        return view('hrm.appraisal.show', compact('appraisal', 'previousReview', 'setting'));
    }

    public function edit(Appraisal $appraisal)
    {
        $staffs = Staff::all();
        $setting = Setting::first();

        return view('hrm.appraisal.edit', compact('appraisal', 'staffs', 'setting'));
    }

    public function update(Request $request, Appraisal $appraisal)
    {
        $request->validate([
            'period' => 'required|string',
            'technical_skill' => 'required|integer|min:1|max:10',
            'communication'   => 'required|integer|min:1|max:10',
            'teamwork'        => 'required|integer|min:1|max:10',
            'reliability'     => 'required|integer|min:1|max:10',
        ]);

        $final_score = $this->calculateFinalScore($request);
        $rating_label = $this->determineLabel($final_score);

        $appraisal->update(array_merge($request->all(), [
            'final_score'  => $final_score,
            'rating_label' => $rating_label
        ]));

        return redirect()->route('appraisal.index')->with('success', 'Performance ledger updated.');
    }

    public function destroy(Appraisal $appraisal)
    {
        $appraisal->delete();
        return redirect()->route('appraisal.index')->with('success', 'Record purged.');
    }

    /**
     * Internal Helper Logic: Calculate Average
     */
    private function calculateFinalScore($request)
    {
        $scores = [
            $request->technical_skill,
            $request->communication,
            $request->teamwork,
            $request->reliability
        ];
        return array_sum($scores) / count($scores);
    }

    /**
     * Internal Helper Logic: Labels
     */
    private function determineLabel($score)
    {
        if ($score >= 9.0) return 'Outstanding';
        if ($score >= 7.5) return 'Exceeds Expectations';
        if ($score >= 5.0) return 'Meets Expectations';
        return 'Needs Improvement';
    }
}
