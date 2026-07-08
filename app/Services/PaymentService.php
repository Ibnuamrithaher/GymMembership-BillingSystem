<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Member;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    /**
     * Process invoice payment and extend member subscription.
     *
     * @param Invoice $invoice
     * @param string $paymentMethod
     * @param int $processedByUserId
     * @return bool
     * @throws \Exception
     */
    public function processPayment(Invoice $invoice, string $paymentMethod, int $processedByUserId)
    {
        return DB::transaction(function () use ($invoice, $paymentMethod, $processedByUserId) {
            $lockedInvoice = Invoice::select(['id', 'status', 'member_id', 'total_amount'])
                ->where('id', $invoice->id)
                ->lockForUpdate()
                ->first();

            if ($lockedInvoice->status === 'paid') {
                throw new \Exception('Invoice is already paid.');
            }

            // Lock member to update subscription safely
            $member = Member::where('id', $lockedInvoice->member_id)->lockForUpdate()->first();
            $member->load('membershipPlan');

            Payment::create([
                'invoice_id' => $lockedInvoice->id,
                'member_id' => $lockedInvoice->member_id,
                'amount' => $lockedInvoice->total_amount,
                'payment_date' => now(),
                'payment_method' => $paymentMethod,
                'processed_by' => $processedByUserId,
            ]);

            $lockedInvoice->update(['status' => 'paid']);

            // Extend subscription based on plan duration (default to 1 month if not set)
            $duration = $member->membershipPlan->duration_in_months ?? 1;

            $endDate = $member->subscription_end_date 
                ? $member->subscription_end_date->copy()->addMonths($duration) 
                : $member->join_date->copy()->addMonths($duration);

            $member->update([
                'subscription_end_date' => $endDate->toDateString(),
                'status' => 'active'
            ]);

            return true;
        });
    }
}
