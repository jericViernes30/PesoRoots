<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFamilyMemberRequest;
use App\Models\FamilyMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FamilyMemberController extends Controller
{
    public function index(): View
    {
        $familyMembers = FamilyMember::query()
            ->latest()
            ->latest('id')
            ->paginate(8);

        return view('family-members.index', [
            'familyMembers' => $familyMembers,
        ]);
    }

    public function store(StoreFamilyMemberRequest $request): RedirectResponse
    {
        FamilyMember::create($request->validated());

        return redirect()
            ->route('family-members.index')
            ->with('status', 'Family member registered successfully.');
    }
}
