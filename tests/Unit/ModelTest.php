<?php

namespace Tests\Unit;

use App\Models\Customer;
use App\Models\Product;
use App\Models\PurchaseOrder;
use Tests\TestCase;

class ModelTest extends TestCase
{
    /**
     * Test Customer model can be created with valid data
     */
    public function test_customer_can_be_created_with_valid_data(): void
    {
        $customerData = [
            'name' => 'João Silva',
            'email' => 'joao@example.com',
            'phone' => '11999999999',
            'address' => 'Rua das Flores, 123',
            'birthdate' => '1990-01-01',
            'neighborhood' => 'Centro',
            'zipcode' => '12345-678'
        ];

        $customer = Customer::create($customerData);

        $this->assertInstanceOf(Customer::class, $customer);
        $this->assertEquals('João Silva', $customer->name);
        $this->assertEquals('joao@example.com', $customer->email);
        $this->assertEquals('11999999999', $customer->phone);
        $this->assertNotNull($customer->id);
    }

    /**
     * Test Customer fillable attributes
     */
    public function test_customer_fillable_attributes(): void
    {
        $customer = new Customer();
        
        $expectedFillable = [
            'name',
            'email',
            'phone',
            'address',
            'birthdate',
            'neighborhood',
            'zipcode',
        ];
        
        $this->assertEquals($expectedFillable, $customer->getFillable());
    }

    /**
     * Test Customer casts attributes correctly
     */
    public function test_customer_casts_attributes(): void
    {
        $customer = Customer::factory()->create([
            'birthdate' => '1990-01-01'
        ]);
        
        $this->assertInstanceOf(\Carbon\Carbon::class, $customer->birthdate);
        $this->assertEquals('1990-01-01', $customer->birthdate->format('Y-m-d'));
    }

    /**
     * Test Product model can be created with valid data
     */
    public function test_product_can_be_created_with_valid_data(): void
    {
        $productData = [
            'name' => 'Pastel de Carne',
            'price' => 5.50,
            'photo' => 'storage/products/pastel-carne.jpg'
        ];

        $product = Product::create($productData);

        $this->assertInstanceOf(Product::class, $product);
        $this->assertEquals('Pastel de Carne', $product->name);
        $this->assertEquals(5.50, $product->price);
        $this->assertEquals('storage/products/pastel-carne.jpg', $product->photo);
        $this->assertNotNull($product->id);
    }

    /**
     * Test Product fillable attributes
     */
    public function test_product_fillable_attributes(): void
    {
        $product = new Product();
        
        $expectedFillable = [
            'name',
            'price',
            'photo',
        ];
        
        $this->assertEquals($expectedFillable, $product->getFillable());
    }

    /**
     * Test Product casts attributes correctly
     */
    public function test_product_casts_attributes(): void
    {
        $product = Product::factory()->create([
            'price' => 5.50
        ]);
        
        $this->assertIsFloat($product->price);
        $this->assertEquals(5.50, $product->price);
    }

    /**
     * Test PurchaseOrder model can be created with valid data
     */
    public function test_purchase_order_can_be_created_with_valid_data(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        
        $orderData = [
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ];

        $order = PurchaseOrder::create($orderData);

        $this->assertInstanceOf(PurchaseOrder::class, $order);
        $this->assertEquals($customer->id, $order->customer_id);
        $this->assertEquals($product->id, $order->product_id);
        $this->assertNotNull($order->id);
    }

    /**
     * Test PurchaseOrder fillable attributes
     */
    public function test_purchase_order_fillable_attributes(): void
    {
        $order = new PurchaseOrder();
        
        $expectedFillable = [
            'customer_id',
            'product_id',
        ];
        
        $this->assertEquals($expectedFillable, $order->getFillable());
    }

    /**
     * Test PurchaseOrder casts attributes correctly
     */
    public function test_purchase_order_casts_attributes(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);
        
        $this->assertIsInt($order->customer_id);
        $this->assertIsInt($order->product_id);
    }

    /**
     * Test Customer implements FilterableTrait
     */
    public function test_customer_implements_filterable_trait(): void
    {
        // Create customers with different names
        Customer::factory()->create(['name' => 'João Silva']);
        Customer::factory()->create(['name' => 'Maria Santos']);
        Customer::factory()->create(['name' => 'Pedro Oliveira']);
        
        // Test filter functionality
        $filteredCustomers = Customer::filter('João')->get();
        
        $this->assertEquals(1, $filteredCustomers->count());
        $this->assertEquals('João Silva', $filteredCustomers->first()->name);
    }

    /**
     * Test Product implements FilterableTrait
     */
    public function test_product_implements_filterable_trait(): void
    {
        // Create products with different names
        Product::factory()->create(['name' => 'Pastel de Carne']);
        Product::factory()->create(['name' => 'Pastel de Queijo']);
        Product::factory()->create(['name' => 'Coca Cola']);
        
        // Test filter functionality
        $filteredProducts = Product::filter('Pastel')->get();
        
        $this->assertEquals(2, $filteredProducts->count());
        $this->assertTrue($filteredProducts->pluck('name')->contains('Pastel de Carne'));
        $this->assertTrue($filteredProducts->pluck('name')->contains('Pastel de Queijo'));
    }

    /**
     * Test Customer uses SoftDeletes trait
     */
    public function test_customer_uses_soft_deletes(): void
    {
        $customer = Customer::factory()->create();
        
        // Check that SoftDeletes trait is used
        $this->assertTrue(method_exists($customer, 'delete'));
        $this->assertTrue(method_exists($customer, 'restore'));
        $this->assertTrue(method_exists($customer, 'forceDelete'));
        
        // Test soft delete functionality
        $customer->delete();
        $this->assertNotNull($customer->deleted_at);
        
        // Verify it's not found in normal queries
        $this->assertNull(Customer::find($customer->id));
        
        // Verify it's found with trashed
        $this->assertNotNull(Customer::withTrashed()->find($customer->id));
    }

    /**
     * Test Product uses SoftDeletes trait
     */
    public function test_product_uses_soft_deletes(): void
    {
        $product = Product::factory()->create();
        
        // Check that SoftDeletes trait is used
        $this->assertTrue(method_exists($product, 'delete'));
        $this->assertTrue(method_exists($product, 'restore'));
        $this->assertTrue(method_exists($product, 'forceDelete'));
        
        // Test soft delete functionality
        $product->delete();
        $this->assertNotNull($product->deleted_at);
        
        // Verify it's not found in normal queries
        $this->assertNull(Product::find($product->id));
        
        // Verify it's found with trashed
        $this->assertNotNull(Product::withTrashed()->find($product->id));
    }

    /**
     * Test PurchaseOrder uses SoftDeletes trait
     */
    public function test_purchase_order_uses_soft_deletes(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);
        
        // Check that SoftDeletes trait is used
        $this->assertTrue(method_exists($order, 'delete'));
        $this->assertTrue(method_exists($order, 'restore'));
        $this->assertTrue(method_exists($order, 'forceDelete'));
        
        // Test soft delete functionality
        $order->delete();
        $this->assertNotNull($order->deleted_at);
        
        // Verify it's not found in normal queries
        $this->assertNull(PurchaseOrder::find($order->id));
        
        // Verify it's found with trashed
        $this->assertNotNull(PurchaseOrder::withTrashed()->find($order->id));
    }

    /**
     * Test Customer timestamps are handled correctly
     */
    public function test_customer_timestamps(): void
    {
        $customer = Customer::factory()->create();
        
        $this->assertNotNull($customer->created_at);
        $this->assertNotNull($customer->updated_at);
        $this->assertInstanceOf(\Carbon\Carbon::class, $customer->created_at);
        $this->assertInstanceOf(\Carbon\Carbon::class, $customer->updated_at);
    }

    /**
     * Test Product timestamps are handled correctly
     */
    public function test_product_timestamps(): void
    {
        $product = Product::factory()->create();
        
        $this->assertNotNull($product->created_at);
        $this->assertNotNull($product->updated_at);
        $this->assertInstanceOf(\Carbon\Carbon::class, $product->created_at);
        $this->assertInstanceOf(\Carbon\Carbon::class, $product->updated_at);
    }

    /**
     * Test PurchaseOrder timestamps are handled correctly
     */
    public function test_purchase_order_timestamps(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);
        
        $this->assertNotNull($order->created_at);
        $this->assertNotNull($order->updated_at);
        $this->assertInstanceOf(\Carbon\Carbon::class, $order->created_at);
        $this->assertInstanceOf(\Carbon\Carbon::class, $order->updated_at);
    }

    /**
     * Test models have correct table names
     */
    public function test_models_have_correct_table_names(): void
    {
        $customer = new Customer();
        $product = new Product();
        $order = new PurchaseOrder();
        
        $this->assertEquals('customers', $customer->getTable());
        $this->assertEquals('products', $product->getTable());
        $this->assertEquals('purchase_orders', $order->getTable());
    }

    /**
     * Test models use HasFactory trait
     */
    public function test_models_use_has_factory_trait(): void
    {
        $this->assertTrue(method_exists(Customer::class, 'factory'));
        $this->assertTrue(method_exists(Product::class, 'factory'));
        $this->assertTrue(method_exists(PurchaseOrder::class, 'factory'));
        
        // Test factories work
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);
        
        $this->assertInstanceOf(Customer::class, $customer);
        $this->assertInstanceOf(Product::class, $product);
        $this->assertInstanceOf(PurchaseOrder::class, $order);
    }

    /**
     * Test Customer model attributes are correctly cast
     */
    public function test_customer_attribute_casting(): void
    {
        $customer = Customer::factory()->create([
            'name' => 'Test Customer',
            'email' => 'test@example.com',
            'phone' => '123456789',
            'address' => 'Test Address',
            'birthdate' => '1990-01-01',
            'neighborhood' => 'Test Neighborhood',
            'zipcode' => '12345-678'
        ]);
        
        $this->assertIsString($customer->name);
        $this->assertIsString($customer->email);
        $this->assertIsString($customer->phone);
        $this->assertIsString($customer->address);
        $this->assertInstanceOf(\Carbon\Carbon::class, $customer->birthdate);
        $this->assertIsString($customer->neighborhood);
        $this->assertIsString($customer->zipcode);
    }
}