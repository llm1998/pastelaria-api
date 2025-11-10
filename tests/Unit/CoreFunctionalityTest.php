<?php

namespace Tests\Unit;

use App\Jobs\SendPurchaseOrderEmail;
use App\Mail\PurchaseOrderCreated;
use App\Models\Customer;
use App\Models\Product;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class CoreFunctionalityTest extends TestCase
{
    /**
     * Test models have correct relationships
     */
    public function test_models_have_correct_relationships(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        // Test relationships
        $this->assertInstanceOf(Customer::class, $order->customer);
        $this->assertInstanceOf(Product::class, $order->product);
        $this->assertEquals($customer->id, $order->customer->id);
        $this->assertEquals($product->id, $order->product->id);
    }

    /**
     * Test soft delete functionality
     */
    public function test_models_support_soft_delete(): void
    {
        $customer = Customer::factory()->create(['email' => 'soft_delete_test_' . time() . '@example.com']);
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        // Test soft deletion
        $customer->delete();
        $product->delete();
        $order->delete();

        // Should be hidden from normal queries
        $this->assertEquals(0, Customer::where('id', $customer->id)->count());
        $this->assertEquals(0, Product::where('id', $product->id)->count());
        $this->assertEquals(0, PurchaseOrder::where('id', $order->id)->count());

        // But visible in withTrashed queries
        $this->assertEquals(1, Customer::withTrashed()->where('id', $customer->id)->count());
        $this->assertEquals(1, Product::withTrashed()->where('id', $product->id)->count());
        $this->assertEquals(1, PurchaseOrder::withTrashed()->where('id', $order->id)->count());
    }

    /**
     * Test email job is dispatched when order created
     */
    public function test_email_job_is_dispatched_when_order_created(): void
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
        Queue::assertPushed(SendPurchaseOrderEmail::class);
    }

    /**
     * Test email contains correct order information
     */
    public function test_email_contains_order_details(): void
    {
        Mail::fake();

        $customer = Customer::factory()->create([
            'name' => 'João Silva',
            'email' => 'email_test_' . time() . '@example.com'
        ]);
        $product = Product::factory()->create([
            'name' => 'Pastel de Carne',
            'price' => 5.50
        ]);
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        Mail::to($customer->email)->send(new PurchaseOrderCreated($order));

        Mail::assertSent(PurchaseOrderCreated::class, function ($mail) use ($order, $customer) {
            return $mail->hasTo($customer->email) &&
                   $mail->order->id === $order->id;
        });

    }

    /**
     * Test models use HasFactory trait
     */
    public function test_models_use_has_factory_trait(): void
    {
        // Test that factories work correctly
        $customer = Customer::factory()->make();
        $product = Product::factory()->make();
        $order = PurchaseOrder::factory()->make();

        $this->assertInstanceOf(Customer::class, $customer);
        $this->assertInstanceOf(Product::class, $product);
        $this->assertInstanceOf(PurchaseOrder::class, $order);

        // Test required attributes are present
        $this->assertNotEmpty($customer->name);
        $this->assertNotEmpty($customer->email);
        $this->assertNotEmpty($product->name);
        $this->assertNotNull($product->price);
        $this->assertNotNull($order->customer_id);
        $this->assertNotNull($order->product_id);
    }

    /**
     * Test model validation and constraints
     */
    public function test_model_validation_and_constraints(): void
    {
        $email = 'unique_constraint_' . time() . '@example.com';
        $customer = Customer::factory()->create(['email' => $email]);
        
        // Test email uniqueness
        $this->expectException(\Exception::class);
        Customer::factory()->create(['email' => $email]);
    }
}
