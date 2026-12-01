<?php

namespace Simo\Marketplace\Http\Controllers\Admin\Operations;

use Illuminate\Http\Request;
use Simo\Marketplace\Repositories\ConversationMessageRepository;
use Simo\Marketplace\Repositories\ConversationRepository;
use Simo\Marketplace\Support\WhatsApp\IntentClassifier;
use Simo\Marketplace\Support\WhatsApp\WhatsAppProviderFactory;
use Simo\Marketplace\Support\WhatsApp\WhatsAppService;
use Webkul\Admin\Http\Controllers\Controller;

class ConversationController extends Controller
{
    /**
     * Create the controller.
     */
    public function __construct(
        protected ConversationRepository $conversationRepository,
        protected ConversationMessageRepository $messageRepository
    ) {}

    /**
     * List WhatsApp conversations, newest message first.
     */
    public function index()
    {
        $conversations = $this->conversationRepository->all()->sortByDesc('last_message_at');

        return view('marketplace::admin.operations.whatsapp.index', [
            'conversations' => $conversations,
            'aiEnabled' => IntentClassifier::enabled(),
            'provider' => WhatsAppService::providerCode(),
        ]);
    }

    /**
     * Show one conversation with its messages.
     */
    public function show(int $id)
    {
        $conversation = $this->conversationRepository->findOrFail($id);

        return view('marketplace::admin.operations.whatsapp.show', [
            'conversation' => $conversation,
            'messages' => $conversation->messages,
            'aiEnabled' => IntentClassifier::enabled(),
        ]);
    }

    /**
     * Send a human reply in a conversation.
     */
    public function reply(Request $request, int $id)
    {
        $conversation = $this->conversationRepository->findOrFail($id);

        $data = $request->validate([
            'body' => 'required|string|max:4000',
        ]);

        $result = WhatsAppProviderFactory::make()->sendText($conversation->customer_phone, $data['body']);

        if (! ($result['ok'] ?? false)) {
            return redirect()->back()->with('error', $result['error'] ?? 'Message could not be sent.');
        }

        $this->messageRepository->create([
            'conversation_id' => $conversation->id,
            'direction' => 'out',
            'body' => $data['body'],
            'sent_by' => auth()->guard('admin')->id(),
        ]);

        $this->conversationRepository->update(['last_message_at' => now()], $conversation->id);

        return redirect()->back()->with('success', trans('marketplace::whatsapp.reply_sent'));
    }

    /**
     * Pause the AI classifier for a conversation (human handoff).
     */
    public function pauseAi(int $id)
    {
        $conversation = $this->conversationRepository->findOrFail($id);

        $this->conversationRepository->update(['ai_paused' => true], $conversation->id);

        return redirect()->back()->with('success', trans('marketplace::whatsapp.ai_paused'));
    }

    /**
     * Resume the AI classifier for a conversation.
     */
    public function resumeAi(int $id)
    {
        $conversation = $this->conversationRepository->findOrFail($id);

        $this->conversationRepository->update(['ai_paused' => false], $conversation->id);

        return redirect()->back()->with('success', trans('marketplace::whatsapp.ai_resumed'));
    }

    /**
     * Resend the order-confirmation WhatsApp message for the linked case.
     */
    public function resendConfirmation(int $id)
    {
        $conversation = $this->conversationRepository->findOrFail($id);

        if (! $conversation->codCase) {
            return redirect()->back()->with('error', trans('marketplace::whatsapp.no_case'));
        }

        $result = WhatsAppService::sendOrderConfirmation($conversation->codCase);

        if (! ($result['ok'] ?? false)) {
            return redirect()->back()->with('error', $result['error'] ?? 'Confirmation could not be sent.');
        }

        return redirect()->back()->with('success', trans('marketplace::whatsapp.confirmation_resent'));
    }
}
