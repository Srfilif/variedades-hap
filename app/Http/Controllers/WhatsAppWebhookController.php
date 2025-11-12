<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WhatsAppWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $event = $request->input('event');
        $data = $request->input('data');

        switch ($event) {
            case 'message.received':
                // Procesar mensaje recibido
                $this->handleMessageReceived($data);
                break;
            
            case 'whatsapp.connected':
                // WhatsApp conectado
                break;
            
            case 'whatsapp.disconnected':
                // WhatsApp desconectado
                break;
        }

        return response()->json(['success' => true]);
    }

    private function handleMessageReceived($message)
    {
        // Guardar en base de datos, procesar, etc.
        \Log::info('Mensaje recibido de WhatsApp:', $message);
    }
}