<?php

namespace App\Observers;

use App\Models\User;
use App\Notifications\LoyaltyReward;
use Illuminate\Support\Facades\Mail;

class UserObserver
{
    public function updated(User $user)
    {
        // Vérifie si les points ont changé et atteignent 500
        if ($user->isDirty('points') && $user->points >= 500) {
            $this->sendLoyaltyReward($user);
        }
    }
    
    protected function sendLoyaltyReward(User $user)
    {
        // Envoi de la notification
        $user->notify(new LoyaltyReward($user));
    
        // Envoi de l'email
        Mail::raw('Congratulations! You have reached 500 loyalty points and are eligible for a reward.', function ($message) use ($user) {
            $message->to($user->email)
                   ->subject('Loyalty Reward');
        });
    
        // Met à jour le champ last_loyalty_notified_at
        $user->last_loyalty_notified_at = now(); // Remplacer la colonne ici
        $user->save();
    }
    
}