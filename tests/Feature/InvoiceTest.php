<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Invoice;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function guest_cannot_access_invoices()
    {
        $response = $this->get('/invoices');
        $response->assertRedirect('/login');
    }

    /** @test */
    public function user_can_view_own_invoices()
    {
        $user = factory(User::class)->create();
        $invoice = factory(Invoice::class)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get('/invoices');

        $response->assertStatus(200);
        $response->assertSee($invoice->invoice_number);
    }
}
