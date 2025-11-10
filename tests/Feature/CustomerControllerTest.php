<?php

namespace Tests\Feature;

use App\Models\Customer;
use Tests\TestCase;

class CustomerControllerTest extends TestCase
{
    /**
     * Test customer creation with valid data
     */
    public function test_store_creates_customer_with_valid_data(): void
    {
        $customerData = [
            'name' => 'João Silva',
            'email' => 'joao.silva@example.com',
            'phone' => '(11) 99999-9999',
            'address' => 'Rua das Flores, 123',
            'birthdate' => '1990-05-15',
            'neighborhood' => 'Centro',
            'zipcode' => '01234-567'
        ];

        $response = $this->post('/customers', $customerData);

        $response->assertResponseStatus(201);
        $this->seeInDatabase('customers', [
            'name' => 'João Silva',
            'email' => 'joao.silva@example.com'
        ]);
    }

    /**
     * Test customer creation fails with duplicate email
     */
    public function test_store_fails_with_duplicate_email(): void
    {
        Customer::factory()->create(['email' => 'duplicate@example.com']);

        $customerData = [
            'name' => 'Maria Silva',
            'email' => 'duplicate@example.com',
            'phone' => '(11) 88888-8888',
        ];

        $response = $this->post('/customers', $customerData);

        $response->assertResponseStatus(422);
    }

    /**
     * Test customer listing with pagination
     */
    public function test_index_pagination_works(): void
    {
        // Create customers with unique emails to avoid duplicates
        for ($i = 0; $i < 20; $i++) {
            Customer::factory()->create([
                'email' => 'test' . $i . '_' . time() . '@example.com'
            ]);
        }

        $response = $this->get('/customers?per_page=5');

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
     * Test customer can be soft deleted
     */
    public function test_destroy_soft_deletes_customer(): void
    {
        $customer = Customer::factory()->create(['email' => 'delete_test_' . time() . '@example.com']);

        $response = $this->delete("/customers/{$customer->id}");

        $response->assertResponseStatus(200);
        
        // Check that customer is soft deleted
        $this->assertNull(Customer::find($customer->id));
        $this->assertNotNull(Customer::withTrashed()->find($customer->id));
    }

    /**
     * Test customer filtering works
     */
    public function test_index_with_query_filter_works(): void
    {
        $uniqueName = 'TestCustomer_' . time();
        Customer::factory()->create([
            'name' => $uniqueName,
            'email' => 'filter_test_' . time() . '@example.com'
        ]);
        Customer::factory()->count(3)->create();

        $response = $this->get('/customers?query=' . urlencode("name={$uniqueName}"));

        $response->assertResponseStatus(200);
        $this->seeJsonContains(['name' => $uniqueName]);
    }
}
