<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminFinanceController extends Controller
{
    public function summary(Request $request)
    {
        $days = max(1, (int) $request->query('days', 30));
        $from = now()->subDays($days);
        $total = (float) Donation::where('status','succeeded')->where('created_at','>=',$from)->sum('amount');
        $refunds = 0.0; $chargebacks = 0.0; // not implemented for mock gateway
        return ['totalDonations'=>$total, 'refunds'=>$refunds, 'chargebacks'=>$chargebacks, 'days'=>$days];
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $days = max(1, (int) $request->query('days', 30));
        $from = now()->subDays($days);
        $rows = Donation::with(['user:id,name,email','campaign:id,title'])
            ->where('status','succeeded')->where('created_at','>=',$from)
            ->orderBy('created_at','desc')->get();

        $response = new StreamedResponse(function() use ($rows){
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date','User','Email','Campaign','Amount','Currency','Method','Reference']);
            foreach ($rows as $d) {
                fputcsv($out, [
                    optional($d->created_at)->toDateTimeString(),
                    $d->user?->name,
                    $d->user?->email,
                    $d->campaign?->title,
                    $d->amount,
                    $d->currency,
                    $d->method,
                    $d->payment_reference,
                ]);
            }
            fclose($out);
        });
        $response->headers->set('Content-Type','text/csv');
        $response->headers->set('Content-Disposition','attachment; filename="donations.csv"');
        return $response;
    }
}
