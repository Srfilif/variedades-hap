<?php

namespace App\Http\Controllers;

use App\Events\ConversationUpdated;
use App\Events\MessageSent as MessageSentEvent;
use App\Http\Requests\SendReplyRequest;
use App\Models\Agent;
use App\Models\Conversation;
use App\Models\ConversationAssignment;
use App\Models\Message;
use App\Services\WhatsAppMicroserviceClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index(Request $request)
    {
        $conversations = Conversation::with(['customer', 'messages' => function($q){ $q->latest()->limit(1); }])
            ->latest()
            ->paginate(15);
        return view('conversations.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        $conversation->load(['customer', 'messages' => function($q){ $q->orderBy('sent_at'); }]);
        return view('conversations.show', compact('conversation'));
    }

    public function reply(SendReplyRequest $request, Conversation $conversation, WhatsAppMicroserviceClient $client)
    {
        $this->authorize('reply', $conversation);
        $data = $request->validated();

        $sent = $client->sendMessage($conversation->customer->number, $data['message']);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender' => 'agent',
            'body' => $data['message'],
            'sent_at' => now(),
        ]);

        ConversationUpdated::dispatch($conversation->fresh('messages'));
        MessageSentEvent::dispatch($message);

        if ($request->wantsJson()) {
            return new JsonResponse(['success' => $sent, 'message' => $message]);
        }
        return new RedirectResponse(route('conversations.show', $conversation));
    }

    public function assign(Request $request, Conversation $conversation)
    {
        $this->authorize('assign', $conversation);

        $agent = Agent::firstOrCreate(['user_id' => $request->user()->id]);
        ConversationAssignment::create([
            'conversation_id' => $conversation->id,
            'agent_id' => $agent->id,
            'assigned_at' => now(),
        ]);

        ConversationUpdated::dispatch($conversation->fresh());

        return back();
    }

    public function panel(Request $request)
    {
        return view('panel', [
            'socketUrl' => config('services.whatsapp_microservice.url'),
        ]);
    }
}
