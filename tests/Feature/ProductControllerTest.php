<?php

namespace Tests\Feature;

use App\Models\Product;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    private string $validBase64Image;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Base64 encoded transparent 1x1 PNG
        $this->validBase64Image = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChAI/i9KgVwAAAABJRU5ErkJggg==';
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
        $this->seeInDatabase('products', [
            'name' => 'Pastel de Carne',
            'price' => 5.50
        ]);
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
        $this->seeJsonStructure(['price']);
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
        $this->seeJsonStructure(['photo']);
    }

    /**
     * Test product listing with pagination
     */
    public function test_index_pagination_works(): void
    {
        Product::factory()->count(20)->create();

        $response = $this->get('/products?per_page=5');

        $response->assertResponseStatus(200);
        $this->seeJsonStructure([
            'data' => [
                'data',
                'pagination' => [
                    'per_page',
                    'current_page',
                    'has_more_pages'
                ]
            ]
        ]);
    }

    /**
     * Test product can be soft deleted
     */
    public function test_destroy_soft_deletes_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->delete("/products/{$product->id}");

        $response->assertResponseStatus(200);
        
        // Check that product is soft deleted
        $this->assertNull(Product::find($product->id));
        $this->assertNotNull(Product::withTrashed()->find($product->id));
    }
}
