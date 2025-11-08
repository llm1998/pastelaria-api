<?php

namespace Tests\Feature;

use App\Models\Product;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    /**
     * Valid base64 image for testing
     */
    private string $validBase64Image = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    /**
     * Test that products list can be retrieved
     */
    public function test_index_returns_products_list(): void
    {
        Product::factory()->count(3)->create();

        $response = $this->get('/products');

        $response->assertResponseStatus(200);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'price',
                        'photo',
                        'created_at',
                        'updated_at'
                    ]
                ]
            ]
        ]);
    }

    /**
     * Test product creation with valid data
     */
    public function test_store_creates_product_with_valid_data(): void
    {
        $productData = [
            'name' => 'Pastel de Carne',
            'price' => 5.50,
            'photo' => $this->validBase64Image
        ];

        $response = $this->post('/products', $productData);

        $response->assertResponseStatus(201);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'id',
                'name',
                'price',
                'photo',
                'created_at',
                'updated_at'
            ]
        ]);

        $this->seeInDatabase('products', [
            'name' => 'Pastel de Carne',
            'price' => 5.50
        ]);
    }

    /**
     * Test product creation fails without required fields
     */
    public function test_store_fails_with_missing_required_fields(): void
    {
        $productData = [
            'price' => 5.50
            // Missing name and photo
        ];

        $response = $this->post('/products', $productData);

        $response->assertResponseStatus(422);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'name',
                'photo'
            ]
        ]);
    }

    /**
     * Test product creation fails without photo
     */
    public function test_store_fails_without_photo(): void
    {
        $productData = [
            'name' => 'Pastel de Carne',
            'price' => 5.50
            // Missing photo
        ];

        $response = $this->post('/products', $productData);

        $response->assertResponseStatus(422);
        $this->seeJson(['success' => false]);
    }

    /**
     * Test product creation fails with invalid price
     */
    public function test_store_fails_with_invalid_price(): void
    {
        $productData = [
            'name' => 'Pastel de Carne',
            'price' => -1.00, // Invalid negative price
            'photo' => $this->validBase64Image
        ];

        $response = $this->post('/products', $productData);

        $response->assertResponseStatus(422);
        $this->seeJson(['success' => false]);
    }

    /**
     * Test product creation fails with zero price
     */
    public function test_store_fails_with_zero_price(): void
    {
        $productData = [
            'name' => 'Pastel de Carne',
            'price' => 0.00, // Invalid zero price
            'photo' => $this->validBase64Image
        ];

        $response = $this->post('/products', $productData);

        $response->assertResponseStatus(422);
        $this->seeJson(['success' => false]);
    }

    /**
     * Test product creation fails with invalid base64 image
     */
    public function test_store_fails_with_invalid_base64_image(): void
    {
        $productData = [
            'name' => 'Pastel de Carne',
            'price' => 5.50,
            'photo' => 'invalid-base64-string'
        ];

        $response = $this->post('/products', $productData);

        $response->assertResponseStatus(422);
        $this->seeJson(['success' => false]);
    }

    /**
     * Test product can be retrieved by ID
     */
    public function test_show_returns_specific_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->get("/products/{$product->id}");

        $response->assertResponseStatus(200);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'id',
                'name',
                'price',
                'photo',
                'created_at',
                'updated_at'
            ]
        ]);

        $this->seeJson([
            'id' => $product->id,
            'name' => $product->name
        ]);
    }

    /**
     * Test show returns 404 for non-existent product
     */
    public function test_show_returns_404_for_non_existent_product(): void
    {
        $response = $this->get('/products/999999');

        $response->assertResponseStatus(404);
    }

    /**
     * Test product can be updated with valid data
     */
    public function test_update_modifies_product_with_valid_data(): void
    {
        $product = Product::factory()->create();
        
        $updateData = [
            'name' => 'Nome Atualizado',
            'price' => 10.00
        ];

        $response = $this->put("/products/{$product->id}", $updateData);

        $response->assertResponseStatus(200);
        $this->seeInDatabase('products', [
            'id' => $product->id,
            'name' => 'Nome Atualizado',
            'price' => 10.00
        ]);
    }

    /**
     * Test product update with new image
     */
    public function test_update_can_change_image(): void
    {
        $product = Product::factory()->create();
        
        $updateData = [
            'photo' => $this->validBase64Image
        ];

        $response = $this->put("/products/{$product->id}", $updateData);

        $response->assertResponseStatus(200);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'id',
                'name',
                'price',
                'photo',
                'created_at',
                'updated_at'
            ]
        ]);
    }

    /**
     * Test product update fails with invalid price
     */
    public function test_update_fails_with_invalid_price(): void
    {
        $product = Product::factory()->create();
        
        $updateData = [
            'price' => -5.00
        ];

        $response = $this->put("/products/{$product->id}", $updateData);

        $response->assertResponseStatus(422);
        $this->seeJson(['success' => false]);
    }

    /**
     * Test product can be soft deleted
     */
    public function test_destroy_soft_deletes_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->delete("/products/{$product->id}");

        $response->assertResponseStatus(200);
        $this->seeJson([
            'success' => true,
            'message' => 'Product deleted successfully'
        ]);

        // Verify soft delete
        $this->notSeeInDatabase('products', [
            'id' => $product->id,
            'deleted_at' => null
        ]);

        $this->seeInDatabase('products', [
            'id' => $product->id
        ]);
    }

    /**
     * Test destroy returns 404 for non-existent product
     */
    public function test_destroy_returns_404_for_non_existent_product(): void
    {
        $response = $this->delete('/products/999999');

        $response->assertResponseStatus(404);
    }

    /**
     * Test products can be filtered by query
     */
    public function test_index_with_query_filter_works(): void
    {
        Product::factory()->create(['name' => 'Pastel de Carne']);
        Product::factory()->create(['name' => 'Pastel de Queijo']);
        Product::factory()->create(['name' => 'Coca Cola']);

        $response = $this->get('/products?query=Pastel');

        $response->assertResponseStatus(200);
        $this->seeJson(['name' => 'Pastel de Carne']);
        $this->seeJson(['name' => 'Pastel de Queijo']);
        $this->dontSeeJson(['name' => 'Coca Cola']);
    }

    /**
     * Test pagination works correctly
     */
    public function test_index_pagination_works(): void
    {
        Product::factory()->count(20)->create();

        $response = $this->get('/products?per_page=5');

        $response->assertResponseStatus(200);
        $this->seeJsonStructure([
            'data' => [
                'data',
                'per_page',
                'current_page',
                'next_page_url',
                'prev_page_url'
            ]
        ]);
    }

    /**
     * Test price validation accepts decimal values
     */
    public function test_store_accepts_decimal_price(): void
    {
        $productData = [
            'name' => 'Pastel de Carne',
            'price' => 5.75,
            'photo' => $this->validBase64Image
        ];

        $response = $this->post('/products', $productData);

        $response->assertResponseStatus(201);
        $this->seeInDatabase('products', [
            'name' => 'Pastel de Carne',
            'price' => 5.75
        ]);
    }

    /**
     * Test name field has maximum length validation
     */
    public function test_store_fails_with_name_too_long(): void
    {
        $productData = [
            'name' => str_repeat('a', 256), // More than 255 characters
            'price' => 5.50,
            'photo' => $this->validBase64Image
        ];

        $response = $this->post('/products', $productData);

        $response->assertResponseStatus(422);
        $this->seeJson(['success' => false]);
    }
}