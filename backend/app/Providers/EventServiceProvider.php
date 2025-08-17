<?php

namespace App\Providers;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Audit;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Auth;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [];

    public function boot(): void
    {
        Campaign::created(function(Campaign $c){
            Audit::create([
                'action' => 'campaign.created',
                'user_id' => Auth::id(),
                'entity' => 'campaign',
                'entity_id' => $c->id,
                'meta' => ['title'=>$c->title]
            ]);
        });
        Campaign::updated(function(Campaign $c){
            Audit::create([
                'action' => 'campaign.updated',
                'user_id' => Auth::id(),
                'entity' => 'campaign',
                'entity_id' => $c->id,
                'meta' => ['changes'=>$c->getChanges()]
            ]);
        });
        Donation::created(function(Donation $d){
            Audit::create([
                'action' => 'donation.created',
                'user_id' => $d->user_id,
                'entity' => 'donation',
                'entity_id' => $d->id,
                'meta' => ['campaign_id'=>$d->campaign_id,'amount'=>$d->amount]
            ]);
        });
        Donation::updated(function(Donation $d){
            if ($d->wasChanged('status')) {
                Audit::create([
                    'action' => 'donation.status_changed',
                    'user_id' => $d->user_id,
                    'entity' => 'donation',
                    'entity_id' => $d->id,
                    'meta' => ['status'=>$d->status]
                ]);
            }
        });
    }
}
