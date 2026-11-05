<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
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
            'description' => 'Menu minuman kopi',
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
            'image' => 'products/kopi-aren.jpg',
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
                'image' => 'required',
            ]);
    }

    public function test_authenticated_user_can_create_a_product()
    {
        Storage::fake('public');
        Log::spy();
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

        Log::shouldHaveReceived('info')
            ->with('Product image uploaded to Livewire temporary storage.', \Mockery::type('array'))
            ->once();
        Log::shouldHaveReceived('info')
            ->with('Product saved.', \Mockery::on(fn (array $context) => $context['product_id'] === $product->id
                && $context['image_path'] === $product->image
                && $context['disk'] === 'public'))
            ->once();
    }

    public function test_authenticated_user_can_edit_an_existing_product()
    {
        Storage::fake('public');
        $imagePath = 'products/americano.jpg';
        Storage::disk('public')->put($imagePath, 'existing product image');

        $product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Americano',
            'price' => 12000,
            'description' => 'Espresso dengan air panas',
            'image' => $imagePath,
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
            'description' => 'Americano dengan ukuran lebih besar',
            'image' => $imagePath,
        ]);
        Storage::disk('public')->assertExists($imagePath);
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
            'image' => $imagePath,
        ]);

        Storage::disk('public')->assertExists($imagePath);

        Livewire::actingAs($this->user)
            ->test('pages::product')
            ->call('delete', $product)
            ->assertHasNoErrors();

        // Verify product deleted from database
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);

        // Verify image deleted from storage
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_product_used_in_transaction_is_deactivated_instead_of_deleted()
    {
        Storage::fake('public');

        $imagePath = 'products/sold-product.jpg';
        Storage::disk('public')->put($imagePath, 'image content');

        $product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Produk Terjual',
            'price' => 12000,
            'description' => 'Produk yang tercatat dalam transaksi',
            'image' => $imagePath,
        ]);

        $transaction = Transaction::create([
            'invoice_number' => 'INV-TEST-001',
            'total_amount' => 12000,
            'paid_amount' => 12000,
            'change_amount' => 0,
            'transaction_date' => now(),
        ]);

        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => $product->price,
            'quantity' => 1,
            'subtotal' => $product->price,
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::product')
            ->call('delete', $product)
            ->assertHasNoErrors()
            ->assertSee('Produk dinonaktifkan karena sudah tercatat dalam transaksi.');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'is_active' => false,
        ]);
        $this->assertDatabaseHas('transaction_details', [
            'product_id' => $product->id,
        ]);
        Storage::disk('public')->assertExists($imagePath);
    }

    public function test_product_active_status_is_persisted_when_created()
    {
        Storage::fake('public');

        Livewire::actingAs($this->user)
            ->test('pages::product')
            ->call('openCreate')
            ->set('category_id', $this->category->id)
            ->set('name', 'Produk Nonaktif')
            ->set('price', 10000)
            ->set('is_active', false)
            ->set('image', UploadedFile::fake()->image('product.jpg'))
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('products', [
            'name' => 'Produk Nonaktif',
            'is_active' => false,
        ]);
    }

    public function test_deactivated_product_can_be_reactivated_from_product_form()
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Produk Nonaktif',
            'price' => 10000,
            'is_active' => false,
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::product')
            ->call('openEdit', $product)
            ->set('is_active', true)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'is_active' => true,
        ]);
    }

    public function test_inactive_product_can_be_reactivated_from_product_list_action()
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Produk Nonaktif',
            'price' => 10000,
            'is_active' => false,
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::product')
            ->assertSee('Aktifkan')
            ->call('activate', $product)
            ->assertSee('Produk berhasil diaktifkan kembali.');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'is_active' => true,
        ]);
    }
}
