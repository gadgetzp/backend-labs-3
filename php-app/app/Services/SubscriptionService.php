<?php

namespace App\Services;

use App\Models\Subscription;

class SubscriptionService
{
    public function paginate(array $params)
    {
        $query = Subscription::query();

        if (!empty($params['sort'])) {
            $direction = $params['direction'] ?? 'asc';
            $query->orderBy($params['sort'], $direction);
        } else {
            $query->orderBy('id', 'asc');
        }

        return $query->paginate($params['per_page'] ?? 10);
    }

    public function find(int $id): Subscription
    {
        return Subscription::findOrFail($id);
    }

    public function create(array $data): Subscription
    {
        return Subscription::create($data);
    }

    public function update(int $id, array $data): Subscription
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->update($data);

        return $subscription;
    }

    public function delete(int $id): void
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->delete();
    }
}
