<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin    = User::factory()->create();
        $this->category = Category::create(['name' => 'Electronics']);
    }

    private function actingAsAdmin()
    {
        return $this->actingAs($this->admin, 'sanctum');
    }

    public function test_unauthenticated_request_is_rejected(): void
    {
        $this->getJson('/api/products')->assertStatus(401);
    }

    public function test_can_list_products(): void
    {
        Product::create([
            'category_id' => $this->category->id,
            'name'        => 'Test Product',
            'price'       => 9.99,
            'stock'       => 10,
            'enabled'     => true,
        ]);

        $this->actingAsAdmin()
            ->getJson('/api/products')
            ->assertStatus(200)
            ->assertJsonStructure(['data', 'meta']);
    }

    public function test_can_filter_products_by_category(): void
    {
        $other = Category::create(['name' => 'Books']);

        Product::create(['category_id' => $this->category->id, 'name' => 'Phone', 'price' => 499, 'stock' => 5, 'enabled' => true]);
        Product::create(['category_id' => $other->id, 'name' => 'Novel', 'price' => 15, 'stock' => 20, 'enabled' => true]);

        $response = $this->actingAsAdmin()
            ->getJson('/api/products?category_id=' . $this->category->id)
            ->assertStatus(200);

        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('Phone', $response->json('data.0.name'));
    }

    public function test_can_create_product(): void
    {
        $this->actingAsAdmin()
            ->postJson('/api/products', [
                'category_id' => $this->category->id,
                'name'        => 'New Product',
                'description' => 'A great product.',
                'price'       => 49.99,
                'stock'       => 100,
                'enabled'     => true,
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.name', 'New Product')
            ->assertJsonPath('data.category_id', $this->category->id);

        $this->assertDatabaseHas('products', ['name' => 'New Product']);
    }

    public function test_create_product_fails_validation(): void
    {
        $this->actingAsAdmin()
            ->postJson('/api/products', ['name' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'category_id', 'price', 'stock']);
    }

    public function test_can_show_product(): void
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'name'        => 'Show Me',
            'price'       => 19.99,
            'stock'       => 5,
            'enabled'     => true,
        ]);

        $this->actingAsAdmin()
            ->getJson("/api/products/{$product->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.name', 'Show Me')
            ->assertJsonPath('data.category_name', 'Electronics');
    }

    public function test_can_update_product(): void
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'name'        => 'Old Name',
            'price'       => 10.00,
            'stock'       => 5,
            'enabled'     => true,
        ]);

        $other = Category::create(['name' => 'Books']);

        $this->actingAsAdmin()
            ->putJson("/api/products/{$product->id}", [
                'category_id' => $other->id,
                'name'        => 'Updated Name',
                'description' => 'Updated desc.',
                'price'       => 29.99,
                'stock'       => 20,
                'enabled'     => false,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.name', 'Updated Name')
            ->assertJsonPath('data.price', '29.99')
            ->assertJsonPath('data.enabled', false)
            ->assertJsonPath('data.category_name', 'Books');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Updated Name']);
    }

    public function test_can_delete_product(): void
    {
        $product = Product::create([
            'category_id' => $this->category->id,
            'name'        => 'Delete Me',
            'price'       => 1.00,
            'stock'       => 1,
            'enabled'     => true,
        ]);

        $this->actingAsAdmin()
            ->deleteJson("/api/products/{$product->id}")
            ->assertStatus(200);

        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_can_bulk_delete_products(): void
    {
        $p1 = Product::create(['category_id' => $this->category->id, 'name' => 'P1', 'price' => 1, 'stock' => 1, 'enabled' => true]);
        $p2 = Product::create(['category_id' => $this->category->id, 'name' => 'P2', 'price' => 2, 'stock' => 2, 'enabled' => true]);

        $this->actingAsAdmin()
            ->deleteJson('/api/products/bulk-delete', ['ids' => [$p1->id, $p2->id]])
            ->assertStatus(200);

        $this->assertSoftDeleted('products', ['id' => $p1->id]);
        $this->assertSoftDeleted('products', ['id' => $p2->id]);
    }
}
