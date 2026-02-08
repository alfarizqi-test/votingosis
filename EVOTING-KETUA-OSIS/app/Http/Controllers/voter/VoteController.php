<?php

namespace App\Http\Controllers\Voter;

use App\Models\Vote;
use App\Models\Candidate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class VoteController extends Controller
{
   public function index() {

      $candidates = Candidate::all();
    return view('voter.dashboard', compact('candidates'));
   }

   public function store( Candidate $candidate) {
       if(Vote::where('', Auth::id())->exists()) {
        return redirect()->back()->with('error', 'Ada sudah melakukan voting');
   }

   Vote::create([
    'candidate_id' => $candidate->id,
   ]);

   return redirect()->back()->with('success', 'Voting berhasil dilakukan');
}
}
