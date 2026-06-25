<?php

namespace Database\Seeders;

use App\Models\Subscriber;
use App\Models\Subscription;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $news = Subscription::create([
            'service' => 'Email',
            'topic' => 'News',
            'payload' => ['type' => 'daily'],
            'expired_at' => now()->addMonth(),
        ]);

        $sales = Subscription::create([
            'service' => 'SMS',
            'topic' => 'Sales',
            'payload' => ['type' => 'promo'],
            'expired_at' => now()->addWeeks(2),
        ]);

        $andrii = Subscriber::create([
            'email' => 'andrii@example.com',
            'name' => 'Andrii Tokariev',
        ]);

        $ivan = Subscriber::create([
            'email' => 'ivan@example.com',
            'name' => 'Ivan Petrenko',
        ]);

        $andrii->subscriptions()->sync([$news->id, $sales->id]);
        $ivan->subscriptions()->sync([$news->id]);
    }
}