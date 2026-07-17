<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RecipeTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    // ========== ACCESS CONTROL ==========

    public function test_guest_cannot_access_recipe_page(): void
    {
        $response = $this->get(route('recipe'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_access_recipe_page(): void
    {
        $response = $this->actingAs($this->user)->get(route('recipe'));
        $response->assertSuccessful();
    }

    // ========== PRODUCT SELECTION & AUTO-LOAD ==========

    public function test_recipe_component_renders_with_product_dropdown(): void
    {
        $products = Product::factory(3)->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->assertViewHas('products')
            ->assertSee($products[0]->name);
    }

    public function test_selecting_product_loads_existing_recipes(): void
    {
        $product = Product::factory()->create();
        $ingredients = Ingredient::factory(2)->create();
        
        Recipe::factory()
            ->create([
                'product_id' => $product->id,
                'ingredient_id' => $ingredients[0]->id,
                'quantity' => 10,
            ]);
        
        Recipe::factory()
            ->create([
                'product_id' => $product->id,
                'ingredient_id' => $ingredients[1]->id,
                'quantity' => 5,
            ]);

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->assertSet('rows.0.ingredient_id', $ingredients[0]->id)
            ->assertSet('rows.0.quantity', 10)
            ->assertSet('rows.1.ingredient_id', $ingredients[1]->id)
            ->assertSet('rows.1.quantity', 5);
    }

    public function test_selecting_product_with_no_recipes_loads_empty_row(): void
    {
        $product = Product::factory()->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->assertSet('rows.0.ingredient_id', null)
            ->assertSet('rows.0.quantity', null);
    }

    // ========== ROW MANAGEMENT (Add/Remove) ==========

    public function test_can_add_row_to_recipe(): void
    {
        $product = Product::factory()->create();
        $ingredient = Ingredient::factory()->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->call('addRow')
            ->assertSet('rows', function ($rows) {
                return count($rows) === 2;
            });
    }

    public function test_can_remove_row_from_recipe(): void
    {
        $product = Product::factory()->create();
        $ingredient = Ingredient::factory()->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->call('addRow')
            ->call('removeRow', 1)
            ->assertSet('rows', function ($rows) {
                return count($rows) === 1;
            });
    }

    public function test_can_remove_all_rows(): void
    {
        $product = Product::factory()->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->call('removeRow', 0)
            ->assertCount('rows', 0);
    }

    // ========== RECIPE CREATION & VALIDATION ==========

    public function test_can_save_recipe_with_single_ingredient(): void
    {
        $product = Product::factory()->create();
        $ingredient = Ingredient::factory()->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->set('rows', [
                [
                    'ingredient_id' => $ingredient->id,
                    'quantity' => 100,
                ]
            ])
            ->call('save');

        $this->assertDatabaseHas('recipes', [
            'product_id' => $product->id,
            'ingredient_id' => $ingredient->id,
            'quantity' => 100,
        ]);
    }

    public function test_can_save_recipe_with_multiple_ingredients(): void
    {
        $product = Product::factory()->create();
        $ingredients = Ingredient::factory(3)->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->set('rows', [
                ['ingredient_id' => $ingredients[0]->id, 'quantity' => 50],
                ['ingredient_id' => $ingredients[1]->id, 'quantity' => 30],
                ['ingredient_id' => $ingredients[2]->id, 'quantity' => 20],
            ])
            ->call('save');

        $this->assertDatabaseCount('recipes', 3);
        $this->assertDatabaseHas('recipes', ['product_id' => $product->id, 'ingredient_id' => $ingredients[0]->id, 'quantity' => 50]);
        $this->assertDatabaseHas('recipes', ['product_id' => $product->id, 'ingredient_id' => $ingredients[1]->id, 'quantity' => 30]);
        $this->assertDatabaseHas('recipes', ['product_id' => $product->id, 'ingredient_id' => $ingredients[2]->id, 'quantity' => 20]);
    }

    public function test_save_replaces_existing_recipes(): void
    {
        $product = Product::factory()->create();
        $oldIngredient = Ingredient::factory()->create();
        $newIngredient = Ingredient::factory()->create();

        // Create old recipe
        Recipe::factory()->create([
            'product_id' => $product->id,
            'ingredient_id' => $oldIngredient->id,
            'quantity' => 50,
        ]);

        // Save new recipe (should replace the old)
        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->set('rows', [
                ['ingredient_id' => $newIngredient->id, 'quantity' => 100],
            ])
            ->call('save');

        $this->assertDatabaseCount('recipes', 1);
        $this->assertDatabaseMissing('recipes', [
            'product_id' => $product->id,
            'ingredient_id' => $oldIngredient->id,
        ]);
        $this->assertDatabaseHas('recipes', [
            'product_id' => $product->id,
            'ingredient_id' => $newIngredient->id,
            'quantity' => 100,
        ]);
    }

    // ========== VALIDATION ==========

    public function test_validation_fails_when_no_product_selected(): void
    {
        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('rows', [
                ['ingredient_id' => Ingredient::factory()->create()->id, 'quantity' => 100],
            ])
            ->call('save')
            ->assertHasErrors(['selectedProductId']);
    }

    public function test_validation_fails_when_ingredient_id_is_missing(): void
    {
        $product = Product::factory()->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->set('rows', [
                ['ingredient_id' => null, 'quantity' => 100],
            ])
            ->call('save')
            ->assertHasErrors('rows.0.ingredient_id');
    }

    public function test_validation_fails_when_quantity_is_missing(): void
    {
        $product = Product::factory()->create();
        $ingredient = Ingredient::factory()->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->set('rows', [
                ['ingredient_id' => $ingredient->id, 'quantity' => null],
            ])
            ->call('save')
            ->assertHasErrors('rows.0.quantity');
    }

    public function test_validation_fails_when_quantity_is_not_numeric(): void
    {
        $product = Product::factory()->create();
        $ingredient = Ingredient::factory()->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->set('rows', [
                ['ingredient_id' => $ingredient->id, 'quantity' => 'abc'],
            ])
            ->call('save')
            ->assertHasErrors('rows.0.quantity');
    }

    public function test_validation_fails_when_quantity_is_zero(): void
    {
        $product = Product::factory()->create();
        $ingredient = Ingredient::factory()->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->set('rows', [
                ['ingredient_id' => $ingredient->id, 'quantity' => 0],
            ])
            ->call('save')
            ->assertHasErrors('rows.0.quantity');
    }

    public function test_validation_fails_when_quantity_is_negative(): void
    {
        $product = Product::factory()->create();
        $ingredient = Ingredient::factory()->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->set('rows', [
                ['ingredient_id' => $ingredient->id, 'quantity' => -50],
            ])
            ->call('save')
            ->assertHasErrors('rows.0.quantity');
    }

    public function test_validation_fails_when_ingredient_does_not_exist(): void
    {
        $product = Product::factory()->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->set('rows', [
                ['ingredient_id' => 9999, 'quantity' => 100],
            ])
            ->call('save')
            ->assertHasErrors('rows.0.ingredient_id');
    }

    // ========== DUPLICATE PREVENTION ==========

    public function test_validation_fails_when_same_ingredient_selected_twice(): void
    {
        $product = Product::factory()->create();
        $ingredient = Ingredient::factory()->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->set('rows', [
                ['ingredient_id' => $ingredient->id, 'quantity' => 50],
                ['ingredient_id' => $ingredient->id, 'quantity' => 30],
            ])
            ->call('save')
            ->assertHasErrors('rows');
    }

    public function test_validation_fails_with_multiple_duplicates(): void
    {
        $product = Product::factory()->create();
        $ingredient1 = Ingredient::factory()->create();
        $ingredient2 = Ingredient::factory()->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->set('rows', [
                ['ingredient_id' => $ingredient1->id, 'quantity' => 50],
                ['ingredient_id' => $ingredient1->id, 'quantity' => 30],
                ['ingredient_id' => $ingredient2->id, 'quantity' => 20],
                ['ingredient_id' => $ingredient2->id, 'quantity' => 15],
            ])
            ->call('save')
            ->assertHasErrors('rows');
    }

    // ========== DECIMAL QUANTITY HANDLING ==========

    public function test_can_save_recipe_with_decimal_quantities(): void
    {
        $product = Product::factory()->create();
        $ingredient = Ingredient::factory()->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->set('rows', [
                ['ingredient_id' => $ingredient->id, 'quantity' => 10.5],
            ])
            ->call('save');

        $this->assertDatabaseHas('recipes', [
            'product_id' => $product->id,
            'ingredient_id' => $ingredient->id,
            'quantity' => 10.5,
        ]);
    }

    public function test_decimal_quantities_are_stored_with_precision(): void
    {
        $product = Product::factory()->create();
        $ingredient = Ingredient::factory()->create();

        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->set('rows', [
                ['ingredient_id' => $ingredient->id, 'quantity' => 10.25],
            ])
            ->call('save');

        $recipe = Recipe::where('product_id', $product->id)->first();
        $this->assertEquals(10.25, $recipe->quantity);
    }

    // ========== INTEGRATION ==========

    public function test_full_workflow_create_and_modify_recipe(): void
    {
        $product = Product::factory()->create();
        $ingredients = Ingredient::factory(4)->create();

        // Create initial recipe with 2 ingredients
        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->set('rows', [
                ['ingredient_id' => $ingredients[0]->id, 'quantity' => 50],
                ['ingredient_id' => $ingredients[1]->id, 'quantity' => 30],
            ])
            ->call('save');

        $this->assertDatabaseCount('recipes', 2);

        // Reload and modify recipe to use different ingredients
        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product->id)
            ->assertSet('rows.0.ingredient_id', $ingredients[0]->id)
            ->assertSet('rows.1.ingredient_id', $ingredients[1]->id)
            ->set('rows', [
                ['ingredient_id' => $ingredients[2]->id, 'quantity' => 25],
                ['ingredient_id' => $ingredients[3]->id, 'quantity' => 15],
            ])
            ->call('save');

        // Verify old recipes are gone and new ones exist
        $this->assertDatabaseCount('recipes', 2);
        $this->assertDatabaseMissing('recipes', [
            'product_id' => $product->id,
            'ingredient_id' => $ingredients[0]->id,
        ]);
        $this->assertDatabaseHas('recipes', [
            'product_id' => $product->id,
            'ingredient_id' => $ingredients[2]->id,
            'quantity' => 25,
        ]);
    }

    public function test_multiple_products_can_have_different_recipes(): void
    {
        $product1 = Product::factory()->create();
        $product2 = Product::factory()->create();
        $ingredients = Ingredient::factory(3)->create();

        // Recipe for product 1
        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product1->id)
            ->set('rows', [
                ['ingredient_id' => $ingredients[0]->id, 'quantity' => 50],
            ])
            ->call('save');

        // Recipe for product 2
        Livewire::actingAs($this->user)
            ->test('pages::recipe')
            ->set('selectedProductId', $product2->id)
            ->set('rows', [
                ['ingredient_id' => $ingredients[1]->id, 'quantity' => 100],
                ['ingredient_id' => $ingredients[2]->id, 'quantity' => 25],
            ])
            ->call('save');

        $this->assertDatabaseCount('recipes', 3);
        $this->assertEquals(1, Recipe::where('product_id', $product1->id)->count());
        $this->assertEquals(2, Recipe::where('product_id', $product2->id)->count());
    }
}
