<?php

namespace App\Http\Controllers;

use App\Http\Resources\SimplePaginateCollection;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class CustomerController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Display a listing of the customers.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $customers = Customer::filter($request->get('query', ''))
            ->simplePaginate($request->get('per_page', 15));

        $resource = new SimplePaginateCollection($customers);

        return $this->response(
            success: true,
            message: 'Customers retrieved successfully',
            data: $resource->toArray($request)
        );
    }

    /**
     * Store a newly created customer.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $this->validate($request, [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:customers,email|max:255',
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:500',
                'birthdate' => 'nullable|date',
                'neighborhood' => 'nullable|string|max:255',
                'zipcode' => 'nullable|string|max:10',
            ]);

            $customer = Customer::create($request->all());

            return $this->response(
                success: true,
                message: 'Customer created successfully',
                data: $customer,
                code: Response::HTTP_CREATED
            );
        } catch (ValidationException $e) {
            return $this->response(
                success: false,
                message: 'Validation failed',
                data: $e->errors(),
                code: Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }
    }

    /**
     * Display the specified customer.
     * 
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $customer): JsonResponse
    {
        $customer = Customer::find($customer);

        if (!$customer) {
            return $this->response(
                success: false,
                message: 'Customer not found',
                code: Response::HTTP_NOT_FOUND
            );
        }

        return $this->response(
            success: true,
            message: 'Customer retrieved successfully',
            data: $customer
        );
    }

    /**
     * Update the specified customer.
     * 
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $customer = Customer::find($id);

        if (!$customer) {
            return $this->response(
                success: false,
                message: 'Customer not found',
                code: Response::HTTP_NOT_FOUND
            );
        }

        try {
            $this->validate($request, [
                'name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|email|unique:customers,email,' . $id . '|max:255',
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:500',
                'birthdate' => 'nullable|date',
                'neighborhood' => 'nullable|string|max:255',
                'zipcode' => 'nullable|string|max:10',
            ]);

            $customer->update($request->all());

            return $this->response(
                success: true,
                message: 'Customer updated successfully',
                data: $customer->fresh()
            );
        } catch (ValidationException $e) {
            return $this->response(
                success: false,
                message: 'Validation failed',
                data: $e->errors(),
                code: Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }
    }

    /**
     * Remove the specified customer (soft delete).
     * 
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $customer): JsonResponse
    {
        $customer = Customer::find($customer);

        if (!$customer) {
            return $this->response(
                success: false,
                message: 'Customer not found',
                code: Response::HTTP_NOT_FOUND
            );
        }

        $customer->delete();

        return $this->response(
            success: true,
            message: 'Customer deleted successfully'
        );
    }
}
