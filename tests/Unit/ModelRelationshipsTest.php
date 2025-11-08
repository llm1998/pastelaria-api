<?php

namespace Tests\Unit;

use App\Models\Customer;
use App\Models\Product;
use App\Models\PurchaseOrder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    /**
     * Test Customer has many PurchaseOrders relationship
     */
    public function test_customer_has_many_purchase_orders(): void
    {
        $customer = Customer::factory()->create();
        
        $this->assertInstanceOf(HasMany::class, $customer->purchaseOrders());
        
        // Test the relationship works
        $product = Product::factory()->create();
        PurchaseOrder::factory()->count(3)->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);
        
        $this->assertEquals(3, $customer->purchaseOrders()->count());
    }

    /**
     * Test Customer has many through Products relationship
     */
    public function test_customer_has_many_through_products(): void
    {
        $customer = Customer::factory()->create();
        
        $this->assertInstanceOf(HasManyThrough::class, $customer->products());
        
        // Test the relationship works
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
        
        $customerProducts = $customer->products;
        $this->assertEquals(2, $customerProducts->count());
        $this->assertTrue($customerProducts->contains($product1));
        $this->assertTrue($customerProducts->contains($product2));
    }

    /**
     * Test Product has many PurchaseOrders relationship
     */
    public function test_product_has_many_purchase_orders(): void
    {
        $product = Product::factory()->create();
        
        $this->assertInstanceOf(HasMany::class, $product->purchaseOrders());
        
        // Test the relationship works
        $customer = Customer::factory()->create();
        PurchaseOrder::factory()->count(2)->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);
        
        $this->assertEquals(2, $product->purchaseOrders()->count());
    }

    /**
     * Test Product has many through Customers relationship
     */
    public function test_product_has_many_through_customers(): void
    {
        $product = Product::factory()->create();
        
        $this->assertInstanceOf(HasManyThrough::class, $product->customers());
        
        // Test the relationship works
        $customer1 = Customer::factory()->create();
        $customer2 = Customer::factory()->create();
        
        PurchaseOrder::factory()->create([
            'customer_id' => $customer1->id,
            'product_id' => $product->id
        ]);
        PurchaseOrder::factory()->create([
            'customer_id' => $customer2->id,
            'product_id' => $product->id
        ]);
        
        $productCustomers = $product->customers;
        $this->assertEquals(2, $productCustomers->count());
        $this->assertTrue($productCustomers->contains($customer1));
        $this->assertTrue($productCustomers->contains($customer2));
    }

    /**
     * Test PurchaseOrder belongs to Customer relationship
     */
    public function test_purchase_order_belongs_to_customer(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);
        
        $this->assertInstanceOf(BelongsTo::class, $order->customer());
        $this->assertEquals($customer->id, $order->customer->id);
        $this->assertEquals($customer->name, $order->customer->name);
    }

    /**
     * Test PurchaseOrder belongs to Product relationship
     */
    public function test_purchase_order_belongs_to_product(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);
        
        $this->assertInstanceOf(BelongsTo::class, $order->product());
        $this->assertEquals($product->id, $order->product->id);
        $this->assertEquals($product->name, $order->product->name);
    }

    /**
     * Test relationships work with soft deletes
     */
    public function test_relationships_work_with_soft_deletes(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        // Soft delete the order
        $order->delete();
        
        // Verify relationships exclude soft deleted records
        $this->assertEquals(0, $customer->purchaseOrders()->count());
        $this->assertEquals(0, $product->purchaseOrders()->count());
        
        // Verify relationships include soft deleted records when explicitly requested
        $this->assertEquals(1, $customer->purchaseOrders()->withTrashed()->count());
        $this->assertEquals(1, $product->purchaseOrders()->withTrashed()->count());
    }

    /**
     * Test customer can have multiple orders for the same product
     */
    public function test_customer_can_have_multiple_orders_for_same_product(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        
        // Create multiple orders for the same customer and product
        PurchaseOrder::factory()->count(3)->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);
        
        $this->assertEquals(3, $customer->purchaseOrders()->count());
        $this->assertEquals(3, $product->purchaseOrders()->count());
    }

    /**
     * Test customer can order multiple different products
     */
    public function test_customer_can_order_multiple_different_products(): void
    {
        $customer = Customer::factory()->create();
        $product1 = Product::factory()->create();
        $product2 = Product::factory()->create();
        $product3 = Product::factory()->create();
        
        PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product1->id
        ]);
        PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product2->id
        ]);
        PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product3->id
        ]);
        
        $this->assertEquals(3, $customer->purchaseOrders()->count());
        $this->assertEquals(3, $customer->products()->count());
    }

    /**
     * Test product can be ordered by multiple customers
     */
    public function test_product_can_be_ordered_by_multiple_customers(): void
    {
        $product = Product::factory()->create();
        $customer1 = Customer::factory()->create();
        $customer2 = Customer::factory()->create();
        $customer3 = Customer::factory()->create();
        
        PurchaseOrder::factory()->create([
            'customer_id' => $customer1->id,
            'product_id' => $product->id
        ]);
        PurchaseOrder::factory()->create([
            'customer_id' => $customer2->id,
            'product_id' => $product->id
        ]);
        PurchaseOrder::factory()->create([
            'customer_id' => $customer3->id,
            'product_id' => $product->id
        ]);
        
        $this->assertEquals(3, $product->purchaseOrders()->count());
        $this->assertEquals(3, $product->customers()->count());
    }

    /**
     * Test purchase order eager loads relationships by default
     */
    public function test_purchase_order_eager_loads_relationships(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);
        
        // Retrieve the order fresh from database
        $freshOrder = PurchaseOrder::find($order->id);
        
        // Check that relationships are loaded (this is configured in the model with $with property)
        $this->assertTrue($freshOrder->relationLoaded('customer'));
        $this->assertTrue($freshOrder->relationLoaded('product'));
        $this->assertEquals($customer->name, $freshOrder->customer->name);
        $this->assertEquals($product->name, $freshOrder->product->name);
    }
}