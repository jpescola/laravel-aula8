<?php

namespace App\Http\Controllers;

use App\Http\Requests\MemberRequest;
use App\Models\Member;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Member::with('plan')
            ->when(
                $request->firstname,
                fn($q) =>
                $q->where('firstname', 'like', "%{$request->firstname}%")
            )
            ->when(
                $request->lastname,
                fn($q) =>
                $q->where('lastname', 'like', "%{$request->lastname}%")
            )
            ->when(
                $request->plan_id,
                fn($q) =>
                $q->where('plan_id', $request->plan_id)
            );

        $members = $query->paginate(10)->withQueryString();

        $plans = Plan::all();

        return view('members.index', compact('members', 'plans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $plans = Plan::all();
        return view('members.create', compact('plans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MemberRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('members', 'public');
            $data['photo'] = $path;
        }
        Member::create($data);
        return redirect()->route('members.index')->with('sucess', 'Membro cadastrado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $member = Member::findOrFail($id);
        $plans = Plan::all();
        return view('members.edit', compact('member', 'plans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MemberRequest $request, Member $member)
    {
        $data = $request->validated();
        if ($request->hasFile('photo')) {

            //apagar antiga
            if ($member->photo) {
                Storage::disk('public')->delete($member->photo);
            }

            $path = $request->file('photo')->store('members', 'public');
            $data['photo'] = $path;
        }
        $member->update($data);
        return redirect()->route('members.index')->with('success', 'Membro atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()->route('members.index');
    }
}
