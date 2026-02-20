<?php

namespace App\Http\Controllers;

use App\Models\Payments;
use App\Models\Tikets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use \Stripe\Checkout\Session;
use \Stripe\Checkout\Session  as StripeSession;
use Stripe\Stripe;

class StripeController extends Controller
{
    public function check(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));
        $matchId = $request['id'];
        $response = Http::get('http://127.0.0.1:8001/api/teamall');
        $matches = $response->successful() ? $response->json('data') : [];

        if (empty($matches)) {
            return redirect('/')->with('error', 'لا توجد مباريات متاحة الآن.');
        }

        $match = collect($matches)->firstWhere('id', $matchId);

        if (!$match) {
            return redirect('/')->with('error', 'المباراة غير موجودة.');
        }


        // $price = $matches->ticket_price * 100;

        $session = Session::create([

            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' =>
                             $match['team-home'] . 'VS' . $match['team-away']


                    ],
                    'unit_amount' => $match['ticket price'] * 100
                ],
                'quantity' => 1,
            ]],

             'metadata'  => [
        'location' => $match['location'],
        'date_time' => $match['date and time'],
    ],
            'mode' => 'payment',
            'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel'),
        ]);
         $paymentReference = $session->id;

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));
        $session_id = $request->get('session_id');
          if (!$session_id) {
        return redirect('/')->with('error', 'المعالجة غير صالحة، لا يوجد session_id.');
    }
    $session = StripeSession::retrieve($session_id);
    $lineItems =Session::allLineItems($session_id, []);

    $description = $lineItems->data[0]->description ?? 'مباراة غير معروفة';
     $location = $session->metadata->location ?? null;
    $matchDate = $session->metadata->date_time ?? null;
    $amount = $session->amount_total ?? 0;
    $userId = auth()->check() ? auth()->id() : null;
    $paymentReference = $session->id;

    Tikets::create([
    'user_id' => $userId,
    'location' => $location,
    'date' => $matchDate,
    'match_id' => $description,
    'price' => $amount / 100,
    'payment_status' => 'paid',
    'session_id' => $session_id,
]);

Payments::create([
    'payment_gateway' => 'Stripe',
    'payment_reference' => $paymentReference,
    'amount' => $amount /100,
    'status' => 'success',
    'paid_at' => now()

]);

        return redirect('/')->with('success', 'Payment Successfuly');
    }

    public function cancel()
    {
        return redirect('/')->with('error', 'تم إلغاء الدفع ❌');
    }
}
