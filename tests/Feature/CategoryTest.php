<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_guest_cannot_access_category_page(): void
    {
        $this->get(route('category'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_access_category_page(): void
    {
        $this->actingAs($this->user)
            ->get(route('category'))
            ->assertSuccessful();
    }

    public function test_category_component_displays_categories_and_product_counts(): void
    {
        $category = Category::create([
            'name' => 'Minuman',
            'description' => 'Menu minuman',
        ]);
        Product::factory()->create(['category_id' => $category->id]);

        Livewire::actingAs($this->user)
            ->test('pages::category')
            ->assertSee('Kelola Kategori')
            ->assertSee('Minuman')
            ->assertSee('Menu minuman')
            ->assertSee('1');
    }

    public function test_authenticated_user_can_create_a_category(): void
    {
        Livewire::actingAs($this->user)
            ->test('pages::category')
            ->call('openCreate')
            ->set('name', 'Makanan')
            ->set('description', 'Menu makanan')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showModal', false);

        $this->assertDatabaseHas('categories', [
            'name' => 'Makanan',
            'description' => 'Menu makanan',
        ]);
    }

    public function test_category_name_is_required_and_limited_to_255_characters(): void
    {
        Livewire::actingAs($this->user)
            ->test('pages::category')
            ->call('openCreate')
            ->set('name', '')
            ->call('save')
            ->assertHasErrors(['name' => 'required']);

        Livewire::actingAs($this->user)
            ->test('pages::category')
            ->call('openCreate')
            ->set('name', str_repeat('a', 256))
            ->call('save')
            ->assertHasErrors(['name' => 'max']);
    }

    public function test_authenticated_user_can_update_a_category(): void
    {
        $category = Category::create([
            'name' => 'Minuman',
            'description' => 'Deskripsi lama',
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::category')
            ->call('openEdit', $category)
            ->set('name', 'Kopi')
            ->set('description', 'Menu kopi')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Kopi',
            'description' => 'Menu kopi',
        ]);
    }

    public function test_authenticated_user_can_delete_a_category_without_products(): void
    {
        $category = Category::create(['name' => 'Kategori kosong']);

        Livewire::actingAs($this->user)
            ->test('pages::category')
            ->call('delete', $category)
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_in_use_by_products_cannot_be_deleted(): void
    {
        $category = Category::create(['name' => 'Minuman']);
        Product::factory()->create(['category_id' => $category->id]);

        Livewire::actingAs($this->user)
            ->test('pages::category')
            ->call('delete', $category)
            ->assertHasNoErrors()
            ->assertSee('Kategori tidak dapat dihapus karena masih digunakan oleh produk.');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}
