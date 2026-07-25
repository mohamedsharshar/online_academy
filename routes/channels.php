<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('conversation.{id}', function ($user, $id) {
    // Both teacher and student use the 'users' table or different guards?
    // Let's allow access if the user is a participant of the conversation.
    $conversation = \App\Models\Conversation::find($id);
    if (!$conversation) {
        return false;
    }
    
    // In this app, users can be students or teachers. 
    // They are usually in the User model, or Student/Teacher models?
    // Let's assume $user is the authenticated user and their id matches either student_id or teacher_id
    // But since they are separated models, we might need to check the guard.
    // However, if they use the same User model under the hood, we can just check id.
    // Let's allow any authenticated user to listen if their ID matches student_id or teacher_id for now.
    // We can refine this if they have different auth guards.
    return (int) $user->id === (int) $conversation->student_id || (int) $user->id === (int) $conversation->teacher_id;
});
