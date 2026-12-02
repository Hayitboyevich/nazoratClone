<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\SphereResource;
use App\Models\Sphere;
use Illuminate\Http\JsonResponse;

class SphereController extends BaseController
{
    public function spheres(): JsonResponse
    {
        try {
            $spheres = Sphere::query()
                ->when(\request('name'), function ($query) {
                    $query->searchByName(request('name'));
                })
                ->when(\request('object_id'), function ($query) {

                })
                ->paginate(request('per_page', 10));
            return $this->sendSuccess(SphereResource::collection($spheres), 'All Spheres', pagination($spheres));
        }catch (\Exception $exception){
            return $this->sendError($exception->getMessage());
        }
    }
}
