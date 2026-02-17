<?php

namespace App\Http\Controllers\Api;

use App\Actions\{GetProductListAction, UploadProductStatusAction};
use App\Http\Controllers\Controller;
use App\Http\Requests\{ProductListRequest, ProductUploadRequest};
use App\Http\Resources\ProductResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    use ApiResponse;

    public function index(ProductListRequest $request): JsonResponse
    {
        $products = GetProductListAction::run(
            $request->validated(),
            $request->input('limit', 15)
        );

        return $this->paginatedSuccess($products, ProductResource::class, 'Products retrieved successfully');
    }

    public function store(ProductUploadRequest $request): JsonResponse
    {
        $file = $request->file('file');
        // Ensure the file has an extension so Excel reader can detect the type
        $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('imports', $filename);

        UploadProductStatusAction::run($path);

        return $this->success(null, 'File uploaded successfully. Processing in background.', 202);
    }
}
