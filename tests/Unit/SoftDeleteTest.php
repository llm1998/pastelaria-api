<?php

namespace Tests\Unit;

use App\Models\Customer;
use App\Models\Product;
use App\Models\PurchaseOrder;
use Tests\TestCase;

class SoftDeleteTest extends TestCase
{
    /**
     * Test customer can be soft deleted
     */
    public function test_customer_can_be_soft_deleted(): void
    {
        $customer = Customer::factory()->create();
        $customerId = $customer->id;

        // Soft delete the customer
        $customer->delete();

        // Verify customer is soft deleted (has deleted_at timestamp)
        $this->seeInDatabase('customers', [
            'id' => $customerId,
            'deleted_at' => $customer->fresh()->deleted_at
        ]);
        
        // Verify customer is not found in normal queries
        $this->assertNull(Customer::find($customerId));
        
        // Verify customer can be found with trashed
        $this->assertNotNull(Customer::withTrashed()->find($customerId));
    }

    /**
     * Test product can be soft deleted
     */
    public function test_product_can_be_soft_deleted(): void
    {
        $product = Product::factory()->create();
        $productId = $product->id;

        // Soft delete the product
        $product->delete();

        // Verify product is soft deleted (has deleted_at timestamp)
        $this->seeInDatabase('products', [
            'id' => $productId,
            'deleted_at' => $product->fresh()->deleted_at
        ]);
        
        // Verify product is not found in normal queries
        $this->assertNull(Product::find($productId));
        
        // Verify product can be found with trashed
        $this->assertNotNull(Product::withTrashed()->find($productId));
    }

    /**
     * Test purchase order can be soft deleted
     */
    public function test_purchase_order_can_be_soft_deleted(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);
        $orderId = $order->id;

        // Soft delete the order
        $order->delete();

        // Verify order is soft deleted (has deleted_at timestamp)
        $this->seeInDatabase('purchase_orders', [
            'id' => $orderId,
            'deleted_at' => $order->fresh()->deleted_at
        ]);
        
        // Verify order is not found in normal queries
        $this->assertNull(PurchaseOrder::find($orderId));
        
        // Verify order can be found with trashed
        $this->assertNotNull(PurchaseOrder::withTrashed()->find($orderId));
    }

    /**
     * Test soft deleted records are hidden from queries
     */
    public function test_soft_deleted_records_are_hidden_from_queries(): void
    {
        // Create customers
        $customer1 = Customer::factory()->create(['name' => 'Active Customer']);
        $customer2 = Customer::factory()->create(['name' => 'Deleted Customer']);
        
        // Delete one customer
        $customer2->delete();
        
        // Verify only active customer is returned
        $customers = Customer::all();
        $this->assertEquals(1, $customers->count());
        $this->assertEquals('Active Customer', $customers->first()->name);
        
        // Verify both customers are returned with trashed
        $allCustomers = Customer::withTrashed()->get();
        $this->assertEquals(2, $allCustomers->count());
    }

    /**
     * Test soft deleted records can be restored
     */
    public function test_soft_deleted_records_can_be_restored(): void
    {
        $customer = Customer::factory()->create(['name' => 'Test Customer']);
        $customerId = $customer->id;
        
        // Soft delete the customer
        $customer->delete();
        $this->assertNotNull(Customer::withTrashed()->find($customerId)->deleted_at);
        
        // Restore the customer
        $customer->restore();
        
        // Verify customer is restored
        $this->seeInDatabase('customers', [
            'id' => $customerId,
            'name' => 'Test Customer',
            'deleted_at' => null
        ]);
        
        // Verify customer can be found normally
        $restoredCustomer = Customer::find($customerId);
        $this->assertNotNull($restoredCustomer);
        $this->assertEquals('Test Customer', $restoredCustomer->name);
    }

    /**
     * Test force delete permanently removes record
     */
    public function test_force_delete_permanently_removes_record(): void
    {
        $customer = Customer::factory()->create();
        $customerId = $customer->id;
        
        // Force delete the customer
        $customer->forceDelete();
        
        // Verify customer is completely removed from database
        $this->notSeeInDatabase('customers', ['id' => $customerId]);
        
        // Verify customer cannot be found even with trashed
        $this->assertNull(Customer::withTrashed()->find($customerId));
    }

    /**
     * Test relationships work with soft deleted records
     */
    public function test_relationships_work_with_soft_deleted_records(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);
        
        // Soft delete the customer
        $customer->delete();
        
        // Order should still exist but not show in customer's orders
        $this->assertNotNull(PurchaseOrder::find($order->id));
        $this->assertEquals(0, Customer::find($customer->id)?->purchaseOrders()->count() ?? 0);
        
        // Order should show in deleted customer's orders with trashed
        $deletedCustomer = Customer::withTrashed()->find($customer->id);
        $this->assertEquals(1, $deletedCustomer->purchaseOrders()->count());
    }

    /**
     * Test cascade behavior with soft deletes
     */
    public function test_cascade_behavior_with_soft_deletes(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);
        
        // When customer is soft deleted, orders should remain
        $customer->delete();
        
        // Order should still exist (Laravel soft delete doesn't cascade by default)
        $this->assertNotNull(PurchaseOrder::find($order->id));
        $this->assertEquals($customer->id, $order->customer_id);
    }

    /**
     * Test only trashed records query
     */
    public function test_only_trashed_records_query(): void
    {
        $customer1 = Customer::factory()->create(['name' => 'Active Customer']);
        $customer2 = Customer::factory()->create(['name' => 'Deleted Customer']);
        
        // Delete one customer
        $customer2->delete();
        
        // Query only trashed customers
        $trashedCustomers = Customer::onlyTrashed()->get();
        
        $this->assertEquals(1, $trashedCustomers->count());
        $this->assertEquals('Deleted Customer', $trashedCustomers->first()->name);
    }

    /**
     * Test soft delete preserves all other data
     */
    public function test_soft_delete_preserves_all_other_data(): void
    {
        $customer = Customer::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '123456789',
            'address' => 'Test Address'
        ]);
        $customerId = $customer->id;
        
        // Soft delete the customer
        $customer->delete();
        
        // Retrieve the soft deleted customer
        $deletedCustomer = Customer::withTrashed()->find($customerId);
        
        // Verify all data is preserved
        $this->assertEquals('John Doe', $deletedCustomer->name);
        $this->assertEquals('john@example.com', $deletedCustomer->email);
        $this->assertEquals('123456789', $deletedCustomer->phone);
        $this->assertEquals('Test Address', $deletedCustomer->address);
        $this->assertNotNull($deletedCustomer->deleted_at);
    }

    /**
     * Test multiple soft deletes and restores
     */
    public function test_multiple_soft_deletes_and_restores(): void
    {
        $customer = Customer::factory()->create(['name' => 'Test Customer']);
        $customerId = $customer->id;
        
        // Delete and restore multiple times
        $customer->delete();
        $this->assertNotNull(Customer::withTrashed()->find($customerId)->deleted_at);
        
        $customer->restore();
        $this->seeInDatabase('customers', ['id' => $customerId, 'deleted_at' => null]);
        
        $customer->delete();
        $this->assertNotNull(Customer::withTrashed()->find($customerId)->deleted_at);
        
        $customer->restore();
        $this->seeInDatabase('customers', ['id' => $customerId, 'deleted_at' => null]);
        
        // Final check - customer should be active
        $activeCustomer = Customer::find($customerId);
        $this->assertNotNull($activeCustomer);
        $this->assertEquals('Test Customer', $activeCustomer->name);
    }

    /**
     * Test soft delete with filter queries still works
     */
    public function test_soft_delete_with_filter_queries(): void
    {
        $customer1 = Customer::factory()->create(['name' => 'John Smith']);
        $customer2 = Customer::factory()->create(['name' => 'John Doe']);
        
        // Delete one customer
        $customer2->delete();
        
        // Filter by name should only return active customers
        $filteredCustomers = Customer::where('name', 'like', '%John%')->get();
        $this->assertEquals(1, $filteredCustomers->count());
        $this->assertEquals('John Smith', $filteredCustomers->first()->name);
        
        // Filter with trashed should return both
        $allFiltered = Customer::withTrashed()->where('name', 'like', '%John%')->get();
        $this->assertEquals(2, $allFiltered->count());
    }
}