<?php
namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use App\Http\Requests\StoreMembershipPlanRequest;
use App\Http\Requests\UpdateMembershipPlanRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MembershipPlanController extends Controller
{


    public function index()
    {
        $membershipPlans = MembershipPlan::get([
            'id',
            'name',
            'description',
            'monthly_price'
        ]);
        return view('membership-plans.index', compact('membershipPlans'));
    }
    
    public function create()
    {
        return view('membership-plans.create');
    }

    public function store(StoreMembershipPlanRequest $request)
    {
        $validated = $request->validated();

        MembershipPlan::create($validated);

        return redirect()->route('membership-plans.index')->with('success', 'Plan created successfully.');
    }

    public function edit(MembershipPlan $membershipPlan)
    {
        return view('membership-plans.edit', compact('membershipPlan'));
    }

    public function update(UpdateMembershipPlanRequest $request, MembershipPlan $membershipPlan)
    {
        $validated = $request->validated();

        $membershipPlan->update($validated);

        return redirect()->route('membership-plans.index')->with('success', 'Plan updated successfully.');
    }

    public function destroy(MembershipPlan $membershipPlan)
    {
        $membershipPlan->delete();
        return redirect()->route('membership-plans.index')->with('success', 'Plan deleted successfully.');
    }
}