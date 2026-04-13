<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ExampleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExampleController extends Controller
{
    public function __construct(
        protected ExampleService $exampleService
    ) {}

    public function index(Request $request): JsonResponse
    {
        if ($request->filled('name')) {
            $items = $this->exampleService->searchByName($request->query('name'));
        } else {
            $items = $this->exampleService->list();
        }

        return response()->json(['data' => $items]);
    }
}