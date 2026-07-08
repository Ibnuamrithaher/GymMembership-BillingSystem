<?php

namespace App\Services;

use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BillingService
{

    public function generateBulk($members, Carbon $date = null)
    {
        if ($members->isEmpty()) {
            return 0;
        }

        $currentMonth = $date ? $date->copy()->startOfMonth() : Carbon::now()->startOfMonth();
        $membersIds = $members->pluck('id')->toArray();

        $existingInvoiceMemberIds = Invoice::whereIn('member_id', $membersIds)
            ->where('billing_month', $currentMonth->format('Y-m-d'))
            ->pluck('member_id')
            ->toArray();
        
        $membersToBill = $members->reject(fn($member) => in_array($member->id, $existingInvoiceMemberIds));

        if ($membersToBill->isEmpty()) {
            return 0;
        }

        $year = $currentMonth->format('Y');
        $month = $currentMonth->format('m');
        $invoiceData = [];
        $count = 0;

        DB::transaction(function () use ($membersToBill, $year, $month, $currentMonth, &$invoiceData, &$count) {
          $lastInvoice = Invoice::where('invoice_number', 'LIKE', "INV/{$year}/{$month}/%")
            ->lockForUpdate()
            ->orderBy('invoice_number', 'desc')
            ->first();

            $nextSequence = 1;
            
            if ($lastInvoice) {
              $parts = explode('/', $lastInvoice->invoice_number);
              $nextSequence = intval(end($parts)) + 1;
            }

            
            foreach ($membersToBill as $member) {
              if ($member->status !== 'active' || ($member->subscription_end_date !== null && $member->subscription_end_date < $currentMonth)) {
                  continue;
              }

              $invoiceNumber = "INV/{$year}/{$month}/" . str_pad($nextSequence, 3, '0', STR_PAD_LEFT);
              $taxAmount = $member->membershipPlan->monthly_price * 0.11;
              $totalAmount = $member->membershipPlan->monthly_price + $taxAmount;

              $invoiceData[] = [
                'invoice_number' => $invoiceNumber,
                'member_id' => $member->id,
                'billing_month' => $currentMonth->format('Y-m-d'),
                'package_price' => $member->membershipPlan->monthly_price,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'status' => 'unpaid',
                'created_at' => now(),
                'updated_at' => now(),
              ];

              $nextSequence++;
              $count++;
            }

            if (!empty($invoiceData)) {
              foreach (array_chunk($invoiceData, 500) as $chunk) {
                Invoice::insert($chunk);
              }
            }
        });

        return $count;
    } 
}