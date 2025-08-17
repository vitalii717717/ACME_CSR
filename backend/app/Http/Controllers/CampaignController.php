<?php

namespace App\Http\Controllers;

use App\Http\Resources\CampaignResource;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CampaignController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        $q = Campaign::query()
            ->with('owner')
            ->withCount(['donations as raised_amount' => function($q){
                $q->where('status','succeeded')->select(DB::raw('COALESCE(SUM(amount),0)'));
            }]);

        // Filter by owner unless user is SuperManager (admin)
        if ($user->role !== 'SuperManager') {
            $q->where('owner_id', $user->id);
        }

        // Include deleted campaigns if specifically requested
        // Users can see their own deleted campaigns, SuperManagers can see all deleted campaigns
        if ($request->boolean('include_deleted')) {
            $q->withTrashed();
        }

        if ($s = $request->string('search')->toString()) {
            $q->where(function($qq) use ($s){
                $qq->where('title','like',"%$s%")
                   ->orWhere('summary','like',"%$s%")
                   ->orWhere('description','like',"%$s%");
            });
        }
        if ($c = $request->string('category')->toString()) $q->where('category',$c);
        if ($d = $request->string('department')->toString()) $q->where('department',$d);

        $sort = $request->string('sort')->toString();
        $q->when($sort === 'ending_soon', fn($qq) => $qq->orderByRaw('CASE WHEN ends_at IS NULL THEN 1 ELSE 0 END ASC')->orderBy('ends_at'))
          ->when($sort === 'goal_progress', fn($qq) => $qq->orderByDesc(DB::raw('CASE WHEN goal_amount>0 THEN (SELECT COALESCE(SUM(amount),0) FROM donations WHERE donations.campaign_id=campaigns.id AND status=\"succeeded\")/goal_amount ELSE 0 END')))
          ->when(!in_array($sort, ['ending_soon','goal_progress']), fn($qq) => $qq->latest());

        return CampaignResource::collection($q->paginate($request->integer('per_page', 12)));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
            'image' => 'nullable|url|max:2048',
            'media' => 'array',
            'media.*' => 'url|max:2048',
            'goal' => 'nullable|numeric|min:0',
            'match' => 'nullable|integer|min:0|max:100',
            'starts_at' => 'nullable|date',
            'deadline' => 'nullable|date|after_or_equal:starts_at',
        ]);
        $data['owner_id'] = $request->user()->id;

        $campaign = Campaign::create([
            'owner_id' => $data['owner_id'],
            'title' => $data['title'],
            'summary' => $data['summary'] ?? null,
            'description' => $data['description'] ?? null,
            'category' => $data['category'] ?? null,
            'department' => $data['department'] ?? null,
            'image_url' => $data['image'] ?? null,
            'media' => $data['media'] ?? [],
            'goal_amount' => $data['goal'] ?? null,
            'match_percentage' => $data['match'] ?? 0,
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['deadline'] ?? null,
        ]);
        return new CampaignResource($campaign->refresh());
    }

    public function show(Campaign $campaign)
    {
        $campaign->load('owner');
        return new CampaignResource($campaign);
    }

    public function update(Request $request, Campaign $campaign)
    {
        $this->authorize('update', $campaign);
        $data = $request->validate([
            'title' => 'sometimes|string|max:255',
            'summary' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
            'image' => 'nullable|url|max:2048',
            'media' => 'array',
            'media.*' => 'url|max:2048',
            'goal' => 'nullable|numeric|min:0',
            'match' => 'nullable|integer|min:0|max:100',
            'starts_at' => 'nullable|date',
            'deadline' => 'nullable|date|after_or_equal:starts_at',
            'status' => 'nullable|in:active,paused',
        ]);

        $campaign->update([
            'title' => $data['title'] ?? $campaign->title,
            'summary' => $data['summary'] ?? $campaign->summary,
            'description' => $data['description'] ?? $campaign->description,
            'category' => $data['category'] ?? $campaign->category,
            'department' => $data['department'] ?? $campaign->department,
            'image_url' => $data['image'] ?? $campaign->image_url,
            'media' => $data['media'] ?? $campaign->media,
            'goal_amount' => $data['goal'] ?? $campaign->goal_amount,
            'match_percentage' => $data['match'] ?? $campaign->match_percentage,
            'starts_at' => $data['starts_at'] ?? $campaign->starts_at,
            'ends_at' => $data['deadline'] ?? $campaign->ends_at,
            'status' => $data['status'] ?? $campaign->status,
        ]);

        return new CampaignResource($campaign->refresh());
    }

    public function destroy(Campaign $campaign)
    {
        $this->authorize('delete', $campaign);
        $campaign->delete();
        return response()->noContent();
    }

    public function toggle(Campaign $campaign)
    {
        $campaign->update(['status' => $campaign->status === 'paused' ? 'active' : 'paused']);
        return new CampaignResource($campaign->refresh());
    }

    public function summary(Campaign $campaign)
    {
        $raised = (float) $campaign->donations()->where('status','succeeded')->sum('amount');
        return [
            'goalAmount' => (float) ($campaign->goal_amount ?? 0),
            'currentAmount' => $raised,
            'matchPercentage' => (int) ($campaign->match_percentage ?? 0),
        ];
    }

    public function discover(Request $request)
    {
        // Public endpoint for campaign discovery - shows ALL active campaigns (never deleted)
        $q = Campaign::query()
            ->with('owner')
            ->where('status', 'active') // Only show active campaigns
            ->withCount(['donations as raised_amount' => function($q){
                $q->where('status','succeeded')->select(DB::raw('COALESCE(SUM(amount),0)'));
            }]);

        if ($s = $request->string('search')->toString()) {
            $q->where(function($qq) use ($s){
                $qq->where('title','like',"%$s%")
                   ->orWhere('summary','like',"%$s%")
                   ->orWhere('description','like',"%$s%");
            });
        }
        if ($c = $request->string('category')->toString()) $q->where('category',$c);
        if ($d = $request->string('department')->toString()) $q->where('department',$d);

        $sort = $request->string('sort')->toString();
        $q->when($sort === 'ending_soon', fn($qq) => $qq->orderByRaw('CASE WHEN ends_at IS NULL THEN 1 ELSE 0 END ASC')->orderBy('ends_at'))
          ->when($sort === 'goal_progress', fn($qq) => $qq->orderByDesc(DB::raw('CASE WHEN goal_amount>0 THEN (SELECT COALESCE(SUM(amount),0) FROM donations WHERE donations.campaign_id=campaigns.id AND status=\"succeeded\")/goal_amount ELSE 0 END')))
          ->when(!in_array($sort, ['ending_soon','goal_progress']), fn($qq) => $qq->latest());

        return CampaignResource::collection($q->paginate($request->integer('per_page', 12)));
    }
}
