<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a test user
        $this->user = User::factory()->create();

        // Create a test category
        $this->category = Category::create([
            'name' => 'Kopi',
            'description' => 'Menu minuman kopi'
        ]);
    }

    public function test_guests_cannot_access_product_page()
    {
        $response = $this->get('/products');

        $response->assertRedirect('/auth/login');
    }

    public function test_authenticated_users_can_access_product_page()
    {
        $response = $this->actingAs($this->user)->get('/products');

        $response->assertStatus(200);
    }

    public function test_product_component_can_render_properly()
    {
        Product::create([
            'category_id' => $this->category->id,
            'name' => 'Kopi Susu Gula Aren',
            'price' => 18000,
            'description' => 'Es kopi susu dengan gula aren asli',
            'image' => 'products/kopi-aren.jpg'
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::product')
            ->assertSee('Kelola Produk')
            ->assertSee('Kopi Susu Gula Aren')
            ->assertSee('Rp 18.000');
    }

    public function test_validation_fails_when_creating_product_with_empty_fields()
    {
        Livewire::actingAs($this->user)
            ->test('pages::product')
            ->call('openCreate')
            ->set('name', '')
            ->set('price', '')
            ->set('category_id', '')
            ->call('save')
            ->assertHasErrors([
                'name' => 'required',
                'price' => 'required',
                'category_id' => 'required',
                'image' => 'required'
            ]);
    }

    public function test_authenticated_user_can_create_a_product()
    {
        Storage::fake('public');
        $image = UploadedFile::fake()->image('espresso.jpg');

        Livewire::actingAs($this->user)
            ->test('pages::product')
            ->call('openCreate')
            ->set('category_id', $this->category->id)
            ->set('name', 'Espresso Double')
            ->set('price', 15000)
            ->set('description', 'Ekstrak kopi murni pekat')
            ->set('image', $image)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showModal', false);

        // Verify product exists in database
        $this->assertDatabaseHas('products', [
            'name' => 'Espresso Double',
            'price' => 15000,
            'description' => 'Ekstrak kopi murni pekat',
        ]);

        // Retrieve product to check stored image path
        $product = Product::where('name', 'Espresso Double')->first();
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_authenticated_user_can_edit_an_existing_product()
    {
        Storage::fake('public');
        
        $product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Americano',
            'price' => 12000,
            'description' => 'Espresso dengan air panas',
            'image' => 'products/americano.jpg'
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::product')
            ->call('openEdit', $product)
            ->assertSet('editing.id', $product->id)
            ->assertSet('name', 'Americano')
            ->assertSet('price', 12000)
            ->assertSet('description', 'Espresso dengan air panas')
            ->set('name', 'Americano Large')
            ->set('price', 15000)
            ->set('description', 'Americano dengan ukuran lebih besar')
            ->call('save')
            ->assertHasNoErrors();

        // Verify changes are updated in database
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Americano Large',
            'price' => 15000,
            'description' => 'Americano dengan ukuran lebih besar'
        ]);
    }

    public function test_authenticated_user_can_delete_a_product()
    {
        Storage::fake('public');
        
        // Setup image file for deletion check
        $imagePath = 'products/delete-me.jpg';
        Storage::disk('public')->put($imagePath, 'dummy image content');

        $product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Produk Gagal',
            'price' => 5000,
            'description' => 'Akan segera dihapus',
            'image' => $imagePath
        ]);

        Storage::disk('public')->assertExists($imagePath);

        Livewire::actingAs($this->user)
            ->test('pages::product')
            ->call('delete', $product)
            ->assertHasNoErrors();

        // Verify product deleted from database
        $this->assertDatabaseMissing('products', [
            'id' => $product->id
        ]);

        // Verify image deleted from storage
        Storage::disk('public')->assertMissing($imagePath);
    }
}
