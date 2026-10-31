<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class IngredientTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /**
     * Test: Guests cannot access ingredient page
     */
    public function test_guests_cannot_access_ingredient_page()
    {
        $response = $this->get('/ingredients');

        $response->assertRedirect('/auth/login');
    }

    /**
     * Test: Authenticated users can access ingredient page
     */
    public function test_authenticated_users_can_access_ingredient_page()
    {
        $response = $this->actingAs($this->user)->get('/ingredients');

        $response->assertStatus(200);
    }

    /**
     * Test: Ingredient component can render properly with data
     */
    public function test_ingredient_component_can_render_properly()
    {
        Ingredient::create([
            'name' => 'Kopi Arabika',
            'unit' => 'gram',
            'stock' => 5000,
            'min_stock' => 2000,
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->assertSee('Bahan Baku')
            ->assertSee('Kopi Arabika')
            ->assertSee('gram');
    }

    /**
     * Test: Empty state is displayed when no ingredients exist
     */
    public function test_empty_state_displayed_when_no_ingredients()
    {
        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->assertSee('Belum ada bahan baku.');
    }

    /**
     * Test: Validation fails when creating ingredient with empty fields
     */
    public function test_validation_fails_when_creating_ingredient_with_empty_fields()
    {
        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->call('openCreate')
            ->set('name', '')
            ->set('unit', '')
            ->set('stock', '')
            ->set('min_stock', '')
            ->call('save')
            ->assertHasErrors([
                'name' => 'required',
                'unit' => 'required',
                'stock' => 'required',
                'min_stock' => 'required',
            ]);
    }

    /**
     * Test: Validation fails when stock is negative
     */
    public function test_validation_fails_when_stock_is_negative()
    {
        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->call('openCreate')
            ->set('name', 'Kopi')
            ->set('unit', 'gram')
            ->set('stock', -100)
            ->set('min_stock', 50)
            ->call('save')
            ->assertHasErrors(['stock' => 'min']);
    }

    /**
     * Test: Validation fails when min_stock is negative
     */
    public function test_validation_fails_when_min_stock_is_negative()
    {
        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->call('openCreate')
            ->set('name', 'Kopi')
            ->set('unit', 'gram')
            ->set('stock', 100)
            ->set('min_stock', -50)
            ->call('save')
            ->assertHasErrors(['min_stock' => 'min']);
    }

    /**
     * Test: Validation fails when stock is not numeric
     */
    public function test_validation_fails_when_stock_is_not_numeric()
    {
        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->call('openCreate')
            ->set('name', 'Kopi')
            ->set('unit', 'gram')
            ->set('stock', 'abc')
            ->set('min_stock', 50)
            ->call('save')
            ->assertHasErrors(['stock' => 'numeric']);
    }

    /**
     * Test: Validation fails when name exceeds max length
     */
    public function test_validation_fails_when_name_exceeds_max_length()
    {
        $longName = str_repeat('a', 256);

        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->call('openCreate')
            ->set('name', $longName)
            ->set('unit', 'gram')
            ->set('stock', 100)
            ->set('min_stock', 50)
            ->call('save')
            ->assertHasErrors(['name' => 'max']);
    }

    /**
     * Test: Validation fails when unit exceeds max length
     */
    public function test_validation_fails_when_unit_exceeds_max_length()
    {
        $longUnit = str_repeat('a', 51);

        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->call('openCreate')
            ->set('name', 'Kopi')
            ->set('unit', $longUnit)
            ->set('stock', 100)
            ->set('min_stock', 50)
            ->call('save')
            ->assertHasErrors(['unit' => 'max']);
    }

    /**
     * Test: Authenticated user can create an ingredient
     */
    public function test_authenticated_user_can_create_an_ingredient()
    {
        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->call('openCreate')
            ->set('name', 'Kopi Robusta')
            ->set('unit', 'kg')
            ->set('stock', 10.5)
            ->set('min_stock', 5.0)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showModal', false);

        // Verify ingredient exists in database
        $this->assertDatabaseHas('ingredients', [
            'name' => 'Kopi Robusta',
            'unit' => 'kg',
            'stock' => 10.50,
            'min_stock' => 5.00,
        ]);
    }

    /**
     * Test: Modal closes after creating ingredient
     */
    public function test_modal_closes_after_creating_ingredient()
    {
        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->call('openCreate')
            ->set('name', 'Gula Pasir')
            ->set('unit', 'gram')
            ->set('stock', 5000)
            ->set('min_stock', 2000)
            ->call('save')
            ->assertSet('showModal', false);
    }

    /**
     * Test: Authenticated user can edit an existing ingredient
     */
    public function test_authenticated_user_can_edit_an_existing_ingredient()
    {
        $ingredient = Ingredient::create([
            'name' => 'Kopi Lama',
            'unit' => 'gram',
            'stock' => 1000,
            'min_stock' => 500,
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->call('openEdit', $ingredient)
            ->assertSet('editing.id', $ingredient->id)
            ->assertSet('name', 'Kopi Lama')
            ->assertSet('unit', 'gram')
            ->assertSet('stock', 1000)
            ->assertSet('min_stock', 500)
            ->set('name', 'Kopi Baru')
            ->set('unit', 'kg')
            ->set('stock', 2.5)
            ->set('min_stock', 1.0)
            ->call('save')
            ->assertHasNoErrors();

        // Verify changes are updated in database
        $this->assertDatabaseHas('ingredients', [
            'id' => $ingredient->id,
            'name' => 'Kopi Baru',
            'unit' => 'kg',
            'stock' => 2.50,
            'min_stock' => 1.00,
        ]);
    }

    /**
     * Test: Authenticated user can delete an ingredient
     */
    public function test_authenticated_user_can_delete_an_ingredient()
    {
        $ingredient = Ingredient::create([
            'name' => 'Bahan Dihapus',
            'unit' => 'gram',
            'stock' => 100,
            'min_stock' => 50,
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->call('delete', $ingredient)
            ->assertHasNoErrors();

        // Verify ingredient deleted from database
        $this->assertDatabaseMissing('ingredients', [
            'id' => $ingredient->id,
        ]);
    }

    /**
     * Test: Ingredients are sorted by name
     */
    public function test_ingredients_are_sorted_by_name()
    {
        Ingredient::create(['name' => 'Zebra', 'unit' => 'g', 'stock' => 100, 'min_stock' => 50]);
        Ingredient::create(['name' => 'Apple', 'unit' => 'g', 'stock' => 100, 'min_stock' => 50]);
        Ingredient::create(['name' => 'Mango', 'unit' => 'g', 'stock' => 100, 'min_stock' => 50]);

        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->assertViewHas('ingredients', function ($ingredients) {
                $names = $ingredients->pluck('name')->toArray();

                return $names === ['Apple', 'Mango', 'Zebra'];
            });
    }

    /**
     * Test: Ingredients are paginated (10 per page)
     */
    public function test_ingredients_are_paginated()
    {
        Ingredient::factory(15)->create();

        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->assertViewHas('ingredients', function ($ingredients) {
                return $ingredients->count() === 12 && $ingredients->total() === 15;
            });
    }

    /**
     * Test: Low stock status is correctly identified
     */
    public function test_low_stock_status_is_correctly_identified()
    {
        $lowStock = Ingredient::create([
            'name' => 'Stok Rendah',
            'unit' => 'gram',
            'stock' => 100,
            'min_stock' => 100,
        ]);

        $adequate = Ingredient::create([
            'name' => 'Stok Aman',
            'unit' => 'gram',
            'stock' => 1000,
            'min_stock' => 500,
        ]);

        $this->assertTrue($lowStock->isLowStock());
        $this->assertFalse($adequate->isLowStock());
    }

    /**
     * Test: Low stock indicator displays in component
     */
    public function test_low_stock_indicator_displays_in_component()
    {
        Ingredient::create([
            'name' => 'Stok Menipis',
            'unit' => 'gram',
            'stock' => 50,
            'min_stock' => 100,
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->assertSee('Stok Menipis');
    }

    /**
     * Test: Decimal values are stored correctly
     */
    public function test_decimal_values_are_stored_correctly()
    {
        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->call('openCreate')
            ->set('name', 'Kopi Premium')
            ->set('unit', 'kg')
            ->set('stock', 123.45)
            ->set('min_stock', 67.89)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('ingredients', [
            'name' => 'Kopi Premium',
            'stock' => 123.45,
            'min_stock' => 67.89,
        ]);
    }

    /**
     * Test: Modal opens with create button
     */
    public function test_modal_opens_with_create_button()
    {
        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->assertSet('showModal', false)
            ->call('openCreate')
            ->assertSet('showModal', true)
            ->assertSet('editing', null);
    }

    /**
     * Test: Modal opens with edit button
     */
    public function test_modal_opens_with_edit_button()
    {
        $ingredient = Ingredient::create([
            'name' => 'Test Ingredient',
            'unit' => 'gram',
            'stock' => 500,
            'min_stock' => 200,
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->assertSet('showModal', false)
            ->call('openEdit', $ingredient)
            ->assertSet('showModal', true)
            ->assertSet('editing.id', $ingredient->id);
    }

    /**
     * Test: Ingredient is saved to database after save
     */
    public function test_ingredient_is_saved_after_create()
    {
        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->call('openCreate')
            ->set('name', 'Saved Ingredient')
            ->set('unit', 'gram')
            ->set('stock', 100)
            ->set('min_stock', 50)
            ->call('save');

        $this->assertDatabaseHas('ingredients', [
            'name' => 'Saved Ingredient',
        ]);
    }

    /**
     * Test: Ingredient is deleted from database after delete
     */
    public function test_ingredient_is_deleted_after_delete()
    {
        $ingredient = Ingredient::create([
            'name' => 'To Delete',
            'unit' => 'gram',
            'stock' => 100,
            'min_stock' => 50,
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::ingredient')
            ->call('delete', $ingredient);

        $this->assertDatabaseMissing('ingredients', [
            'id' => $ingredient->id,
        ]);
    }
}
