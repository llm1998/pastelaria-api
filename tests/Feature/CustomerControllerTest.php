<?php

namespace Tests\Feature;

use App\Models\Customer;
use Tests\TestCase;

class CustomerControllerTest extends TestCase
{
    /**
     * Test that customers list can be retrieved
     */
    public function test_index_returns_customers_list(): void
    {
        // Create test customers
        Customer::factory()->count(3)->create();

        $response = $this->get('/customers');

        $response->assertResponseStatus(200);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'email',
                        'phone',
                        'address',
                        'birthdate',
                        'neighborhood',
                        'zipcode',
                        'created_at',
                        'updated_at'
                    ]
                ]
            ]
        ]);
    }

    /**
     * Test customer creation with valid data
     */
    public function test_store_creates_customer_with_valid_data(): void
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

        $response = $this->post('/customers', $customerData);

        $response->assertResponseStatus(201);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'id',
                'name',
                'email',
                'phone',
                'address',
                'birthdate',
                'neighborhood',
                'zipcode',
                'created_at',
                'updated_at'
            ]
        ]);

        $this->seeInDatabase('customers', [
            'email' => 'joao@example.com',
            'name' => 'João Silva'
        ]);
    }

    /**
     * Test customer creation fails without required fields
     */
    public function test_store_fails_with_missing_required_fields(): void
    {
        $customerData = [
            'phone' => '11999999999'
            // Missing name and email
        ];

        $response = $this->post('/customers', $customerData);

        $response->assertResponseStatus(422);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'name',
                'email'
            ]
        ]);
    }

    /**
     * Test customer creation fails with duplicate email
     */
    public function test_store_fails_with_duplicate_email(): void
    {
        // Create existing customer
        Customer::factory()->create(['email' => 'test@example.com']);

        $customerData = [
            'name' => 'Novo Cliente',
            'email' => 'test@example.com'
        ];

        $response = $this->post('/customers', $customerData);

        $response->assertResponseStatus(422);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'email'
            ]
        ]);
    }

    /**
     * Test customer creation fails with invalid email format
     */
    public function test_store_fails_with_invalid_email_format(): void
    {
        $customerData = [
            'name' => 'João Silva',
            'email' => 'invalid-email'
        ];

        $response = $this->post('/customers', $customerData);

        $response->assertResponseStatus(422);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'email'
            ]
        ]);
    }

    /**
     * Test customer can be retrieved by ID
     */
    public function test_show_returns_specific_customer(): void
    {
        $customer = Customer::factory()->create();

        $response = $this->get("/customers/{$customer->id}");

        $response->assertResponseStatus(200);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'id',
                'name',
                'email',
                'phone',
                'address',
                'birthdate',
                'neighborhood',
                'zipcode',
                'created_at',
                'updated_at'
            ]
        ]);

        $this->seeJson([
            'id' => $customer->id,
            'email' => $customer->email
        ]);
    }

    /**
     * Test show returns 404 for non-existent customer
     */
    public function test_show_returns_404_for_non_existent_customer(): void
    {
        $response = $this->get('/customers/999999');

        $response->assertResponseStatus(404);
        $this->seeJson([
            'success' => false,
            'message' => 'Customer not found'
        ]);
    }

    /**
     * Test customer can be updated with valid data
     */
    public function test_update_modifies_customer_with_valid_data(): void
    {
        $customer = Customer::factory()->create();
        
        $updateData = [
            'name' => 'Nome Atualizado',
            'phone' => '11888888888'
        ];

        $response = $this->put("/customers/{$customer->id}", $updateData);

        $response->assertResponseStatus(200);
        $this->seeInDatabase('customers', [
            'id' => $customer->id,
            'name' => 'Nome Atualizado',
            'phone' => '11888888888'
        ]);
    }

    /**
     * Test update fails with duplicate email
     */
    public function test_update_fails_with_duplicate_email(): void
    {
        $customer1 = Customer::factory()->create(['email' => 'customer1@example.com']);
        $customer2 = Customer::factory()->create(['email' => 'customer2@example.com']);

        $updateData = [
            'email' => 'customer1@example.com'
        ];

        $response = $this->put("/customers/{$customer2->id}", $updateData);

        $response->assertResponseStatus(422);
        $this->seeJsonStructure([
            'success',
            'message',
            'data' => [
                'email'
            ]
        ]);
    }

    /**
     * Test customer can update their own email
     */
    public function test_update_allows_same_customer_email(): void
    {
        $customer = Customer::factory()->create(['email' => 'same@example.com']);

        $updateData = [
            'name' => 'Nome Atualizado',
            'email' => 'same@example.com'
        ];

        $response = $this->put("/customers/{$customer->id}", $updateData);

        $response->assertResponseStatus(200);
        $this->seeInDatabase('customers', [
            'id' => $customer->id,
            'name' => 'Nome Atualizado',
            'email' => 'same@example.com'
        ]);
    }

    /**
     * Test customer can be soft deleted
     */
    public function test_destroy_soft_deletes_customer(): void
    {
        $customer = Customer::factory()->create();

        $response = $this->delete("/customers/{$customer->id}");

        $response->assertResponseStatus(200);
        $this->seeJson([
            'success' => true,
            'message' => 'Customer deleted successfully'
        ]);

        // Verify soft delete
        $this->notSeeInDatabase('customers', [
            'id' => $customer->id,
            'deleted_at' => null
        ]);

        $this->seeInDatabase('customers', [
            'id' => $customer->id
        ]);
    }

    /**
     * Test destroy returns 404 for non-existent customer
     */
    public function test_destroy_returns_404_for_non_existent_customer(): void
    {
        $response = $this->delete('/customers/999999');

        $response->assertResponseStatus(404);
        $this->seeJson([
            'success' => false,
            'message' => 'Customer not found'
        ]);
    }

    /**
     * Test customers can be filtered by query
     */
    public function test_index_with_query_filter_works(): void
    {
        Customer::factory()->create(['name' => 'João Silva']);
        Customer::factory()->create(['name' => 'Maria Santos']);
        Customer::factory()->create(['name' => 'Pedro Oliveira']);

        $response = $this->get('/customers?query=João');

        $response->assertResponseStatus(200);
        $this->seeJson(['name' => 'João Silva']);
        $this->dontSeeJson(['name' => 'Maria Santos']);
    }

    /**
     * Test pagination works correctly
     */
    public function test_index_pagination_works(): void
    {
        Customer::factory()->count(20)->create();

        $response = $this->get('/customers?per_page=5');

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
}