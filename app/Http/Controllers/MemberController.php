<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use App\Services\MemberService;
use App\Repositories\MemberRepository;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MemberController extends Controller
{
    use AuthorizesRequests;

    /**
     * Constructor
     */
    public function __construct(
        private MemberRepository $memberRepo,
        private MemberService $memberService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = [
            'status' => $request->get('status'),
            'search' => $request->get('search'),
        ];

        $members = $this->memberService->getMembers(15, $filters);

        return view('dashboard.member.index', compact('members'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        $this->authorize('view', $member);
        $details = $this->memberService->getMemberDetails($member->id);

        return view('dashboard.member.show', compact('member', 'details'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        $this->authorize('update', $member);

        return view('dashboard.member.edit', compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        $this->authorize('update', $member);

        $validated = $request->validate([
            'nomor_identitas' => 'required|unique:members,nomor_identitas,' . $member->id,
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif,suspended',
        ]);

        $this->memberRepo->update($member->id, $validated);

        return redirect()->route('members.show', $member)
            ->with('success', 'Member berhasil diupdate');
    }
}
