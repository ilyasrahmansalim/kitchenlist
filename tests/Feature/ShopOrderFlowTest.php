<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopOrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private int $userCounter = 0;

    public function test_checkout_creates_order_snapshots_and_reserves_stock(): void
    {
        $user = $this->createUser();
        $ingredient = Ingredient::create([
            'name' => 'Tomat',
            'unit' => 'kg',
            'price' => 12000,
            'stock' => 8,
            'is_active' => true,
        ]);
        Cart::create([
            'user_id' => $user->id,
            'ingredient_id' => $ingredient->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($user)->post(route('checkout.store'), [
            'recipient_name' => 'Ilyas',
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Mawar No. 1',
            'city' => 'Bandung',
        ]);

        $order = Order::firstOrFail();
        $response->assertRedirect(route('checkout.payment', $order->order_code));
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertSame('qris_simulation', $order->payment_method);
        $this->assertSame(24000, $order->subtotal);
        $this->assertSame('Tomat', $order->items()->sole()->ingredient_name);
        $this->assertSame(6, $ingredient->fresh()->stock);
        $this->assertDatabaseMissing('carts', ['user_id' => $user->id]);
    }

    public function test_simulated_payment_requires_five_seconds_and_returns_to_cooking(): void
    {
        $user = $this->createUser();
        $recipe = Recipe::create([
            'title' => 'Sup Tomat',
            'slug' => 'sup-tomat',
            'steps' => [['title' => 'Masak', 'body' => 'Rebus tomat.']],
            'is_published' => true,
        ]);
        $order = $this->createOrder($user);
        $paymentUrl = route('checkout.payment', $order->order_code);
        $simulateUrl = route('checkout.simulate-payment', $order->order_code);

        $this->actingAs($user)
            ->withSession(['checkout_return_recipe_'.$order->getKey() => $recipe->getKey()])
            ->get($paymentUrl)
            ->assertOk();

        $this->postJson($simulateUrl)->assertUnprocessable();
        sleep(5);

        $this->postJson($simulateUrl)
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'next_url' => route('recipes.cook', $recipe),
            ]);

        $this->assertSame(Order::STATUS_PAID, $order->fresh()->status);
    }

    public function test_order_history_and_details_only_show_the_authenticated_users_orders(): void
    {
        $user = $this->createUser();
        $otherUser = $this->createUser();
        $ownOrder = $this->createOrder($user);
        $otherOrder = $this->createOrder($otherUser);

        $this->actingAs($user)
            ->get(route('orders.index'))
            ->assertOk()
            ->assertSeeText($ownOrder->order_code)
            ->assertDontSeeText($otherOrder->order_code);

        $this->get(route('orders.show', $otherOrder->order_code))->assertNotFound();
    }

    public function test_admin_pages_use_the_shared_header_and_additional_admin_navigation(): void
    {
        $admin = $this->createUser();
        $admin->role = User::ROLE_ADMIN;
        $admin->save();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Kitchen List')
            ->assertSeeText('Menu admin')
            ->assertSee('admin-mobile-nav', false)
            ->assertSee(route('admin.ingredients.index'), false);
    }

    private function createOrder(User $user): Order
    {
        return Order::create([
            'order_code' => Order::generateCode(),
            'user_id' => $user->id,
            'recipient_name' => $user->name,
            'phone' => '08123456789',
            'shipping_address' => 'Jl. Mawar No. 1',
            'city' => 'Bandung',
            'subtotal' => 12000,
            'shipping_fee' => 0,
            'total' => 12000,
            'status' => Order::STATUS_PENDING,
            'payment_method' => 'qris_simulation',
        ]);
    }

    private function createUser(): User
    {
        $this->userCounter++;
        $user = new User([
            'name' => 'Test User '.$this->userCounter,
            'email' => 'test-user-'.$this->userCounter.'@example.test',
            'password' => 'password',
        ]);
        $user->role = User::ROLE_USER;
        $user->save();

        return $user;
    }
}
