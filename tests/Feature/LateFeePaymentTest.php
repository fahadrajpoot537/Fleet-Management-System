<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Driver;
use App\Models\DriverInvoice;
use App\Models\DriverPayment;
use App\Models\Booking;
use App\Models\Car;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

class LateFeePaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /** @test */
    public function can_fetch_invoice_details_with_late_fee()
    {
        // Create driver, car, and booking
        $driver = Driver::factory()->create();
        $car = Car::factory()->create();
        $booking = Booking::factory()->create([
            'driver_id' => $driver->id,
            'car_id' => $car->id,
        ]);

        // Create invoice with due date 5 days ago
        $invoice = DriverInvoice::factory()->create([
            'driver_id' => $driver->id,
            'booking_id' => $booking->id,
            'car_id' => $car->id,
            'invoice_date' => now()->subDays(10),
            'due_date' => now()->subDays(5),
            'subtotal' => 200,
            'total_amount' => 200,
            'status' => 'sent',
        ]);

        // Test AJAX endpoint
        $response = $this->get(route('admin.drivers.payments.details.invoice', [
            'driverId' => $driver->id,
            'invoice_id' => $invoice->id,
            'payment_date' => now()->format('Y-m-d'),
        ]));

        $response->assertOk();
        $data = $response->json();

        // Verify response
        $this->assertEquals($invoice->id, $data['invoice_id']);
        $this->assertGreaterThan(0, $data['late_fee_amount']);
        $this->assertGreaterThan($invoice->total_amount, $data['balance_with_late_fee']);
        $this->assertTrue($data['is_overdue']);
    }

    /** @test */
    public function can_create_partial_payment()
    {
        // Create driver, car, and booking
        $driver = Driver::factory()->create();
        $car = Car::factory()->create();
        $booking = Booking::factory()->create([
            'driver_id' => $driver->id,
            'car_id' => $car->id,
        ]);

        // Create invoice
        $invoice = DriverInvoice::factory()->create([
            'driver_id' => $driver->id,
            'booking_id' => $booking->id,
            'car_id' => $car->id,
            'invoice_date' => now()->subDays(10),
            'due_date' => now()->subDays(5),
            'subtotal' => 200,
            'total_amount' => 200,
            'status' => 'sent',
        ]);

        // Create partial payment
        $response = $this->post(route('admin.drivers.payments.store', $driver->id), [
            'invoice_id' => $invoice->id,
            'booking_id' => $booking->id,
            'payment_type' => 'weekly',
            'payment_date' => now()->format('Y-m-d'),
            'due_date' => $invoice->due_date->format('Y-m-d'),
            'base_amount' => 150,
            'penalty_amount' => 0,
            'fine_amount' => 0,
            'challan_amount' => 0,
            'right_off_amount' => 0,
            'status' => 'paid',
        ]);

        // Should redirect on success
        $response->assertRedirect();

        // Check payment was created
        $payment = DriverPayment::latest()->first();
        $this->assertNotNull($payment);
        $this->assertEquals($invoice->id, $payment->invoice_id);
        $this->assertTrue($payment->is_partial_payment);
        $this->assertGreaterThan(0, $payment->unpaid_balance);
    }

    /** @test */
    public function late_fee_calculates_correctly()
    {
        // Create test data
        $driver = Driver::factory()->create();
        $car = Car::factory()->create();
        $booking = Booking::factory()->create([
            'driver_id' => $driver->id,
            'car_id' => $car->id,
        ]);

        // Invoice due 7 days ago
        $dueDate = now()->subDays(7);
        $paymentDate = now();
        $invoice = DriverInvoice::factory()->create([
            'driver_id' => $driver->id,
            'booking_id' => $booking->id,
            'car_id' => $car->id,
            'due_date' => $dueDate,
            'subtotal' => 100,
            'total_amount' => 100,
            'status' => 'sent',
        ]);

        // Calculate expected late fee
        $lateDays = $dueDate->diffInDays($paymentDate);
        $expectedLateFee = $lateDays * 15;

        // Test AJAX endpoint
        $response = $this->get(route('admin.drivers.payments.details.invoice', [
            'driverId' => $driver->id,
            'invoice_id' => $invoice->id,
            'payment_date' => $paymentDate->format('Y-m-d'),
        ]));

        $data = $response->json();
        $this->assertEquals($expectedLateFee, $data['late_fee_amount']);
        $this->assertEquals($lateDays, $data['late_fee_days']);
    }
}
