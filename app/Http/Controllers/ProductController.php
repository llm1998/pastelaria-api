<?php

namespace App\Http\Controllers;

use App\Http\Resources\SimplePaginateCollection;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use App\Services\Base64\ImageService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    protected ImageService $imageService;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    /**
     * Display a listing of the customers.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $products = Product::filter($request->get('query', ''))
            ->simplePaginate($request->get('per_page', 15));

        $resource = new SimplePaginateCollection($products);

        return $this->response(
            success: true,
            message: 'Products retrieved successfully',
            data: $resource->toArray($request)
        );
    }

    /**
     * Store a newly created product in storage.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $this->validate($request, [
            'photo' => 'required|string',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0.01',
        ], [
            'photo.required' => 'The photo field is required.',
            'photo.string' => 'The photo must be a valid base64 string.',
            'name.required' => 'The name field is required.',
            'price.required' => 'The price field is required.',
            'price.min' => 'The price must be greater than 0.',
        ]);

        try {
            $decodedFile = $this->imageService->convertBase64ToFile($request->input('photo'));
            
            $uploadedFile = $this->imageService->convertToUploadedFile($decodedFile);
            
            $validator = app('validator')->make(
                ['file' => $uploadedFile],
                ['file' => 'required|file|image|mimes:jpeg,jpg,png|max:2048'],
                [
                    'file.image' => 'The file must be an image.',
                    'file.mimes' => 'The image must be a file of type: jpeg, jpg, png.',
                    'file.max' => 'The image may not be greater than 2MB.',
                ]
            );

            if ($validator->fails()) {
                return $this->response(
                    success: false,
                    message: $validator->errors()->first(),
                    code: Response::HTTP_UNPROCESSABLE_ENTITY
                );
            }

            $saveResult = $this->imageService->saveFileToStorage(
                $decodedFile->getData(), 
                $decodedFile->getExtension(), 
                'products'
            );

            $product = Product::create([
                'name' => $request->input('name'),
                'price' => $request->input('price'),
                'photo' => $saveResult['url'],
            ]);

            return $this->response(
                success: true,
                message: 'Product created successfully',
                data: $product,
                code: Response::HTTP_CREATED
            );

        } catch (\Exception $e) {
            return $this->response(
                success: false,
                message: 'Error processing image: ' . $e->getMessage(),
                code: Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }
    }

    /**
     * Display the specified product.
     *
     * @param int $product
     * @return JsonResponse
     */
    public function show($product): JsonResponse
    {
        $product = Product::findOrFail($product);

        return $this->response(
            success: true,
            message: 'Product retrieved successfully',
            data: $product
        );
    }

    /**
     * Update the specified product in storage.
     *
     * @param Request $request
     * @param int $product
     * @return JsonResponse
     */
    public function update(Request $request, $product): JsonResponse
    {   
        $product = Product::findOrFail($product);
        
        $this->validate($request, [
            'photo' => 'nullable|string',
            'name' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0.01',
        ], [
            'photo.string' => 'The photo must be a valid base64 string.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'price.numeric' => 'The price must be a number.',
            'price.min' => 'The price must be greater than 0.',
        ]);

        $updateData = [];

        if ($request->filled('name')) {
            $updateData['name'] = $request->input('name');
        }

        if ($request->filled('price')) {
            $updateData['price'] = $request->input('price');
        }

        if ($request->filled('photo')) {
            $base64Image = $request->input('photo');
            if (!preg_match('/^data:image\/(jpeg|jpg|png);base64,/', $base64Image)) {
                return $this->response(
                    success: false,
                    message: 'Image must be jpeg, jpg, or png format',
                    code: Response::HTTP_UNPROCESSABLE_ENTITY
                );
            }

            $imageResult = $this->imageService->saveBase64Image($base64Image);
            
            if (!$imageResult['success']) {
                return $this->response(
                    success: false,
                    message: $imageResult['message'],
                    code: Response::HTTP_UNPROCESSABLE_ENTITY
                );
            }

            if ($product->photo) {
                $this->imageService->deleteImage($product->photo);
            }
            
            $updateData['photo'] = $imageResult['url'];
        }

        if (!empty($updateData)) {
            $product->update($updateData);
        }

        return $this->response(
            success: true,
            message: 'Product updated successfully',
            data: $product->fresh()
        );
    }

    /**
     * Remove the specified product from storage.
     *
     * @param int $product
     * @return JsonResponse
     */
    public function destroy(int $product): JsonResponse
    {
        try {
            $product = Product::findOrFail($product);
            
            // Delete associated image if exists
            if ($product->photo) {
                $this->imageService->deleteImage($product->photo);
            }
            
            // Delete the product
            $product->delete();
            
            return $this->response(
                success: true,
                message: 'Product deleted successfully',
                code: Response::HTTP_OK
            );
            
        } catch (\Exception $e) {
            return $this->response(
                success: false,
                message: 'Error deleting product: ' . $e->getMessage(),
                code: Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }
    }
}
