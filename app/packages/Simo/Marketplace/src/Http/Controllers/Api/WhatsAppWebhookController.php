<?php

namespace Simo\Marketplace\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Simo\Marketplace\Repositories\CodCaseRepository;
use Simo\Marketplace\Repositories\ConversationMessageRepository;
use Simo\Marketplace\Repositories\ConversationRepository;
use Simo\Marketplace\Support\WhatsApp\IntentClassifier;
use Simo\Marketplace\Support\WhatsApp\ProductMatcher;
use Simo\Marketplace\Support\WhatsApp\WhatsAppProviderFactory;

/**
 * WhatsApp webhook receiver (Meta Cloud API).
 *
 * GET verifies the webhook with the verify token from settings.
 * POST accepts only signed webhooks: the X-Hub-Signature-256 header
 * must match HMAC-SHA256 of the raw body with the Meta app secret.
 * Unsigned or wrongly signed requests are rejected with 403 and
 * never reach the inbox. No secret is ever logged.
 */
class WhatsAppWebhookController extends Controller
{
    /**
     * Meta webhook verification handshake.
     */
    public function verify(Request $request)
    {
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        $expected = (string) (core()->getConfigData('sales.marketplace.whatsapp.meta_verify_token') ?? '');

        if ($mode === 'subscribe' && $expected !== '' && hash_equals($expected, (string) $token)) {
            return response($challenge, 200);
        }

        return response('Forbidden.', 403);
    }

    /**
     * Receive an inbound WhatsApp message.
     */
    public function handle(Request $request)
    {
        if (! $this->signatureValid($request)) {
            return response()->json(['error' => 'Invalid signature.'], 403);
        }

        $entries = $request->input('entry', []);

        if (! is_array($entries)) {
            return response()->json(['ok' => true]);
        }

        foreach ($entries as $entry) {
            foreach ($entry['changes'] ?? [] as $change) {
                foreach ($change['value']['messages'] ?? [] as $message) {
                    $this->handleMessage($message);
                }
            }
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Verify the Meta X-Hub-Signature-256 header against the app secret.
     */
    public function signatureValid(Request $request): bool
    {
        $secret = (string) (core()->getConfigData('sales.marketplace.whatsapp.meta_app_secret') ?? '');

        if ($secret === '') {
            return false;
        }

        $signature = (string) $request->header('X-Hub-Signature-256', '');

        if ($signature === '') {
            return false;
        }

        $expected = 'sha256='.hash_hmac('sha256', $request->getContent(), $secret);

        return hash_equals($expected, $signature);
    }

    /**
     * Store one inbound message, classify it and match products.
     */
    protected function handleMessage(array $message): void
    {
        $from = (string) ($message['from'] ?? '');
        $body = (string) ($message['text']['body'] ?? '');

        if ($from === '' || $body === '') {
            return;
        }

        $conversation = $this->findOrCreateConversation($from);

        $classification = ['intent' => 'unknown', 'method' => 'disabled', 'ai_enabled' => false];

        if (! $conversation->ai_paused && IntentClassifier::enabled()) {
            $classification = IntentClassifier::classify($body);
        }

        $matches = ProductMatcher::match($body, 'en');

        app(ConversationMessageRepository::class)->create([
            'conversation_id' => $conversation->id,
            'direction' => 'in',
            'body' => $body,
            'intent' => $classification['intent'],
            'product_id' => $matches[0]['product_id'] ?? null,
        ]);

        app(ConversationRepository::class)->update(['last_message_at' => now()], $conversation->id);

        $this->autoReply($conversation, $from, $classification['intent']);
    }

    /**
     * Find the open conversation for a phone, or create one linked to
     * the latest COD case for that phone.
     */
    protected function findOrCreateConversation(string $phone)
    {
        $repository = app(ConversationRepository::class);

        $conversation = $repository->findOneWhere(['customer_phone' => $phone, 'status' => 'open']);

        if ($conversation) {
            return $conversation;
        }

        $case = app(CodCaseRepository::class)->findOneWhere(['customer_phone' => $phone]);

        return $repository->create([
            'customer_phone' => $phone,
            'cod_case_id' => $case?->id,
            'order_id' => $case?->order_id,
            'channel' => 'whatsapp',
        ]);
    }

    /**
     * Short acknowledgement for a clear confirm/cancel reply. Anything
     * else waits for a human in the inbox.
     */
    protected function autoReply($conversation, string $phone, string $intent): void
    {
        if ($conversation->ai_paused || ! in_array($intent, ['confirm', 'cancel'], true)) {
            return;
        }

        $message = $intent === 'confirm'
            ? trans('marketplace::whatsapp.auto_reply_confirm')
            : trans('marketplace::whatsapp.auto_reply_cancel');

        $result = WhatsAppProviderFactory::make()->sendText($phone, $message);

        if ($result['ok'] ?? false) {
            app(ConversationMessageRepository::class)->create([
                'conversation_id' => $conversation->id,
                'direction' => 'out',
                'body' => $message,
                'intent' => $intent,
            ]);
        } else {
            Log::warning('Marketplace: WhatsApp auto-reply failed.', ['error' => $result['error'] ?? 'unknown']);
        }
    }
}
