<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Member;
use App\Models\MembershipPlan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;
    
    protected function setUp(): void
    {
        parent::setUp();
        // Since we don't know the exact role implementation,
        // we'll just create a user. If the 'admin' middleware checks a role column,
        // we will set it here just in case.
        $this->adminUser = User::factory()->create();
        // Fallback for custom role columns if they exist
        try {
            $this->adminUser->role = 'admin';
            $this->adminUser->save();
        } catch (\Exception $e) {
            // Ignore if role column doesn't exist
        }
    }

    public function test_admin_can_pay_invoice()
    {
        // Arrange
        $plan = MembershipPlan::create([
            'name' => 'Monthly Plan',
            'description' => 'Test',
            'monthly_price' => 100000,
        ]);

        $joinDate = Carbon::now()->subDays(5);
        
        $member = Member::create([
            'name' => 'John Doe',
            'phone' => '081234567890',
            'join_date' => $joinDate->toDateString(),
            'subscription_end_date' => $joinDate->copy()->addMonth()->toDateString(),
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
        $response = $this->actingAs($this->adminUser)
            ->post(route('invoices.pay', $invoice->id), [
                'payment_method' => 'transfer'
            ]);

        // Assert
        $response->assertRedirect();
        $response->assertSessionHas('success');
        
        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'status' => 'paid'
        ]);
        
        $this->assertDatabaseHas('payments', [
            'invoice_id' => $invoice->id,
            'payment_method' => 'transfer'
        ]);
    }
}
