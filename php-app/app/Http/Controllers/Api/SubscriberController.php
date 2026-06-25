<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubscriberRequest;
use App\Services\SubscriberService;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function __construct(private SubscriberService $service)
    {
    }

    public function index(Request $request)
    {
        return response()->json(
            $this->service->paginate($request->only(['sort', 'direction', 'per_page']))
        );
    }

    public function store(SubscriberRequest $request)
    {
        return response()->json(
            $this->service->create($request->validated()),
            201
        );
    }

    public function show(int $subscriber)
    {
        return response()->json($this->service->find($subscriber));
    }

    public function update(SubscriberRequest $request, int $subscriber)
    {
        return response()->json(
            $this->service->update($subscriber, $request->validated())
        );
    }

    public function destroy(int $subscriber)
    {
        $this->service->delete($subscriber);

        return response()->json(null, 204);
    }
}