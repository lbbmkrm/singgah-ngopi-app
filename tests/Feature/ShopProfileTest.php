<?php

namespace Tests\Feature;

use App\Models\ShopProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ShopProfileTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Storage::fake('public');
    }

    public function test_guest_cannot_access_shop_profile_settings(): void
    {
        $this->get(route('shop-profile'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_access_landing_page_settings(): void
    {
        $this->actingAs($this->user)
            ->get(route('shop-profile'))
            ->assertSuccessful();
    }

    public function test_form_is_empty_when_no_profile_exists_yet(): void
    {
        Livewire::actingAs($this->user)
            ->test('pages::shop-profile')
            ->assertSet('shop_name', null)
            ->assertSet('description', null);
    }

    public function test_form_loads_existing_profile_data(): void
    {
        ShopProfile::create([
            'shop_name' => 'Singgah Ngopi',
            'description' => 'Kedai kopi rumahan',
            'address' => 'Sei Mencirim, Deli Serdang',
            'opening_hours' => 'Senin-Minggu, 08:00-22:00',
            'instagram' => '@singgahngopi',
            'tiktok' => '@singgahngopi',
            'whatsapp' => '08123456789',
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::shop-profile')
            ->assertSet('shop_name', 'Singgah Ngopi')
            ->assertSet('address', 'Sei Mencirim, Deli Serdang')
            ->assertSet('instagram', '@singgahngopi');
    }

    public function test_landing_page_builds_tiktok_link_from_username(): void
    {
        ShopProfile::create([
            'shop_name' => 'Singgah Ngopi',
            'tiktok' => '@singgahngopi',
        ]);

        $this->get(route('home'))
            ->assertSuccessful()
            ->assertSee('href="https://www.tiktok.com/@singgahngopi"', false);
    }

    public function test_landing_page_normalizes_a_tiktok_profile_url(): void
    {
        ShopProfile::create([
            'shop_name' => 'Singgah Ngopi',
            'tiktok' => 'https://www.tiktok.com/@singgahngopi?lang=id',
        ]);

        $this->get(route('home'))
            ->assertSuccessful()
            ->assertSee('href="https://www.tiktok.com/@singgahngopi"', false)
            ->assertDontSee('href="https://www.tiktok.com/@https://', false);
    }

    public function test_validation_fails_when_shop_name_is_empty(): void
    {
        Livewire::actingAs($this->user)
            ->test('pages::shop-profile')
            ->set('shop_name', '')
            ->call('save')
            ->assertHasErrors(['shop_name' => 'required']);
    }

    public function test_can_create_profile_when_none_exists(): void
    {
        Livewire::actingAs($this->user)
            ->test('pages::shop-profile')
            ->set('shop_name', 'Singgah Ngopi')
            ->set('description', 'Kedai kopi rumahan')
            ->set('address', 'Sei Mencirim')
            ->set('opening_hours', '08:00-22:00')
            ->set('instagram', '@singgahngopi')
            ->set('tiktok', '@singgahngopi')
            ->set('whatsapp', '08123456789')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('shop_profiles', [
            'shop_name' => 'Singgah Ngopi',
            'address' => 'Sei Mencirim',
        ]);
        $this->assertDatabaseCount('shop_profiles', 1);
    }

    public function test_can_update_existing_profile_without_creating_duplicate(): void
    {
        ShopProfile::create(['shop_name' => 'Nama Lama']);

        Livewire::actingAs($this->user)
            ->test('pages::shop-profile')
            ->set('shop_name', 'Nama Baru')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('shop_profiles', 1);
        $this->assertDatabaseHas('shop_profiles', ['shop_name' => 'Nama Baru']);
    }

    public function test_can_upload_logo(): void
    {
        $file = UploadedFile::fake()->image('logo.jpg');

        Livewire::actingAs($this->user)
            ->test('pages::shop-profile')
            ->set('shop_name', 'Singgah Ngopi')
            ->set('logo', $file)
            ->call('save')
            ->assertHasNoErrors();

        $profile = ShopProfile::first();
        Storage::disk('public')->assertExists($profile->logo);
    }

    public function test_rejects_non_image_file_for_logo(): void
    {
        $file = UploadedFile::fake()->create('dokumen.pdf', 500);

        Livewire::actingAs($this->user)
            ->test('pages::shop-profile')
            ->set('shop_name', 'Singgah Ngopi')
            ->set('logo', $file)
            ->call('save')
            ->assertHasErrors(['logo']);
    }

    public function test_uploading_new_logo_removes_old_logo_file(): void
    {
        Storage::disk('public')->put('shop/logo-lama.jpg', 'dummy-content');

        ShopProfile::create([
            'shop_name' => 'Singgah Ngopi',
            'logo' => 'shop/logo-lama.jpg',
        ]);

        $newFile = UploadedFile::fake()->image('logo-baru.jpg');

        Livewire::actingAs($this->user)
            ->test('pages::shop-profile')
            ->set('logo', $newFile)
            ->call('save')
            ->assertHasNoErrors();

        Storage::disk('public')->assertMissing('shop/logo-lama.jpg');

        $profile = ShopProfile::first();
        Storage::disk('public')->assertExists($profile->logo);
    }

    public function test_updating_profile_without_new_logo_keeps_existing_logo(): void
    {
        ShopProfile::create([
            'shop_name' => 'Singgah Ngopi',
            'logo' => 'shop/logo-lama.jpg',
        ]);

        Livewire::actingAs($this->user)
            ->test('pages::shop-profile')
            ->set('description', 'Deskripsi baru')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('shop_profiles', [
            'description' => 'Deskripsi baru',
            'logo' => 'shop/logo-lama.jpg',
        ]);
    }
}
