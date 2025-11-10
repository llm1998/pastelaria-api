<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\PurchaseOrder;
use Tests\TestCase;

class PurchaseOrderControllerTest extends TestCase
{
    /**
     * Test purchase order creation with valid data
     */
    public function test_store_creates_purchase_order_with_valid_data(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();

        $orderData = [
            'customerId' => $customer->id,
            'productId' => $product->id
        ];

        $response = $this->post('/purchase-orders', $orderData);

        $response->assertResponseStatus(201);
        $this->seeInDatabase('purchase_orders', [
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);
    }

    /**
     * Test purchase order creation fails with invalid customer
     */
    public function test_store_fails_with_invalid_customer_id(): void
    {
        $product = Product::factory()->create();

        $orderData = [
            'customerId' => 999999,
            'productId' => $product->id
        ];

        $response = $this->post('/purchase-orders', $orderData);

        $response->assertResponseStatus(422);
    }

    /**
     * Test purchase order includes relationships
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
        $this->seeJsonStructure([
            'data' => [
                'customer' => ['id', 'name'],
                'product' => ['id', 'name']
            ]
        ]);
    }

    /**
     * Test purchase order can be soft deleted
     */
    public function test_destroy_soft_deletes_purchase_order(): void
    {
        $customer = Customer::factory()->create(['email' => 'order_delete_test_' . time() . '@example.com']);
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $response = $this->delete("/purchase-orders/{$order->id}");

        $response->assertResponseStatus(200);
        
        // Check that order is soft deleted
        $this->assertNull(PurchaseOrder::find($order->id));
        $this->assertNotNull(PurchaseOrder::withTrashed()->find($order->id));
    }
}
