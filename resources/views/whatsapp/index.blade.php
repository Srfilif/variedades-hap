@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">WhatsApp Dashboard</h1>
    </div>

    <!-- Estado de conexión -->
    <div class="mb-6">
        @if($status && $status['data']['state'] === 'connected')
            <div class="bg-green-50 border-l-4 border-green-500 p-4">
                <p class="text-sm text-green-800 font-medium">
                    ✅ WhatsApp conectado como: <strong>{{ $status['data']['user']['name'] ?? 'Usuario' }}</strong>
                </p>
            </div>
        @elseif($status && $status['data']['state'] === 'qr')
            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4">
                <p class="text-sm text-yellow-800 font-medium">
                    🔄 Escanea el código QR para conectar WhatsApp...
                </p>
            </div>
        @else
            <div class="bg-red-50 border-l-4 border-red-500 p-4">
                <p class="text-sm text-red-800 font-medium">
                    ❌ WhatsApp no está conectado.
                </p>
            </div>
        @endif
    </div>

    @if($status && $status['data']['state'] === 'connected')
        <!-- Contenedor de chats (se llenará con JS) -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">Chats Activos</h2>
                <span id="chat-count" class="text-sm text-gray-500">Cargando...</span>
            </div>

            <div id="chats-container" class="divide-y divide-gray-200">
                <div class="px-6 py-6 text-center text-gray-500">
                    <span class="animate-pulse">Cargando chats...</span>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    // Guardamos estado inicial de Laravel
    const initialState = @json($status['data']['state'] ?? null);

    // Auto-reload si se conecta después
    setInterval(() => {
        fetch('/api/whatsapp/status')
            .then(res => res.json())
            .then(data => {
                if (data?.data?.state === 'connected' && initialState !== 'connected') {
                    location.reload();
                }
            });
    }, 30000);
</script>

@if($status && $status['data']['state'] === 'connected')
<script>
document.addEventListener("DOMContentLoaded", () => {

    const container = document.getElementById("chats-container");
    const chatCount = document.getElementById("chat-count");

    fetch("{{ route('whatsapp.chats') }}", {
        headers: {
            "Authorization": "Bearer {{ config('services.whatsapp.token') }}"
        }
    })
    .then(res => res.json())
    .then(response => {
        const chats = response.data ?? [];
        chatCount.textContent = `${chats.length} chats`;

        if (chats.length === 0) {
            container.innerHTML = `
                <div class="px-6 py-6 text-center text-gray-500">
                    No hay chats disponibles
                </div>
            `;
            return;
        }

        container.innerHTML = "";

        chats.forEach(chat => {
            container.innerHTML += `
                <a href="/whatsapp/chat/${chat.id}" class="block hover:bg-gray-50 transition">
                    <div class="px-6 py-4 flex items-center">
                        <div class="flex-shrink-0 mr-4">
                            ${
                                chat.profilePicture
                                ? `<img src="${chat.profilePicture}" class="h-12 w-12 rounded-full object-cover">`
                                : `<div class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center">
                                        <span class="text-gray-600 font-semibold text-lg">${chat.name.charAt(0)}</span>
                                   </div>`
                            }
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-1">
                                <p class="text-sm font-semibold text-gray-900 truncate">
                                    ${chat.name}
                                    ${ chat.isGroup ? `<span class="ml-2 text-xs text-gray-500">(${chat.participantCount} participantes)</span>` : "" }
                                </p>
                                ${
                                    chat.lastMessageTimestamp
                                    ? `<span class="text-xs text-gray-500">
                                        ${new Date(chat.lastMessageTimestamp * 1000).toLocaleString()}
                                       </span>`
                                    : ""
                                }
                            </div>

                            <div class="flex items-center justify-between">
                                <p class="text-sm text-gray-600 truncate">${chat.lastMessage ?? "Sin mensajes"}</p>
                                ${
                                    chat.unreadCount > 0
                                    ? `<span class="ml-2 px-2 py-1 text-xs font-bold text-white bg-green-500 rounded-full">${chat.unreadCount}</span>`
                                    : ""
                                }
                            </div>
                        </div>
                    </div>
                </a>
            `;
        });

    })
    .catch(() => {
        container.innerHTML = `
            <div class="px-6 py-6 text-center text-red-600">
                Error al obtener chats
            </div>
        `;
    });
});
</script>
@endif
@endsection
