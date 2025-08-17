<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends Controller
{

    public function indexForCampaign(Campaign $campaign)
    {
        // For mock project, allow viewing all donations without authorization
        return $campaign->donations()->with('user:id,name')->latest()->paginate(20);
    }

    public function store(Request $request, Campaign $campaign)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'currency' => 'sometimes|string|size:3',
            'method' => 'sometimes|in:card,bank_account,payroll',
            'recurring' => 'sometimes|boolean',
            'anonymous' => 'sometimes|boolean',
            'message' => 'sometimes|string|max:1000',
            'nickname' => 'sometimes|string|max:100',
        ]);

        $amountMinor = (int) round(($data['amount']) * 100);
        $currency = strtoupper($data['currency'] ?? 'EUR');

        // Prepare meta data
        $meta = ['mock_payment' => true];
        if (!empty($data['nickname'])) {
            $meta['nickname'] = $data['nickname'];
        }

        $donation = Donation::create([
            'user_id' => $request->user()->id,
            'campaign_id' => $campaign->id,
            'amount' => $data['amount'],
            'currency' => $currency,
            'status' => 'succeeded', // Auto-approve all donations
            'method' => $data['method'] ?? 'card',
            'is_recurring' => (bool) ($data['recurring'] ?? false),
            'is_anonymous' => (bool) ($data['anonymous'] ?? false),
            'note' => $data['message'] ?? null,
            'payment_gateway' => 'mock',
            'payment_reference' => 'MOCK_' . time(),
            'meta' => $meta,
        ]);

        return response()->json([
            'id' => $donation->id,
            'status' => 'succeeded',
            'reference' => $donation->payment_reference,
            'createdAt' => optional($donation->created_at)->toDateTimeString(),
        ], 201);
    }

    public function myDonations(Request $request)
    {
        return Donation::where('user_id',$request->user()->id)->with('campaign:id,title')->latest()->paginate(20);
    }


}
