<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Parameter\ParameterFilterTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Parameter\StoreRequest;
use App\Http\Requests\Admin\Parameter\UpdateRequest;
use App\Http\Resources\Parameter\ParameterResource;
use App\Models\Parameter;
use App\Services\ParameterService;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Http\JsonResponse;
use Inertia\Response;
use Inertia\ResponseFactory;

class ParameterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response|ResponseFactory
    {
        $parameterCollection = Parameter::all();
        $parameters = ParameterResource::collection($parameterCollection)->resolve();
        return inertia('Admin/Parameter/Index', compact('parameters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response|ResponseFactory
    {
        $filterTypes = ParameterFilterTypeEnum::collection();
        return inertia('Admin/Parameter/Create', compact('filterTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        $parameter = ParameterService::store($data);
        return $parameter
            ? $this->sendSuccessResponse(data: ParameterResource::make($parameter)->resolve())
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }

    /**
     * Display the specified resource.
     */
    public function show(Parameter $parameter): Response|ResponseFactory
    {
        $parameter = ParameterResource::make($parameter)->resolve();
        return inertia('Admin/Parameter/Show', compact('parameter'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Parameter $parameter): Response|ResponseFactory
    {
        $filterTypes = ParameterFilterTypeEnum::collection();
        $parameter = ParameterResource::make($parameter)->resolve();
        return inertia('Admin/Parameter/Edit', compact('parameter', 'filterTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Parameter $parameter): JsonResponse
    {
        $data = $request->validated();
        $parameter = ParameterService::update($parameter, $data);
        return $parameter
            ? $this->sendSuccessResponse(data: ParameterResource::make($parameter)->resolve())
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Parameter $parameter): JsonResponse
    {
        $result = ParameterService::delete($parameter);
        return $result
            ? $this->sendSuccessResponse()
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }
}
