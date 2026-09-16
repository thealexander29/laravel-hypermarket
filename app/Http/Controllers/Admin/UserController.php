<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\User\StoreRequest;
use App\Http\Requests\Admin\User\UpdateRequest;
use App\Http\Resources\User\UserFormResource;
use App\Mappers\Admin\UserMapper;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Http\JsonResponse;
use Inertia\Response;
use Inertia\ResponseFactory;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response|ResponseFactory
    {
        return inertia('Admin/User/Index', UserMapper::index());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response|ResponseFactory
    {
        return inertia('Admin/User/Create', UserMapper::create());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request): JsonResponse
    {
        $data = $request->validationData();
        $user = UserService::store($data);
        return $user
            ? $this->sendSuccessResponse(data: UserFormResource::make($user)->resolve())
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user): Response|ResponseFactory
    {
        return inertia('Admin/User/Show', UserMapper::show($user));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user): Response|ResponseFactory
    {
        return inertia('Admin/User/Edit', UserMapper::edit($user));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, User $user): JsonResponse
    {
        $data = $request->validationData();
        $user = UserService::update($user, $data);
        return $user
            ? $this->sendSuccessResponse(data: UserFormResource::make($user)->resolve())
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): JsonResponse
    {
        $result = UserService::delete($user);
        return $result
            ? $this->sendSuccessResponse()
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }
}
