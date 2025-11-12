@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header del Chat -->
    <div class="bg-white rounded-t-lg shadow p-4 flex items-center border-b">
        <a href="{{ route('whatsapp.index') }}" class="mr-4 text-gray-600 hover:text-gray-800">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>

        @if($chatInfo['profilePicture'])
            <img src="{{ $chatInfo['profilePicture'] }}" 
                 alt="{{ $chatInfo['name'] }}"
                 class="h-10 w-10 rounded-full mr-3">
        @else
            <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center mr-3">
                <span class="text-gray-600 font-semibold">{{ substr($chatInfo['name'], 0, 1) }}</span>
            </div>
        @endif

        <div>
            <h2 class="text-lg font-semibold text-gray-800">{{ $chatInfo['name'] }}</h2>
            @if($chatInfo['isGroup'])
                <p class="text-xs text-gray-500">{{ $chatInfo['participantCount'] }} participantes</p>
            @endif
        </div>
    </div>

    <!-- Área de Mensajes -->
    <div class="bg-gray-50 rounded-b-lg shadow" style="height: 500px; overflow-y: auto;" id="messages-container">
        <div class="p-4 space-y-3">
            @forelse($messages as $message)
                <div class="flex {{ $message['fromMe'] ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-xs lg:max-w-md px-4 py-2 rounded-lg {{ $message['fromMe'] ? 'bg-green-500 text-white' : 'bg-white text-gray-800' }}">
                        
                        @if($message['type'] === 'text')
                            <p class="text-sm break-words">{{ $message['body'] }}</p>
                        
                        @elseif($message['type'] === 'image' && $message['media'])
                            <img src="data:{{ $message['media']['mimetype'] }};base64,{{ $message['media']['buffer'] }}" 
                                 alt="Imagen" 
                                 class="max-w-full rounded mb-2">
                            @if($message['body'])
                                <p class="text-sm mt-2">{{ $message['body'] }}</p>
                            @endif
                        
                        @elseif($message['type'] === 'video')
                            <div class="bg-gray-200 p-4 rounded">
                                <p class="text-sm">🎥 Video</p>
                            </div>
                        
                        @elseif($message['type'] === 'audio')
                            <div class="bg-gray-200 p-4 rounded">
                                <p class="text-sm">🎵 Audio</p>
                            </div>
                        
                        @elseif($message['type'] === 'document' && $message['media'])
                            <div class="bg-gray-200 p-4 rounded">
                                <p class="text-sm">📄 {{ $message['media']['filename'] }}</p>
                            </div>
                        @endif

                        <p class="text-xs mt-1 {{ $message['fromMe'] ? 'text-green-100' : 'text-gray-500' }}">
                            {{ date('H:i', $message['timestamp']) }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="text-center text-gray-500 py-8">
                    <p>No hay mensajes en este chat</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Formulario de Envío -->
    <div class="bg-white rounded-b-lg shadow-lg p-4 mt-2">
        <form id="send-message-form" class="flex items-center space-x-2">
            @csrf
            <input type="hidden" name="to" value="{{ $chatId }}">
            
            <!-- Botón de Adjuntar -->
            <label for="file-upload" class="cursor-pointer text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                </svg>
            </label>
            <input type="file" id="file-upload" class="hidden" accept="image/*,video/*,.pdf,.doc,.docx">
            
            <!-- Campo de Texto -->
            <input type="text" 
                   name="message" 
                   id="message-input"
                   placeholder="Escribe un mensaje..." 
                   class="flex-1 px-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:border-green-500">
            
            <!-- Botón de Enviar -->
            <button type="submit" 
                    class="bg-green-500 text-white px-6 py-2 rounded-full hover:bg-green-600 focus:outline-none">
                Enviar
            </button>
        </form>

        <div id="file-preview" class="mt-2 hidden">
            <div class="flex items-center space-x-2 bg-gray-100 p-2 rounded">
                <span id="file-name" class="text-sm text-gray-700"></span>
                <button type="button" onclick="clearFile()" class="text-red-500 text-sm">Eliminar</button>
            </div>
        </div>
    </div>
</div>

<script>
let selectedFile = null;

// Auto-scroll al final
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('messages-container');
    container.scrollTop = container.scrollHeight;
});

// Manejo de archivo
document.getElementById('file-upload').addEventListener('change', function(e) {
    selectedFile = e.target.files[0];
    if (selectedFile) {
        document.getElementById('file-name').textContent = selectedFile.name;
        document.getElementById('file-preview').classList.remove('hidden');
    }
});

function clearFile() {
    selectedFile = null;
    document.getElementById('file-upload').value = '';
    document.getElementById('file-preview').classList.add('hidden');
}

// Enviar mensaje
document.getElementById('send-message-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const messageInput = document.getElementById('message-input');
    const message = messageInput.value.trim();
    const to = '{{ $chatId }}';
    
    if (!message && !selectedFile) return;
    
    try {
        let endpoint, formData;
        
        if (selectedFile) {
            // Determinar el tipo de archivo
            const fileType = selectedFile.type;
            if (fileType.startsWith('image/')) {
                endpoint = '/api/whatsapp/send/image';
            } else if (fileType.startsWith('video/')) {
                endpoint = '/api/whatsapp/send/video';
            } else {
                endpoint = '/api/whatsapp/send/document';
            }
            
            formData = new FormData();
            formData.append('to', to);
            formData.append('file', selectedFile);
            if (message) formData.append('caption', message);
            
        } else {
            endpoint = '/api/whatsapp/send/message';
            formData = new FormData();
            formData.append('to', to);
            formData.append('message', message);
        }
        
        const response = await fetch(endpoint, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            messageInput.value = '';
            clearFile();
            // Recargar mensajes después de 1 segundo
            setTimeout(() => location.reload(), 1000);
        } else {
            alert('Error al enviar el mensaje');
        }
        
    } catch (error) {
        console.error('Error:', error);
        alert('Error al enviar el mensaje');
    }
});

// Actualizar mensajes cada 5 segundos
setInterval(function() {
    fetch('/api/whatsapp/chats/{{ $chatId }}/messages?limit=50')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.length !== {{ count($messages) }}) {
                location.reload();
            }
        });
}, 5000);
</script>
@endsection