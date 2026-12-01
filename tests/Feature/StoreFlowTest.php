<?php

namespace Tests\Feature;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_select_multiple_items_and_checkout(): void
    {
        $milk = Item::create([
            'name' => 'Susu UHT',
            'description' => 'Susu siap minum',
            'price' => 12000,
            'stock' => 5,
            'available' => true,
        ]);

        $rice = Item::create([
            'name' => 'Beras 5kg',
            'description' => 'Beras kualitas bagus',
            'price' => 65000,
            'stock' => 3,
            'available' => true,
        ]);

        $response = $this->post('/cart', [
            'items' => [
                $milk->id => ['quantity' => 2],
                $rice->id => ['quantity' => 1],
            ],
        ]);

        $response->assertRedirect('/cart');
        $this->assertSame(2, session('cart.' . $milk->id . '.quantity'));
        $this->assertSame(1, session('cart.' . $rice->id . '.quantity'));

        $checkoutResponse = $this->post('/checkout');

        $checkoutResponse->assertOk();
        $this->assertDatabaseHas('items', ['id' => $milk->id, 'stock' => 3]);
        $this->assertDatabaseHas('items', ['id' => $rice->id, 'stock' => 2]);
    }

    public function test_owner_can_view_inventory_page(): void
    {
        Item::create([
            'name' => 'Minyak Goreng',
            'description' => '1 liter',
            'price' => 18000,
            'stock' => 0,
            'available' => false,
        ]);

        $response = $this->get('/owner');

        $response->assertOk();
        $response->assertSee('Minyak Goreng');
        $response->assertSee('Tidak Tersedia');
    }
}
