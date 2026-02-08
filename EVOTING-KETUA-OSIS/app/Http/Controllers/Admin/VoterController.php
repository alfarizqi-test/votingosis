<?php

namespace App\Http\Controllers\Admin;

use App\Models\Voter;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVoterRequest;

class VoterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $voters = Voter::all();

        return view('admin.voter.index', compact('voters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('admin.voter.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Voter::create([
            'name' => $request->name,
            'nis' => $request->nis,
            'token' => Str::random(22),
            'is_voted' => false,
        
        ]);

        return redirect()->route('admin.voters')->with('success', 'Siswa Berhasil Dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Voter $voter)
    {
        $voter->delete();

        return redirect()->route('admin.voters')->with('success', 'Siswa berhasil dihapus');
    }
}
