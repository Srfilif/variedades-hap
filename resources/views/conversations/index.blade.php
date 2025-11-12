@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Conversaciones</h1>
    <div class="bg-white shadow rounded p-4">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="text-left p-2">Cliente</th>
                    <th class="text-left p-2">Estado</th>
                    <th class="text-left p-2">Último mensaje</th>
                    <th class="p-2"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($conversations as $conv)
                    <tr class="border-t">
                        <td class="p-2">{{ $conv->customer->number }}</td>
                        <td class="p-2">{{ $conv->status }}</td>
                        <td class="p-2">{{ optional($conv->messages->first())->body }}</td>
                        <td class="p-2"><a href="{{ route('conversations.show', $conv) }}" class="text-blue-600">Abrir</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $conversations->links() }}</div>
    </div>
</div>
@endsection
