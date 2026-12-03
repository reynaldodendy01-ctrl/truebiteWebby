<?php

namespace Tests\Feature;

use App\Models\FAQ;
use App\Models\Location;
use App\Models\LocationType;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TrueBiteFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin TrueBite',
            'email' => 'admin@truebite.com',
            'role' => 'admin',
            'password' => Hash::make('secret123'),
        ]);
    }

    private function createRegularUser(): User
    {
        return User::create([
            'name' => 'Customer',
            'email' => 'user@truebite.com',
            'role' => 'user',
            'password' => Hash::make('secret123'),
        ]);
    }

    public function test_public_pages_and_product_route_model_binding_work(): void
    {
        $type = LocationType::create(['name' => 'Padel Court']);
        Location::create([
            'name' => 'Just Padel Surabaya',
            'location_type_id' => $type->id,
            'address' => 'Citraland Surabaya',
        ]);
        $product = Product::create([
            'name' => 'TrueBite Original',
            'slug' => 'truebite-original',
            'price' => 42000,
            'protein_grams' => 10,
            'calories' => 260,
            'description' => 'Crispy brownie.',
        ]);
        FAQ::create([
            'question' => 'What is TrueBite?',
            'answer' => 'Protein snack.',
        ]);

        $this->get('/')->assertStatus(200)->assertSee('Padel Court')->assertDontSee('href="/login"', false);
        $this->get('/menu')->assertStatus(200)->assertSee('TrueBite Original');
        $this->get('/menu/' . $product->slug)->assertStatus(200)->assertSee('TrueBite Original');
        $this->get('/menu/non-existent-slug')->assertStatus(404);
        $this->get('/location')->assertStatus(200)->assertSee('Just Padel Surabaya');
        $this->get('/faqs')->assertStatus(200)->assertSee('What is TrueBite?');
    }

    public function test_location_search_and_pagination_preserve_query_string_without_n_plus_one(): void
    {
        $type = LocationType::create(['name' => 'Padel Court']);

        for ($i = 1; $i <= 8; $i++) {
            Location::create([
                'name' => "Padel Spot {$i}",
                'location_type_id' => $type->id,
                'address' => "Address {$i}",
            ]);
        }
        Location::create([
            'name' => 'Wellness Studio',
            'location_type_id' => $type->id,
            'address' => 'Malang',
        ]);

        DB::enableQueryLog();
        $response = $this->get('/location?search=Padel');
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $response->assertStatus(200);
        $response->assertSee('Padel Spot 1');
        $response->assertDontSee('Padel Spot 7');
        $response->assertDontSee('Wellness Studio');
        $response->assertSee('search=Padel&amp;page=2', false);
        $response->assertSee('bg-gorilla text-white', false);

        // Eager loading: count + paginated locations + locationTypes (for modal) + single whereIn location_types = 4 queries total, not N+1.
        $this->assertLessThanOrEqual(5, count($queries));

        $page2 = $this->get('/location?search=Padel&page=2');
        $page2->assertStatus(200)->assertSee('Padel Spot 7')->assertSee('Padel Spot 8');
    }

    public function test_auth_and_admin_middleware_enforce_access_control(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createRegularUser();

        // Guest redirected to login
        $this->post('/faqs', ['question' => 'Q', 'answer' => 'A'])->assertRedirect('/login');

        // Login with wrong credentials fails
        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'wrong',
        ])->assertSessionHasErrors('email');

        // Regular user gets 403 on admin CRUD
        $this->actingAs($user)
            ->post('/faqs', ['question' => 'Q', 'answer' => 'A'])
            ->assertStatus(403);

        // Admin can login and logout
        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'secret123',
        ])->assertRedirect('/');
        $this->assertAuthenticatedAs($admin);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_product_validation_and_image_crud_with_route_model_binding(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        // Invalid numeric inputs should not save
        $this->actingAs($admin)->post('/products', [
            'name' => 'Matcha Bite',
            'price' => 'bukan-angka',
            'protein_grams' => -5,
            'calories' => 'abc',
            'description' => 'Desc',
        ])->assertSessionHasErrors(['price', 'protein_grams', 'calories']);

        $this->assertDatabaseCount('products', 0);

        // Valid create with image upload (slug auto-generated from name)
        $sampleImageBytes = file_get_contents(public_path('images/products/crispy-brownies-original.jpg'));
        $firstImage = UploadedFile::fake()->createWithContent('first.jpg', $sampleImageBytes);
        $this->actingAs($admin)->post('/products', [
            'name' => 'Matcha Bite',
            'price' => 45000,
            'protein_grams' => 10,
            'calories' => 250,
            'image' => $firstImage,
            'description' => 'Crispy matcha brownie.',
        ])->assertRedirect('/menu');

        $product = Product::firstOrFail();
        $this->assertSame('matcha-bite', $product->slug);

        // Creating another product with the same name generates a unique slug (-2)
        $this->actingAs($admin)->post('/products', [
            'name' => 'Matcha Bite',
            'price' => 46000,
            'protein_grams' => 10,
            'calories' => 250,
            'description' => 'Second matcha brownie.',
        ])->assertRedirect('/menu');

        $duplicateProduct = Product::where('id', '!=', $product->id)->firstOrFail();
        $this->assertSame('matcha-bite-2', $duplicateProduct->slug);
        $duplicateProduct->delete();
        $this->assertNotNull($product->image_path);
        Storage::disk('public')->assertExists($product->image_path);
        $oldPath = $product->image_path;

        // Update with new image replaces old image
        $secondImage = UploadedFile::fake()->createWithContent('second.jpg', $sampleImageBytes);
        $this->actingAs($admin)->put('/products/' . $product->id, [
            'name' => 'Matcha Bite Updated',
            'slug' => 'matcha-bite',
            'price' => 47000,
            'protein_grams' => 12,
            'calories' => 240,
            'image' => $secondImage,
            'description' => 'Updated description.',
        ])->assertRedirect('/menu');

        $product->refresh();
        $this->assertSame('Matcha Bite Updated', $product->name);
        $this->assertSame(47000, $product->price);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($product->image_path);
        $newPath = $product->image_path;

        // Delete removes DB record and image
        $this->actingAs($admin)->delete('/products/' . $product->id)->assertRedirect('/menu');
        $this->assertDatabaseCount('products', 0);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_location_type_location_and_faq_crud_with_route_model_binding(): void
    {
        $admin = $this->createAdmin();

        // Create LocationType
        $this->actingAs($admin)->post('/location-types', [
            'name' => 'Gym',
        ])->assertRedirect('/location');
        $type = LocationType::firstOrFail();

        // Update LocationType
        $this->actingAs($admin)->put('/location-types/' . $type->id, [
            'name' => 'Fitness Club',
        ])->assertRedirect('/location');
        $this->assertSame('Fitness Club', $type->fresh()->name);

        // Create Location
        $this->actingAs($admin)->post('/locations', [
            'name' => 'Atlas Gym',
            'location_type_id' => $type->id,
            'address' => 'Surabaya',
            'google_maps_link' => 'https://maps.google.com/?q=Atlas',
        ])->assertRedirect('/location');
        $location = Location::firstOrFail();

        // Cannot delete LocationType while in use
        $this->actingAs($admin)->delete('/location-types/' . $type->id)
            ->assertSessionHasErrors('location_type_delete');
        $this->assertDatabaseCount('location_types', 1);

        // Update Location
        $this->actingAs($admin)->put('/locations/' . $location->id, [
            'name' => 'Atlas Gym West',
            'location_type_id' => $type->id,
            'address' => 'West Surabaya',
        ])->assertRedirect('/location');
        $this->assertSame('Atlas Gym West', $location->fresh()->name);

        // Delete Location, then delete LocationType
        $this->actingAs($admin)->delete('/locations/' . $location->id)->assertRedirect('/location');
        $this->assertDatabaseCount('locations', 0);

        $this->actingAs($admin)->delete('/location-types/' . $type->id)->assertRedirect('/location');
        $this->assertDatabaseCount('location_types', 0);

        // FAQ CRUD
        $this->actingAs($admin)->post('/faqs', [
            'question' => 'Is it gluten free?',
            'answer' => 'Yes.',
        ])->assertRedirect('/faqs');
        $faq = FAQ::firstOrFail();

        $this->actingAs($admin)->put('/faqs/' . $faq->id, [
            'question' => 'Is it halal?',
            'answer' => 'Yes, halal certified.',
        ])->assertRedirect('/faqs');
        $this->assertSame('Is it halal?', $faq->fresh()->question);

        $this->actingAs($admin)->delete('/faqs/' . $faq->id)->assertRedirect('/faqs');
        $this->assertDatabaseCount('faqs', 0);
    }
}
