<?php

namespace App\Http\Controllers;

use App\Http\Resources\SimplePaginateCollection;
use App\Models\PurchaseOrder;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class PurchaseOrderController extends Controller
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
     * Display a listing of the purchase orders.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $orders = PurchaseOrder::with(['customer', 'product'])
            ->when($request->get('customerId'), function ($query, $customerId) {
                return $query->where('customer_id', $customerId);
            })
            ->when($request->get('productId'), function ($query, $productId) {
                return $query->where('product_id', $productId);
            })
            ->filter($request->get('query', ''))
            ->simplePaginate($request->get('per_page', 15));

        $resource = new SimplePaginateCollection($orders);

        return $this->response(
            success: true,
            message: 'Purchase orders retrieved successfully',
            data: $resource->toArray($request)
        );
    }

    /**
     * Store a newly created purchase order.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $this->validate($request, [
                'customerId' => 'required|exists:customers,id',
                'productId' => 'required|exists:products,id',
            ]);

            // Verify customer and product exist
            $customer = Customer::find($request->customerId);
            $product = Product::find($request->productId);

            if (!$customer) {
                return $this->response(
                    success: false,
                    message: 'Customer not found',
                    code: Response::HTTP_NOT_FOUND
                );
            }

            if (!$product) {
                return $this->response(
                    success: false,
                    message: 'Product not found',
                    code: Response::HTTP_NOT_FOUND
                );
            }

            $order = PurchaseOrder::create([
                'customer_id' => $request->customerId,
                'product_id' => $request->productId,
            ]);

            return $this->response(
                success: true,
                message: 'Purchase order created successfully',
                data: $order,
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
     * Display the specified purchase order.
     */
    public function show(int $id): JsonResponse
    {
        $order = PurchaseOrder::with(['customer', 'product'])->find($id);

        if (!$order) {
            return $this->response(
                success: false,
                message: 'Purchase order not found',
                code: Response::HTTP_NOT_FOUND
            );
        }

        return $this->response(
            success: true,
            message: 'Purchase order retrieved successfully',
            data: $order
        );
    }

    /**
     * Update the specified purchase order.
     * 
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $order = PurchaseOrder::find($id);

        if (!$order) {
            return $this->response(
                success: false,
                message: 'Purchase order not found',
                code: Response::HTTP_NOT_FOUND
            );
        }

        try {
            $this->validate($request, [
                'customerId' => 'sometimes|required|exists:customers,id',
                'productId' => 'sometimes|required|exists:products,id',
            ]);

            $order->update([
                'customer_id' => $request->customerId,
                'product_id' => $request->productId,
            ]);

            return $this->response(
                success: true,
                message: 'Purchase order updated successfully',
                data: $order->load(['customer', 'product'])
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
     * Remove the specified purchase order.
     * 
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $order = PurchaseOrder::find($id);

        if (!$order) {
            return $this->response(
                success: false,
                message: 'Purchase order not found',
                code: Response::HTTP_NOT_FOUND
            );
        }

        $order->delete();

        return $this->response(
            success: true,
            message: 'Purchase order deleted successfully'
        );
    }
}
