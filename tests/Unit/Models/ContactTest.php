<?php

namespace Tests\Unit\Models;

use App\Models\Order;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_contact_is_model(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $contact = Contact::factory()->create([
            'order_id' => $order->id,
        ]);
        $this->assertInstanceOf(Contact::class, $contact);
    }
}
