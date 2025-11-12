<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\UploadedFile;

class WhatsAppService
{
    private $baseUrl;
    private $token;

    public function __construct()
    {
        $this->baseUrl = config('services.whatsapp.url');
        $this->token = config('services.whatsapp.token');
    }

    /**
     * Obtiene el estado de la conexión de WhatsApp
     */
public function getStatus()
{
    try {
        $response = Http::withHeaders([
                "Authorization" => "Bearer {$this->token}"
            ])
            ->connectTimeout(2)  // Tiempo máximo para conectar
            ->timeout(5)         // Tiempo total de espera
            ->get("{$this->baseUrl}/api/whatsapp/status");

        if ($response->successful()) {
            return $response->json();
        }

        Log::warning('Status request failed', [
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        return null;

    } catch (\Exception $e) {
        Log::error('Error getting WhatsApp status: ' . $e->getMessage());
        return null;
    }
}



    /**
     * Verifica si WhatsApp está conectado
     */
    public function isConnected(): bool
    {
        $status = $this->getStatus();
        return $status && isset($status['data']['state']) && $status['data']['state'] === 'connected';
    }

    /**
     * Obtiene todos los chats
     */
    public function getChats()
    {
        try {
            $response = Http::withToken($this->token)
                ->timeout(30)
                ->get("{$this->baseUrl}/api/whatsapp/chats");

            if ($response->successful()) {
                return $response->json('data', []);
            }

            return [];
        } catch (\Exception $e) {
            Log::error('Error getting WhatsApp chats: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene información de un chat específico
     */
    public function getChatInfo(string $chatId)
    {
        try {
            $response = Http::withToken($this->token)
                ->timeout(10)
                ->get("{$this->baseUrl}/api/whatsapp/chats/{$chatId}/info");

            return $response->successful() ? $response->json('data') : null;
        } catch (\Exception $e) {
            Log::error("Error getting chat info for {$chatId}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtiene los mensajes de un chat específico
     */
    public function getChatMessages(string $chatId, int $limit = 50)
    {
        try {
            $response = Http::withToken($this->token)
                ->timeout(30)
                ->get("{$this->baseUrl}/api/whatsapp/chats/{$chatId}/messages", [
                    'limit' => $limit
                ]);

            if ($response->successful()) {
                return $response->json('data', []);
            }

            return [];
        } catch (\Exception $e) {
            Log::error("Error getting messages for chat {$chatId}: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Envía un mensaje de texto
     */
    public function sendMessage(string $to, string $message)
    {
        try {
            $response = Http::withToken($this->token)
                ->timeout(30)
                ->post("{$this->baseUrl}/api/whatsapp/send/message", [
                    'to' => $to,
                    'message' => $message
                ]);

            if ($response->successful()) {
                Log::info("Message sent to {$to}");
                return $response->json('data');
            }

            Log::error("Failed to send message to {$to}: " . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error("Error sending message to {$to}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Envía una imagen
     */
    public function sendImage(string $to, $image, string $caption = '')
    {
        try {
            $request = Http::withToken($this->token)
                ->timeout(60);

            // Si es un path, leer el archivo
            if (is_string($image)) {
                $request->attach('file', file_get_contents($image), basename($image));
            } 
            // Si es un UploadedFile
            elseif ($image instanceof UploadedFile) {
                $request->attach('file', $image->get(), $image->getClientOriginalName());
            }

            $response = $request->post("{$this->baseUrl}/api/whatsapp/send/image", [
                'to' => $to,
                'caption' => $caption
            ]);

            if ($response->successful()) {
                Log::info("Image sent to {$to}");
                return $response->json('data');
            }

            Log::error("Failed to send image to {$to}: " . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error("Error sending image to {$to}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Envía un video
     */
    public function sendVideo(string $to, $video, string $caption = '')
    {
        try {
            $request = Http::withToken($this->token)
                ->timeout(120);

            if (is_string($video)) {
                $request->attach('file', file_get_contents($video), basename($video));
            } elseif ($video instanceof UploadedFile) {
                $request->attach('file', $video->get(), $video->getClientOriginalName());
            }

            $response = $request->post("{$this->baseUrl}/api/whatsapp/send/video", [
                'to' => $to,
                'caption' => $caption
            ]);

            if ($response->successful()) {
                Log::info("Video sent to {$to}");
                return $response->json('data');
            }

            Log::error("Failed to send video to {$to}: " . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error("Error sending video to {$to}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Envía un documento
     */
    public function sendDocument(string $to, $document)
    {
        try {
            $request = Http::withToken($this->token)
                ->timeout(60);

            if (is_string($document)) {
                $request->attach('file', file_get_contents($document), basename($document));
            } elseif ($document instanceof UploadedFile) {
                $request->attach('file', $document->get(), $document->getClientOriginalName());
            }

            $response = $request->post("{$this->baseUrl}/api/whatsapp/send/document", [
                'to' => $to
            ]);

            if ($response->successful()) {
                Log::info("Document sent to {$to}");
                return $response->json('data');
            }

            Log::error("Failed to send document to {$to}: " . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error("Error sending document to {$to}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Cierra la sesión de WhatsApp
     */
    public function logout()
    {
        try {
            $response = Http::withToken($this->token)
                ->timeout(10)
                ->post("{$this->baseUrl}/api/whatsapp/logout");

            if ($response->successful()) {
                Log::info("WhatsApp session logged out");
                return true;
            }

            return false;
        } catch (\Exception $e) {
            Log::error("Error logging out WhatsApp: " . $e->getMessage());
            return false;
        }
    }
}