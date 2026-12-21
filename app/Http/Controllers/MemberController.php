<?php

namespace App\Http\Controllers;

use App\Http\Requests\MemberRequest;
use App\Models\Member;
use App\Models\Team;
use App\Search\MemberSearch;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, MemberSearch $memberSearch)
    {
        $data = $memberSearch->search($request);

        return view('backend.member.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teams=Team::where('status',1)->get();
        return view('backend.member.create',compact('teams'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MemberRequest $request)
    {
        $member = new Member();
        $member->team_id = $request->team_id;
        $member->name = $request->name;
        $member->email = $request->email;
        $member->designation = $request->designation;
        $member->phone = $request->phone;
        $member->status = 1;
        $member->save();
        return redirect()->route('member.index')->with('success', 'Member created successfully.');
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
        $data = Member::findOrFail($id);
        $teams = Team::all();

        return view('backend.member.edit', compact('data', 'teams'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MemberRequest $request, string $id)
    {
        $member = Member::findOrFail($id);
        $member->team_id = $request->team_id;
        $member->name = $request->name;
        $member->email = $request->email;
        $member->designation = $request->designation;
        $member->phone = $request->phone;
        $member->status = $request->status;
        $member->save();
        return redirect()->route('member.index')->with('success', 'Member updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
