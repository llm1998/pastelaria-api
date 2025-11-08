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

class PurchaseOrderEmailTest extends TestCase
{

    /**
     * Test that PurchaseOrderCreated mailable can be built
     */
    public function test_purchase_order_email_can_be_built(): void
    {
        $customer = Customer::factory()->create([
            'name' => 'João Silva',
            'email' => 'joao@example.com'
        ]);
        $product = Product::factory()->create([
            'name' => 'Pastel de Carne',
            'price' => 5.50
        ]);
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $mailable = new PurchaseOrderCreated($order);
        $builtMailable = $mailable->build();

        $this->assertInstanceOf(PurchaseOrderCreated::class, $builtMailable);
        $this->assertEquals('Novo Pedido Criado - #' . $order->id, $builtMailable->subject);
        $this->assertEquals('mail.purchase-order-created', $builtMailable->view);
    }

    /**
     * Test email contains correct order details
     */
    public function test_email_contains_order_details(): void
    {
        $customer = Customer::factory()->create([
            'name' => 'João Silva',
            'email' => 'joao@example.com'
        ]);
        $product = Product::factory()->create([
            'name' => 'Pastel de Carne',
            'price' => 5.50
        ]);
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $mailable = new PurchaseOrderCreated($order);
        $mailable->build();

        // Check that the mailable has the correct data
        $this->assertEquals($order->id, $mailable->order->id);
        $this->assertEquals($customer->name, $mailable->order->customer->name);
        $this->assertEquals($product->name, $mailable->order->product->name);
    }

    /**
     * Test email job is dispatched when order is created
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
     * Test email job sends email to customer
     */
    public function test_email_job_sends_email_to_customer(): void
    {
        Mail::fake();

        $customer = Customer::factory()->create([
            'email' => 'joao@example.com'
        ]);
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $job = new SendPurchaseOrderEmail($order);
        $job->handle();

        Mail::assertSent(PurchaseOrderCreated::class, function ($mail) use ($customer, $order) {
            return $mail->hasTo($customer->email) && 
                   $mail->order->id === $order->id;
        });
    }

    /**
     * Test email job handles customer without email gracefully
     */
    public function test_email_job_handles_customer_without_email(): void
    {
        Mail::fake();

        $customer = Customer::factory()->create([
            'email' => null
        ]);
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $job = new SendPurchaseOrderEmail($order);
        $job->handle();

        // Email should not be sent when customer has no email
        Mail::assertNotSent(PurchaseOrderCreated::class);
    }

    /**
     * Test email job handles empty email gracefully
     */
    public function test_email_job_handles_empty_email(): void
    {
        Mail::fake();

        $customer = Customer::factory()->create([
            'email' => ''
        ]);
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $job = new SendPurchaseOrderEmail($order);
        $job->handle();

        // Email should not be sent when customer has empty email
        Mail::assertNotSent(PurchaseOrderCreated::class);
    }

    /**
     * Test email contains customer information
     */
    public function test_email_contains_customer_information(): void
    {
        $customer = Customer::factory()->create([
            'name' => 'João Silva',
            'email' => 'joao@example.com',
            'phone' => '11999999999'
        ]);
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $mailable = new PurchaseOrderCreated($order);
        $renderedMail = $mailable->render();

        $this->assertStringContainsString($customer->name, $renderedMail);
        $this->assertStringContainsString($customer->email, $renderedMail);
        $this->assertStringContainsString($customer->phone, $renderedMail);
    }

    /**
     * Test email contains product information
     */
    public function test_email_contains_product_information(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Pastel de Carne',
            'price' => 5.50
        ]);
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $mailable = new PurchaseOrderCreated($order);
        $renderedMail = $mailable->render();

        $this->assertStringContainsString($product->name, $renderedMail);
        $this->assertStringContainsString('R$ 5,50', $renderedMail);
    }

    /**
     * Test email contains order ID and date
     */
    public function test_email_contains_order_id_and_date(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $mailable = new PurchaseOrderCreated($order);
        $renderedMail = $mailable->render();

        $this->assertStringContainsString((string)$order->id, $renderedMail);
        $this->assertStringContainsString($order->created_at->format('d/m/Y'), $renderedMail);
    }

    /**
     * Test multiple emails can be sent for different orders
     */
    public function test_multiple_emails_can_be_sent(): void
    {
        Mail::fake();

        $customer1 = Customer::factory()->create(['email' => 'customer1@example.com']);
        $customer2 = Customer::factory()->create(['email' => 'customer2@example.com']);
        $product = Product::factory()->create();

        $order1 = PurchaseOrder::factory()->create([
            'customer_id' => $customer1->id,
            'product_id' => $product->id
        ]);
        $order2 = PurchaseOrder::factory()->create([
            'customer_id' => $customer2->id,
            'product_id' => $product->id
        ]);

        $job1 = new SendPurchaseOrderEmail($order1);
        $job1->handle();

        $job2 = new SendPurchaseOrderEmail($order2);
        $job2->handle();

        Mail::assertSent(PurchaseOrderCreated::class, 2);
        
        Mail::assertSent(PurchaseOrderCreated::class, function ($mail) use ($customer1) {
            return $mail->hasTo($customer1->email);
        });
        
        Mail::assertSent(PurchaseOrderCreated::class, function ($mail) use ($customer2) {
            return $mail->hasTo($customer2->email);
        });
    }

    /**
     * Test email job has correct retry configuration
     */
    public function test_email_job_has_correct_configuration(): void
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create();
        $order = PurchaseOrder::factory()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id
        ]);

        $job = new SendPurchaseOrderEmail($order);

        $this->assertEquals(3, $job->tries);
        $this->assertEquals(60, $job->timeout);
        $this->assertEquals($order->id, $job->order->id);
    }
}