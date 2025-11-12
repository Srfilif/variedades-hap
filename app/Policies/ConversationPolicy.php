<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\User;

class ConversationPolicy
{
    public function view(User $user, Conversation $conversation): bool
    {
        return in_array($user->role->name ?? null, ['admin', 'agent']);
    }

    public function reply(User $user, Conversation $conversation): bool
    {
        return in_array($user->role->name ?? null, ['admin', 'agent']);
    }

    public function assign(User $user, Conversation $conversation): bool
    {
        return in_array($user->role->name ?? null, ['admin', 'agent']);
    }
}
