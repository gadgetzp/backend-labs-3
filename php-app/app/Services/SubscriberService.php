<?php

namespace App\Services;

use App\Models\Subscriber;

class SubscriberService
{
    public function paginate(array $params)
    {
        $query = Subscriber::with('subscriptions');

        if (!empty($params['sort'])) {
            $direction = $params['direction'] ?? 'asc';
            $query->orderBy($params['sort'], $direction);
        } else {
            $query->orderBy('id', 'asc');
        }

        return $query->paginate($params['per_page'] ?? 10);
    }

    public function find(int $id): Subscriber
    {
        return Subscriber::with('subscriptions')->findOrFail($id);
    }

    public function create(array $data): Subscriber
    {
        $subscriptions = $data['subscriptions'] ?? [];
        unset($data['subscriptions']);

        $subscriber = Subscriber::create($data);
        $subscriber->subscriptions()->sync($subscriptions);

        return $subscriber->load('subscriptions');
    }

    public function update(int $id, array $data): Subscriber
    {
        $subscriber = Subscriber::findOrFail($id);

        $subscriptions = $data['subscriptions'] ?? null;
        unset($data['subscriptions']);

        $subscriber->update($data);

        if ($subscriptions !== null) {
            $subscriber->subscriptions()->sync($subscriptions);
        }

        return $subscriber->load('subscriptions');
    }

    public function delete(int $id): void
    {
        $subscriber = Subscriber::findOrFail($id);
        $subscriber->delete();
    }
}
