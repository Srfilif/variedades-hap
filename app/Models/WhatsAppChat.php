<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppChat extends Model
{
    protected $fillable = [
        'chat_id',
        'name',
        'is_group',
        'profile_picture',
        'last_message',
        'last_message_timestamp',
        'unread_count',
        'participants'
    ];

    protected $casts = [
        'is_group' => 'boolean',
        'last_message_timestamp' => 'integer',
        'unread_count' => 'integer',
        'participants' => 'array'
    ];

    /**
     * Relación con mensajes
     */
    public function messages()
    {
        return $this->hasMany(WhatsAppMessage::class, 'from', 'chat_id')
            ->orderBy('timestamp', 'asc');
    }

    /**
     * Scope para chats con mensajes no leídos
     */
    public function scopeUnread($query)
    {
        return $query->where('unread_count', '>', 0);
    }

    /**
     * Scope para grupos
     */
    public function scopeGroups($query)
    {
        return $query->where('is_group', true);
    }

    /**
     * Scope para chats directos
     */
    public function scopeDirect($query)
    {
        return $query->where('is_group', false);
    }

    /**
     * Obtiene el número de participantes
     */
    public function getParticipantCountAttribute()
    {
        return $this->is_group && $this->participants 
            ? count($this->participants) 
            : null;
    }

    /**
     * Marca el chat como leído
     */
    public function markAsRead()
    {
        $this->update(['unread_count' => 0]);
    }

    /**
     * Incrementa el contador de no leídos
     */
    public function incrementUnread()
    {
        $this->increment('unread_count');
    }

    /**
     * Actualiza el último mensaje
     */
    public function updateLastMessage($message, $timestamp)
    {
        $this->update([
            'last_message' => $message,
            'last_message_timestamp' => $timestamp
        ]);
    }
}