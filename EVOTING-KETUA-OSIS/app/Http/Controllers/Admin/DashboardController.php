<?php

namespace App\Http\Controllers\Admin;

use App\Models\Vote;
use App\Models\Candidate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Voter;

class DashboardController extends Controller
{
    public function index() {
        $totalCandidates = Candidate::count();
        $totalVotes = Vote::count();
        $totalStudents = Voter::count();
        $participation = $totalCandidates > 0 ? round($totalVotes / $totalStudents * 100, 2) : 0;
        return view('admin.dashboard', compact('totalCandidates', 'totalVotes', 'totalStudents', 'participation'));
    }
}
