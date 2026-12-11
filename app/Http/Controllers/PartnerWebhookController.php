<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PartnerWebhookController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $secret = (string) config('services.partner.webhook_secret');

        if ($secret === '') {
            Log::error('PARTNER_WEBHOOK_SECRET is not configured.');

            return response()->json([
                'message' => 'Webhook secret is not configured.',
            ], 401);
        }

        $signatureHeader = $request->header('X-Webhook-Signature')
            ?? $request->header('X-Signature');

        if (! is_string($signatureHeader) || trim($signatureHeader) === '') {
            return response()->json([
                'message' => 'Missing webhook signature.',
            ], 401);
        }

        $providedSignature = trim($signatureHeader);
        if (str_starts_with($providedSignature, 'sha256=')) {
            $providedSignature = substr($providedSignature, 7);
        }

        $rawPayload = $request->getContent();
        $expectedSignature = hash_hmac('sha256', $rawPayload, $secret);

        if (! hash_equals($expectedSignature, $providedSignature)) {
            return response()->json([
                'message' => 'Invalid webhook signature.',
            ], 401);
        }

        Log::info('Verified partner webhook received.', [
            'event' => $request->input('event'),
            'payload' => $request->all(),
        ]);

        return response()->json([
            'message' => 'Webhook accepted.',
            'event' => $request->input('event'),
        ], 202);
    }
}