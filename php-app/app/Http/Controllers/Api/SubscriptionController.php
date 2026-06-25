<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubscriptionRequest;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function __construct(private SubscriptionService $service)
    {
    }

    public function index(Request $request)
    {
        return response()->json(
            $this->service->paginate($request->only(['sort', 'direction', 'per_page']))
        );
    }

    public function store(SubscriptionRequest $request)
    {
        return response()->json(
            $this->service->create($request->validated()),
            201
        );
    }

    public function show(int $subscription)
    {
        return response()->json($this->service->find($subscription));
    }

    public function update(SubscriptionRequest $request, int $subscription)
    {
        return response()->json(
            $this->service->update($subscription, $request->validated())
        );
    }

    public function destroy(int $subscription)
    {
        $this->service->delete($subscription);

        return response()->json(null, 204);
    }
}