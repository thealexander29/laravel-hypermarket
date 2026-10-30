<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Region\SearchRequest;
use App\Mappers\Client\RegionMapper;
use App\Models\Region;
use App\Services\RegionService;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;

class RegionController extends Controller
{
    public function search(SearchRequest $request): JsonResponse
    {
        $data = $request->validated();
        $regions = RegionService::search($data);
        return $this->sendSuccessResponse(data: RegionMapper::search($regions));
    }

    public function save(Region $region): JsonResponse
    {
        UserService::setRegion($region);
        return $this->sendSuccessResponse(data: RegionMapper::save());
    }
}
