<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

use App\Models\User;
use App\Notifications\LoyaltyReward;

class CheckLoyaltyPointsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
   // app/Jobs/CheckLoyaltyPointsJob.php
   public function handle()
{
    User::where('points', '>=', 500)
        ->where(function($query) {
            $query->whereNull('last_loyalty_notified_at') // Remplacer la colonne ici
                  ->orWhere('last_loyalty_notified_at', '<', now()->subHour()); // Si nécessaire, ajuster selon le délai
        })
        ->each(function ($user) {
            $user->notify(new LoyaltyReward($user));
        });
}

}
