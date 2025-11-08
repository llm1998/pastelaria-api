<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Mail;
use App\Jobs\SendPurchaseOrderEmail;
use Tests\TestCase;

class PurchaseOrderControllerTest extends TestCase
{
    /**
     * Test that purchase orders list can be retrieved
     */
    public function test_index_returns_purchase_orders_list(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        PurchaseOrder::factory()->count(3)->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $response = $this->get('/purchase-orders');

        $response->assertResponseStatus(200);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'data' => [
                    '*' => [
                        'id',
                        'customer_id',
                        'product_id',
                        'created_at',
                        'updated_at',
                        'customer',
                        'product'
                    ]
                ]
            ]
        ]);
    }

    /**
     * Test purchase order creation with valid data
     */
    public function test_store_creates_purchase_order_with_valid_data(): void
    {
        Queue::fake();
        
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();

        $orderData = [
            'customerId' => $customer->id,
            'productId' => $product->id
        ];

        $response = $this->post('/purchase-orders', $orderData);

        $response->assertResponseStatus(201);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'id',
                'customer_id',
                'product_id',
                'created_at',
                'updated_at',
                'customer',
                'product'
            ]
        ]);

        $this->seeInDatabase('purchase_orders', [
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        // Verify email job was dispatched
        Queue::assertPushed(SendPurchaseOrderEmail::class);
    }

    /**
     * Test purchase order creation fails without required fields
     */
    public function test_store_fails_with_missing_required_fields(): void
    {
        $orderData = [
            // Missing customerId and productId
        ];

        $response = $this->post('/purchase-orders', $orderData);

        $response->assertResponseStatus(422);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'customerId',
                'productId'
            ]
        ]);
    }

    /**
     * Test purchase order creation fails with invalid customer ID
     */
    public function test_store_fails_with_invalid_customer_id(): void
    {
        $product = Product::factory()->create();

        $orderData = [
            'customerId' => 999999, // Non-existent customer
            'productId' => $product->id
        ];

        $response = $this->post('/purchase-orders', $orderData);

        $response->assertResponseStatus(422);
        $this->seeJson(['success' => false]);
    }

    /**
     * Test purchase order creation fails with invalid product ID
     */
    public function test_store_fails_with_invalid_product_id(): void
    {
        $customer = Customer::factory()->create();

        $orderData = [
            'customerId' => $customer->id,
            'productId' => 999999 // Non-existent product
        ];

        $response = $this->post('/purchase-orders', $orderData);

        $response->assertResponseStatus(422);
        $this->seeJson(['success' => false]);
    }

    /**
     * Test purchase order can be retrieved by ID
     */
    public function test_show_returns_specific_purchase_order(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $response = $this->get("/purchase-orders/{$order->id}");

        $response->assertResponseStatus(200);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'id',
                'customer_id',
                'product_id',
                'created_at',
                'updated_at',
                'customer',
                'product'
            ]
        ]);

        $this->seeJson([
            'id' => $order->id,
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);
    }

    /**
     * Test show returns 404 for non-existent purchase order
     */
    public function test_show_returns_404_for_non_existent_purchase_order(): void
    {
        $response = $this->get('/purchase-orders/999999');

        $response->assertResponseStatus(404);
        $this->seeJson([
            'success' => false,
            'message' => 'Purchase order not found'
        ]);
    }

    /**
     * Test purchase order can be updated with valid data
     */
    public function test_update_modifies_purchase_order_with_valid_data(): void
    {
        $customer1 = Customer::factory()->create();
        $customer2 = Customer::factory()->create();
        $product1 = Product::factory()->create();
        $product2 = Product::factory()->create();
        
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer1->id,
            'product_id' => $product1->id
        ]);
        
        $updateData = [
            'customerId' => $customer2->id,
            'productId' => $product2->id
        ];

        $response = $this->put("/purchase-orders/{$order->id}", $updateData);

        $response->assertResponseStatus(200);
        $this->seeInDatabase('purchase_orders', [
            'id' => $order->id,
            'customer_id' => $customer2->id,
            'product_id' => $product2->id
        ]);
    }

    /**
     * Test update fails with invalid customer ID
     */
    public function test_update_fails_with_invalid_customer_id(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $updateData = [
            'customerId' => 999999, // Non-existent customer
        ];

        $response = $this->put("/purchase-orders/{$order->id}", $updateData);

        $response->assertResponseStatus(422);
        $this->seeJson(['success' => false]);
    }

    /**
     * Test purchase order can be soft deleted
     */
    public function test_destroy_soft_deletes_purchase_order(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $response = $this->delete("/purchase-orders/{$order->id}");

        $response->assertResponseStatus(200);
        $this->seeJson([
            'success' => true,
            'message' => 'Purchase order deleted successfully'
        ]);

        // Verify soft delete
        $this->notSeeInDatabase('purchase_orders', [
            'id' => $order->id,
            'deleted_at' => null
        ]);

        $this->seeInDatabase('purchase_orders', [
            'id' => $order->id
        ]);
    }

    /**
     * Test destroy returns 404 for non-existent purchase order
     */
    public function test_destroy_returns_404_for_non_existent_purchase_order(): void
    {
        $response = $this->delete('/purchase-orders/999999');

        $response->assertResponseStatus(404);
        $this->seeJson([
            'success' => false,
            'message' => 'Purchase order not found'
        ]);
    }

    /**
     * Test purchase orders can be filtered by customer ID
     */
    public function test_index_can_filter_by_customer_id(): void
    {
        $customer1 = Customer::factory()->create();
        $customer2 = Customer::factory()->create();
        $product = Product::factory()->create();

        PurchaseOrder::factory()->create([
            'customer_id' => $customer1->id,
            'product_id' => $product->id
        ]);
        PurchaseOrder::factory()->create([
            'customer_id' => $customer2->id,
            'product_id' => $product->id
        ]);

        $response = $this->get("/purchase-orders?customerId={$customer1->id}");

        $response->assertResponseStatus(200);
        $this->seeJson(['customer_id' => $customer1->id]);
        $this->dontSeeJson(['customer_id' => $customer2->id]);
    }

    /**
     * Test purchase orders can be filtered by product ID
     */
    public function test_index_can_filter_by_product_id(): void
    {
        $customer = Customer::factory()->create();
        $product1 = Product::factory()->create();
        $product2 = Product::factory()->create();

        PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product1->id
        ]);
        PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product2->id
        ]);

        $response = $this->get("/purchase-orders?productId={$product1->id}");

        $response->assertResponseStatus(200);
        $this->seeJson(['product_id' => $product1->id]);
        $this->dontSeeJson(['product_id' => $product2->id]);
    }

    /**
     * Test pagination works correctly
     */
    public function test_index_pagination_works(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        
        PurchaseOrder::factory()->count(20)->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $response = $this->get('/purchase-orders?per_page=5');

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
     * Test purchase order includes customer and product relationships
     */
    public function test_purchase_order_includes_relationships(): void
    {
        $customer = Customer::factory()->create(['name' => 'João Silva']);
        $product = Product::factory()->create(['name' => 'Pastel de Carne']);
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $response = $this->get("/purchase-orders/{$order->id}");

        $response->assertResponseStatus(200);
        $this->seeJson([
            'customer' => [
                'id' => $customer->id,
                'name' => 'João Silva'
            ],
            'product' => [
                'id' => $product->id,
                'name' => 'Pastel de Carne'
            ]
        ]);
    }
}