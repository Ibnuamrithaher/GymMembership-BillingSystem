<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\MembershipPlan;
use App\Services\BillingService;
use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $members = Member::with('membershipPlan:id,name')
            ->select(['id', 'name', 'phone', 'join_date', 'status', 'membership_plan_id'])
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "{$search}%")
                             ->orWhere('phone', 'like', "{$search}%");
            })
            ->latest()
            ->paginate(7)
            ->appends(['search' => $search]);

        return view('members.index', compact('members', 'search'));
    }

    public function create()
    {
        $membershipPlans = MembershipPlan::select(['id', 'name'])->get();
        return view('members.create', compact('membershipPlans'));
    }

    public function store(StoreMemberRequest $request, BillingService $billingService)
    {
        $member = Member::create($request->validated());
        
        $member->load('membershipPlan');
        $billingService->generateBulk(collect([$member]));

        return redirect()->route('members.index')->with('success', 'Member created and initial invoice generated successfully.');
    }

    public function show(Member $member)
    {
        $member->load(['membershipPlan:id,name']);
        
        $invoices = $member->invoices()
            ->select(['id', 'member_id', 'invoice_number', 'billing_month', 'total_amount', 'status'])
            ->paginate(5);
            
        return view('members.show', compact('member', 'invoices'));
    }

    public function edit(Member $member)
    {
        $membershipPlans = MembershipPlan::select(['id', 'name'])->get();
        return view('members.edit', compact('member', 'membershipPlans'));
    }

    public function update(UpdateMemberRequest $request, Member $member)
    {
        $member->update($request->validated());

        return redirect()->route('members.index')->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('members.index')->with('success', 'Member deleted successfully.');
    }
}
