<?php

namespace App\Http\Controllers;

use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    protected $whatsapp;

    public function __construct(WhatsAppService $whatsapp)
    {
        $this->whatsapp = $whatsapp;
    }

    /**
     * Muestra el dashboard de WhatsApp
     */
public function index()
{
    // Obtenemos solo el estado, NO los chats aquí
    $status = $this->whatsapp->getStatus();

    return view('whatsapp.index', [
        'status' => $status
    ]);
}

    /**
     * Muestra un chat específico con sus mensajes
     */
    public function showChat($chatId)
    {
        $chatInfo = $this->whatsapp->getChatInfo($chatId);
        $messages = $this->whatsapp->getChatMessages($chatId, 100);

        return view('whatsapp.chat', compact('chatInfo', 'messages', 'chatId'));
    }

    /**
     * Envía un mensaje de texto
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'to' => 'required|string',
            'message' => 'required|string'
        ]);

        $result = $this->whatsapp->sendMessage(
            $request->input('to'),
            $request->input('message')
        );

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => 'Mensaje enviado correctamente',
                'data' => $result
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Error al enviar el mensaje'
        ], 500);
    }

    /**
     * Envía una imagen
     */
    public function sendImage(Request $request)
    {
        $request->validate([
            'to' => 'required|string',
            'image' => 'required|file|mimes:jpeg,jpg,png,gif|max:16384',
            'caption' => 'nullable|string'
        ]);

        $result = $this->whatsapp->sendImage(
            $request->input('to'),
            $request->file('image'),
            $request->input('caption', '')
        );

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => 'Imagen enviada correctamente',
                'data' => $result
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Error al enviar la imagen'
        ], 500);
    }

    /**
     * Envía un video
     */
    public function sendVideo(Request $request)
    {
        $request->validate([
            'to' => 'required|string',
            'video' => 'required|file|mimes:mp4,avi,mov|max:16384',
            'caption' => 'nullable|string'
        ]);

        $result = $this->whatsapp->sendVideo(
            $request->input('to'),
            $request->file('video'),
            $request->input('caption', '')
        );

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => 'Video enviado correctamente',
                'data' => $result
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Error al enviar el video'
        ], 500);
    }

    /**
     * Envía un documento
     */
    public function sendDocument(Request $request)
    {
        $request->validate([
            'to' => 'required|string',
            'document' => 'required|file|max:16384'
        ]);

        $result = $this->whatsapp->sendDocument(
            $request->input('to'),
            $request->file('document')
        );

        if ($result) {
            return response()->json([
                'success' => true,
                'message' => 'Documento enviado correctamente',
                'data' => $result
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Error al enviar el documento'
        ], 500);
    }

    /**
     * Obtiene los chats (API)
     */
    public function getChats()
    {
        $chats = $this->whatsapp->getChats();

        return response()->json([
            'success' => true,
            'data' => $chats
        ]);
    }

    /**
     * Obtiene los mensajes de un chat (API)
     */
    public function getChatMessages($chatId, Request $request)
    {
        $limit = $request->input('limit', 50);
        $messages = $this->whatsapp->getChatMessages($chatId, $limit);

        return response()->json([
            'success' => true,
            'data' => $messages
        ]);
    }

    /**
     * Obtiene el estado de WhatsApp (API)
     */
    public function getStatus()
    {
        $status = $this->whatsapp->getStatus();

        return response()->json($status ?? [
            'success' => false,
            'message' => 'No se pudo obtener el estado'
        ]);
    }
}