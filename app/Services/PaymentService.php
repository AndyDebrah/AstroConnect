<?php

namespace App\Services;

use App\Models\Purchase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    private string $secretKey;
    private string $baseUrl = 'https://api.paystack.co';

    // Paystack provider codes for Ghana Mobile Money
    private array $providerMap = [
        '024' => 'mtn',  '054' => 'mtn',  '055' => 'mtn',  '059' => 'mtn',
        '020' => 'vod',  '050' => 'vod',
        '027' => 'atl',  '057' => 'atl',  '026' => 'atl',
    ];

    public function __construct()
    {
        $this->secretKey = config('services.paystack.secret_key', '');
    }

    /**
     * Initiate a Mobile Money charge via Paystack.
     * Returns ['success' => bool, 'authorization_url' => string] or ['success' => false, 'message' => string]
     */
    public function initializePayment(Purchase $purchase, string $momoPhone): array
    {
        $reference = 'WP-' . $purchase->id . '-' . time();
        $provider  = $this->resolveProvider($momoPhone);

        $payload = [
            'email'        => $this->emailFromPhone($purchase->user->phone),
            'amount'       => (int) round($purchase->amount * 100), // pesewas
            'currency'     => 'GHS',
            'reference'    => $reference,
            'callback_url' => route('payment.callback'),
            'mobile_money' => [
                'phone'    => $this->normalizePhone($momoPhone),
                'provider' => $provider,
            ],
            'metadata' => [
                'purchase_id' => $purchase->id,
                'user_id'     => $purchase->user_id,
                'momo_phone'  => $momoPhone,
                'package'     => $purchase->package->name,
            ],
        ];

        try {
            $response = Http::withToken($this->secretKey)
                ->timeout(30)
                ->post("{$this->baseUrl}/charge", $payload);

            $body   = $response->json();
            $status = $body['data']['status'] ?? null;

            if ($response->successful() && in_array($status, ['send_otp', 'pending', 'pay_offline', 'success'])) {
                // Store reference on the purchase so callback can find it
                $purchase->update(['transaction_id' => $reference]);

                return [
                    'success'           => true,
                    'authorization_url' => route('purchase.confirm', $purchase),
                    'reference'         => $reference,
                    'status'            => $status,
                    'display_text'      => $body['data']['display_text'] ?? 'Check your phone for a payment prompt.',
                ];
            }

            $message = $body['message'] ?? 'Payment initialization failed.';
            Log::warning('Paystack charge failed', ['purchase_id' => $purchase->id, 'response' => $body]);

            return ['success' => false, 'message' => $message];

        } catch (\Exception $e) {
            Log::error('Paystack charge exception', ['purchase_id' => $purchase->id, 'error' => $e->getMessage()]);
            return ['success' => false, 'message' => 'Could not connect to payment gateway. Please try again.'];
        }
    }

    /**
     * Verify a completed payment by reference.
     * Returns ['success' => bool, 'purchase_id' => int, 'transaction_id' => string]
     */
    public function verifyPayment(string $reference): array
    {
        try {
            $response = Http::withToken($this->secretKey)
                ->timeout(30)
                ->get("{$this->baseUrl}/transaction/verify/{$reference}");

            $body = $response->json();

            if (!$response->successful() || !($body['status'] ?? false)) {
                return [
                    'success'    => false,
                    'message'    => $body['message'] ?? 'Verification failed.',
                    'purchase_id' => $this->purchaseIdFromReference($reference),
                ];
            }

            $data       = $body['data'];
            $purchaseId = $data['metadata']['purchase_id']
                        ?? $this->purchaseIdFromReference($reference);

            if ($data['status'] !== 'success') {
                Log::info('Paystack payment not successful', ['reference' => $reference, 'status' => $data['status']]);
                return ['success' => false, 'purchase_id' => $purchaseId];
            }

            return [
                'success'        => true,
                'purchase_id'    => $purchaseId,
                'transaction_id' => (string) $data['id'],
                'amount'         => $data['amount'] / 100,
                'channel'        => $data['channel'] ?? 'mobile_money',
            ];

        } catch (\Exception $e) {
            Log::error('Paystack verify exception', ['reference' => $reference, 'error' => $e->getMessage()]);
            return ['success' => false, 'message' => 'Verification error. Please contact support.'];
        }
    }

    /**
     * Determine Paystack provider code from Ghana phone prefix.
     */
    private function resolveProvider(string $phone): string
    {
        $normalized = $this->normalizePhone($phone);
        $prefix     = substr(ltrim($normalized, '+233'), 0, 3);

        return $this->providerMap[$prefix] ?? 'mtn';
    }

    /**
     * Normalize phone to international format (+233XXXXXXXXX).
     */
    private function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/\s+/', '', $phone);

        if (str_starts_with($phone, '0')) {
            return '+233' . substr($phone, 1);
        }

        if (str_starts_with($phone, '233')) {
            return '+' . $phone;
        }

        return $phone;
    }

    /**
     * Generate a pseudo-email from phone for Paystack (which requires an email field).
     */
    private function emailFromPhone(string $phone): string
    {
        $clean = preg_replace('/\D/', '', $phone);
        return "user{$clean}@astroconnect.local";
    }

    /**
     * Extract purchase ID from reference string (format: WP-{id}-{timestamp}).
     */
    private function purchaseIdFromReference(string $reference): ?int
    {
        if (preg_match('/^WP-(\d+)-/', $reference, $m)) {
            return (int) $m[1];
        }
        return null;
    }
}
