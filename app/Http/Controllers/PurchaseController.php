<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Purchase;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function initiate(Request $request, Package $package)
    {
        if (!$package->is_active) {
            return back()->withErrors(['error' => 'This package is no longer available.']);
        }

        $purchase = Purchase::create([
            'user_id'    => auth()->id(),
            'package_id' => $package->id,
            'amount'     => $package->price,
            'status'     => 'pending',
        ]);

        return redirect()->route('purchase.confirm', $purchase);
    }

    public function confirm(Purchase $purchase)
    {
        if ((int) $purchase->user_id !== (int) auth()->id()) {
            abort(403);
        }

        $purchase->load('package');

        return view('user.purchase', compact('purchase'));
    }

    public function pay(Request $request, Purchase $purchase)
    {
        if ((int) $purchase->user_id !== (int) auth()->id()) {
            abort(403);
        }

        $request->validate([
            'phone' => ['required', 'string', 'regex:/^(0|\+233)[0-9]{9}$/'],
        ]);

        $purchase->update(['payment_method' => 'mobile_money']);

        $paymentService = new PaymentService();
        $result = $paymentService->initializePayment($purchase, $request->phone);

        if ($result['success']) {
            return redirect($result['authorization_url']);
        }

        return back()->withErrors(['error' => 'Payment initialization failed. Please try again.']);
    }

    public function callback(Request $request)
    {
        $reference = $request->get('reference') ?? $request->get('trxref');

        if (!$reference) {
            return redirect()->route('user.dashboard')->withErrors(['error' => 'Invalid payment callback.']);
        }

        $paymentService = new PaymentService();
        $result = $paymentService->verifyPayment($reference);

        if ($result['success']) {
            $purchase = Purchase::find($result['purchase_id']);

            if ($purchase) {
                $purchase->update([
                    'status'         => 'completed',
                    'transaction_id' => $result['transaction_id'],
                    'expires_at'     => now()->addMinutes($purchase->package->getDurationInMinutes()),
                ]);
            }

            return redirect()->route('user.dashboard')
                ->with('success', 'Payment successful! Your package is now active.');
        }

        if (!empty($result['purchase_id'])) {
            Purchase::where('id', $result['purchase_id'])->update(['status' => 'failed']);
        }

        return redirect()->route('user.dashboard')
            ->withErrors(['error' => 'Payment failed. Please try again.']);
    }

    public function cancel(Purchase $purchase)
    {
        if ((int) $purchase->user_id !== (int) auth()->id()) {
            abort(403);
        }

        $purchase->update(['status' => 'failed']);

        return redirect()->route('user.dashboard')->with('info', 'Purchase cancelled.');
    }
}
