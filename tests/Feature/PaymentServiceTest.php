<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Member;
use App\Models\MembershipPlan;
use App\Models\User;
use App\Services\PaymentService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $paymentService;
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->paymentService = new PaymentService();
        $this->user = User::factory()->create();
    }

    public function test_it_processes_payment_successfully_and_extends_subscription()
    {
        // Arrange
        $plan = MembershipPlan::create([
            'name' => 'Monthly Plan',
            'description' => 'Test',
            'monthly_price' => 100000,
        ]);

        $joinDate = Carbon::now()->subDays(5);
        $initialEndDate = $joinDate->copy()->addMonth();
        
        $member = Member::create([
            'name' => 'John Doe',
            'phone' => '081234567890',
            'join_date' => $joinDate->toDateString(),
            'subscription_end_date' => $initialEndDate->toDateString(),
            'membership_plan_id' => $plan->id,
            'status' => 'active'
        ]);

        $invoice = Invoice::create([
            'member_id' => $member->id,
            'invoice_number' => 'INV-001',
            'billing_month' => Carbon::now()->startOfMonth()->toDateString(),
            'package_price' => 100000,
            'tax_amount' => 11000,
            'total_amount' => 111000,
            'status' => 'unpaid'
        ]);

        // Act
        $result = $this->paymentService->processPayment($invoice, 'transfer', $this->user->id);

        // Assert
        $this->assertTrue($result);
        
        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'status' => 'paid'
        ]);

        $this->assertDatabaseHas('payments', [
            'invoice_id' => $invoice->id,
            'member_id' => $member->id,
            'amount' => 111000,
            'payment_method' => 'transfer',
            'processed_by' => $this->user->id
        ]);

        $member->refresh();
        $this->assertEquals('active', $member->status);
        
        $expectedEndDate = $initialEndDate->copy()->addMonth()->toDateString();
        $this->assertEquals($expectedEndDate, $member->subscription_end_date->toDateString());
    }

    public function test_it_throws_exception_if_invoice_is_already_paid()
    {
        // Arrange
        $plan = MembershipPlan::create([
            'name' => 'Monthly Plan',
            'description' => 'Test',
            'monthly_price' => 100000,
        ]);

        $member = Member::create([
            'name' => 'John Doe',
            'phone' => '081234567890',
            'join_date' => now()->toDateString(),
            'membership_plan_id' => $plan->id,
            'status' => 'active'
        ]);

        $invoice = Invoice::create([
            'member_id' => $member->id,
            'invoice_number' => 'INV-001',
            'billing_month' => Carbon::now()->startOfMonth()->toDateString(),
            'package_price' => 100000,
            'tax_amount' => 11000,
            'total_amount' => 111000,
            'status' => 'paid' // Already paid
        ]);

        // Assert
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Invoice is already paid.');

        // Act
        $this->paymentService->processPayment($invoice, 'cash', $this->user->id);
    }
}
