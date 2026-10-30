<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CashierTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Category $category;
    protected Ingredient $ingredient;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->category = Category::create([
            'name' => 'Minuman',
            'description' => 'Kategori minuman'
        ]);

        $this->ingredient = Ingredient::create([
            'name' => 'Kopi Bubuk',
            'unit' => 'gram',
            'stock' => 1000,
            'min_stock' => 100,
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Espresso',
            'price' => 25000,
            'description' => 'Espresso single shot',
            'image' => 'products/espresso.jpg'
        ]);

        Recipe::create([
            'product_id' => $this->product->id,
            'ingredient_id' => $this->ingredient->id,
            'quantity' => 18,
        ]);
    }

    public function test_guests_cannot_access_cashier_page()
    {
        $response = $this->get('/cashiers');
        $response->assertRedirect('/auth/login');
    }

    public function test_authenticated_users_can_access_cashier_page()
    {
        $response = $this->actingAs($this->user)->get('/cashiers');
        $response->assertStatus(200);
    }

    public function test_cashier_component_can_render_properly()
    {
        Livewire::actingAs($this->user)
            ->test('pages::cashier')
            ->assertSee('Cashier');
    }

    public function test_can_add_product_to_cart()
    {
        Livewire::actingAs($this->user)
            ->test('pages::cashier')
            ->call('addToCart', $this->product->id)
            ->assertSet('cart.' . $this->product->id . '.name', 'Espresso')
            ->assertSet('cart.' . $this->product->id . '.quantity', 1);
    }

    public function test_cannot_add_if_stock_insufficient()
    {
        $this->ingredient->update(['stock' => 10]);

        Livewire::actingAs($this->user)
            ->test('pages::cashier')
            ->call('addToCart', $this->product->id)
            ->assertHasErrors('stock');
    }

    public function test_inactive_products_are_not_listed_in_cashier()
    {
        $this->product->update(['is_active' => false]);

        Livewire::actingAs($this->user)
            ->test('pages::cashier')
            ->assertDontSee('Espresso');
    }

    public function test_inactive_product_cannot_be_added_to_cart()
    {
        $this->product->update(['is_active' => false]);

        Livewire::actingAs($this->user)
            ->test('pages::cashier')
            ->call('addToCart', $this->product->id)
            ->assertHasErrors('product')
            ->assertSet('cart', []);
    }

    public function test_checkout_rejects_product_deactivated_after_adding_to_cart()
    {
        $component = Livewire::actingAs($this->user)
            ->test('pages::cashier')
            ->call('addToCart', $this->product->id)
            ->set('paidAmount', 30000);

        $this->product->update(['is_active' => false]);

        $component->call('checkout')
            ->assertHasErrors('product')
            ->assertSet('cart.' . $this->product->id . '.quantity', 1);

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_can_increase_and_decrease_quantity()
    {
        Livewire::actingAs($this->user)
            ->test('pages::cashier')
            ->call('addToCart', $this->product->id)
            ->call('addToCart', $this->product->id)
            ->assertSet('cart.' . $this->product->id . '.quantity', 2)
            ->call('decreaseQty', $this->product->id)
            ->assertSet('cart.' . $this->product->id . '.quantity', 1);
    }

    public function test_can_remove_from_cart()
    {
        Livewire::actingAs($this->user)
            ->test('pages::cashier')
            ->call('addToCart', $this->product->id)
            ->call('removeFromCart', $this->product->id)
            ->assertSet('cart', []);
    }

    public function test_validation_fails_when_checkout_with_invalid_data()
    {
        Livewire::actingAs($this->user)
            ->test('pages::cashier')
            ->call('addToCart', $this->product->id)
            ->set('paidAmount', 10000)
            ->call('checkout')
            ->assertHasErrors('paidAmount');
    }

    public function test_successful_checkout()
    {
        $initialStock = $this->ingredient->stock;

        Livewire::actingAs($this->user)
            ->test('pages::cashier')
            ->call('addToCart', $this->product->id)
            ->set('paidAmount', 30000)
            ->call('checkout')
            ->assertHasNoErrors()
            ->assertSet('cart', [])
            ->assertSet('paidAmount', '');

        $this->assertDatabaseHas('transactions', [
            'total_amount' => 25000,
        ]);

        $this->assertDatabaseHas('transaction_details', [
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        $this->ingredient->refresh();
        $this->assertEquals($initialStock - 18, $this->ingredient->stock);
    }

    public function test_cannot_checkout_with_empty_cart()
    {
        Livewire::actingAs($this->user)
            ->test('pages::cashier')
            ->set('paidAmount', 50000)
            ->call('checkout')
            ->assertHasErrors('cart');
    }
}
