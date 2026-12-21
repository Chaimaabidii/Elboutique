<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Notifications\LoyaltyReward;

class CheckLoyaltyPoints extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loyalty:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check users loyalty points and send rewards if they have 500 or more points';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        $thresholdTime = now()->subHour(); // Empêche les envois multiples dans l'heure
        
        User::where('points', '>=', 500)
            ->where(function($query) use ($thresholdTime) {
                $query->whereNull('last_loyalty_notified_at')  
                      ->orWhere('last_loyalty_notified_at', '<', $thresholdTime);
            })
            ->each(function ($user) {
                // Envoi de la notification
                $user->notify(new LoyaltyReward($user));
                
                // Mise à jour du timestamp
                $user->last_loyalty_notified_at = now(); // Remplacer la colonne ici
                $user->save();
                
                $this->info("Notification envoyée à {$user->email} (ID: {$user->id})");
            });
    }
    
}
