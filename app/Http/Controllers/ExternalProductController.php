<?php

namespace App\Http\Controllers;

use App\Services\DummyJsonService;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class ExternalProductController extends Controller
{
    public function index(DummyJsonService $dummyJsonService): JsonResponse
    {
        try {
            $products = $dummyJsonService->getProducts(10);

            return response()->json([
                'count' => count($products),
                'products' => $products,
            ], 200);
        } catch (RuntimeException $e) {
            $status = $e->getCode();

            if ($status === 503) {
                return response()->json([
                    'message' => 'External product service is temporarily unavailable. Please try again later.',
                ], 503);
            }

            return response()->json([
                'message' => 'Failed to retrieve products from the external product API.',
            ], 502);
        }
    }
}