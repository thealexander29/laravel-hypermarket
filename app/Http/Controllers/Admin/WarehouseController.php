<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Warehouse\StoreRequest;
use App\Http\Requests\Admin\Warehouse\UpdateRequest;
use App\Http\Resources\Warehouse\WarehouseResource;
use App\Mappers\Admin\WarehouseMapper;
use App\Models\Warehouse;
use App\Services\WarehouseService;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Http\JsonResponse;
use Inertia\Response;
use Inertia\ResponseFactory;

class WarehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response|ResponseFactory
    {
        return inertia('Admin/Warehouse/Index', WarehouseMapper::index());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response|ResponseFactory
    {
        return inertia('Admin/Warehouse/Create', WarehouseMapper::create());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        $warehouse = WarehouseService::store($data);
        return $warehouse
            ? $this->sendSuccessResponse(data: WarehouseResource::make($warehouse)->resolve())
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }

    /**
     * Display the specified resource.
     */
    public function show(Warehouse $warehouse): Response|ResponseFactory
    {
        return inertia('Admin/Warehouse/Show', WarehouseMapper::show($warehouse));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Warehouse $warehouse): Response|ResponseFactory
    {
        return inertia('Admin/Warehouse/Edit', WarehouseMapper::edit($warehouse));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Warehouse $warehouse): JsonResponse
    {
        $data = $request->validated();
        $warehouse = WarehouseService::update($warehouse, $data);
        return $warehouse
            ? $this->sendSuccessResponse(data: WarehouseResource::make($warehouse)->resolve())
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Warehouse $warehouse): JsonResponse
    {
        $result = WarehouseService::delete($warehouse);
        return $result
            ? $this->sendSuccessResponse()
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }
}
