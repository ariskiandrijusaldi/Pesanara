<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_loads_successfully_with_top_5_favorite_menus(): void
    {
        $category = Category::create([
            'name' => 'Signature Coffee',
            'slug' => 'signature-coffee',
            'is_active' => true,
        ]);

        $menus = [];
        for ($i = 1; $i <= 8; $i++) {
            $menus[$i] = Menu::create([
                'category_id' => $category->id,
                'name' => "Kopi Menu {$i}",
                'slug' => "kopi-menu-{$i}",
                'price' => 15000 + ($i * 1000),
                'stock' => 50,
                'is_available' => true,
            ]);
        }

        // Create completed order with items:
        // Menu 3 sold 20
        // Menu 5 sold 15
        // Menu 1 sold 10
        // Menu 7 sold 5
        // Menu 2 sold 2
        // Menu 4 sold 1
        $order = Order::create([
            'order_code' => 'ORD-TEST-001',
            'customer_name' => 'Budi',
            'order_type' => 'dine_in',
            'table_number' => 1,
            'status' => 'selesai',
            'payment_status' => 'sudah_bayar',
            'payment_method' => 'qris',
            'total_amount' => 100000,
        ]);

        OrderItem::create(['order_id' => $order->id, 'menu_id' => $menus[3]->id, 'menu_name' => $menus[3]->name, 'price' => $menus[3]->price, 'qty' => 20, 'line_total' => 20 * $menus[3]->price]);
        OrderItem::create(['order_id' => $order->id, 'menu_id' => $menus[5]->id, 'menu_name' => $menus[5]->name, 'price' => $menus[5]->price, 'qty' => 15, 'line_total' => 15 * $menus[5]->price]);
        OrderItem::create(['order_id' => $order->id, 'menu_id' => $menus[1]->id, 'menu_name' => $menus[1]->name, 'price' => $menus[1]->price, 'qty' => 10, 'line_total' => 10 * $menus[1]->price]);
        OrderItem::create(['order_id' => $order->id, 'menu_id' => $menus[7]->id, 'menu_name' => $menus[7]->name, 'price' => $menus[7]->price, 'qty' => 5, 'line_total' => 5 * $menus[7]->price]);
        OrderItem::create(['order_id' => $order->id, 'menu_id' => $menus[2]->id, 'menu_name' => $menus[2]->name, 'price' => $menus[2]->price, 'qty' => 2, 'line_total' => 2 * $menus[2]->price]);
        OrderItem::create(['order_id' => $order->id, 'menu_id' => $menus[4]->id, 'menu_name' => $menus[4]->name, 'price' => $menus[4]->price, 'qty' => 1, 'line_total' => 1 * $menus[4]->price]);

        // Create a cancelled order with huge quantity on Menu 8 which should be excluded
        $cancelledOrder = Order::create([
            'order_code' => 'ORD-TEST-BATAL',
            'customer_name' => 'Bad Order',
            'order_type' => 'dine_in',
            'table_number' => 2,
            'status' => 'batal',
            'payment_status' => 'belum_bayar',
            'payment_method' => 'cash',
            'total_amount' => 500000,
        ]);
        OrderItem::create(['order_id' => $cancelledOrder->id, 'menu_id' => $menus[8]->id, 'menu_name' => $menus[8]->name, 'price' => $menus[8]->price, 'qty' => 999, 'line_total' => 999 * $menus[8]->price]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewHas('favoriteMenus', function ($favoriteMenus) use ($menus) {
            if ($favoriteMenus->count() !== 5) {
                return false;
            }

            // Top 1 must be Menu 3 (20 sold)
            // Top 2 must be Menu 5 (15 sold)
            // Top 3 must be Menu 1 (10 sold)
            // Top 4 must be Menu 7 (5 sold)
            // Top 5 must be Menu 2 (2 sold)
            return $favoriteMenus[0]->id === $menus[3]->id
                && $favoriteMenus[1]->id === $menus[5]->id
                && $favoriteMenus[2]->id === $menus[1]->id
                && $favoriteMenus[3]->id === $menus[7]->id
                && $favoriteMenus[4]->id === $menus[2]->id;
        });

        $response->assertSee('Menu Favorit Terlaris');
        $response->assertSee('#1 Terlaris');
        $response->assertSee('Kopi Menu 3');
    }
}
