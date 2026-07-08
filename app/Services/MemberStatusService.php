<?php

namespace App\Services;

use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class MemberStatusService
{
    /**
     * Check and update member subscription status based on subscription_end_date.
     *
     * @param Carbon|null $date The date to check against (defaults to today)
     * @return int Number of members suspended
     */
    public function checkAndUpdateStatus(Carbon $date = null)
    {
        $date = $date ?? now();
        $dateString = $date->toDateString();

        // Get members who are active but their subscription end date has passed
        $membersToSuspend = Member::where('status', 'active')
            ->whereNotNull('subscription_end_date')
            ->where('subscription_end_date', '<', $dateString)
            ->get();

        $count = $membersToSuspend->count();

        if ($count > 0) {
            Member::whereIn('id', $membersToSuspend->pluck('id'))->update(['status' => 'suspend']);
            
            foreach ($membersToSuspend as $member) {
                Log::info("Member suspended: {$member->name} (ID: {$member->id}). End date was: {$member->subscription_end_date}");
            }
        }

        return $count;
    }
}
