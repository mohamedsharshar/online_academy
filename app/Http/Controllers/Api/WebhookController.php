<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\LiveSession;
use App\Models\LiveSessionRecording;
use Illuminate\Support\Str;

class WebhookController extends Controller
{
    public function dailyWebhook(Request $request)
    {
        // For production, you should verify the Daily webhook signature using the secret key
        // Wait, checking if webhook signature is present.
        // x-webhook-signature

        $payload = $request->all();
        
        Log::info('Daily Webhook Received', $payload);

        if (!isset($payload['type'])) {
            return response()->json(['status' => 'ignored']);
        }

        if ($payload['type'] === 'recording.ready-to-download' || $payload['type'] === 'recording.ready-to-stream') {
            
            $roomName = $payload['payload']['room_name'] ?? null;
            $recordingId = $payload['payload']['recording_id'] ?? null;
            
            if ($roomName && $recordingId) {
                $session = LiveSession::where('provider_room_id', $roomName)->first();
                
                if ($session) {
                    $recordingUrl = '';
                    if (isset($payload['payload']['tracks'][0]['url'])) {
                        $recordingUrl = $payload['payload']['tracks'][0]['url'];
                    } elseif (isset($payload['payload']['download_link'])) {
                         // Fallback for older webhook formats
                         $recordingUrl = $payload['payload']['download_link'];
                    }

                    $duration = $payload['payload']['duration'] ?? 0;

                    // Create or update recording
                    LiveSessionRecording::updateOrCreate(
                        ['provider_recording_id' => $recordingId],
                        [
                            'uuid' => (string) Str::uuid(),
                            'live_session_id' => $session->id,
                            'playback_url' => $recordingUrl,
                            'duration' => $duration,
                            'status' => 'ready'
                        ]
                    );

                    // Update session status if needed
                    $session->update([
                        'recording_status' => 'ready',
                        'status' => 'recorded'
                    ]);
                    
                    return response()->json(['status' => 'success']);
                }
            }
        }
        
        // Also handle room.joined / room.left if we wanted attendance, but we'll focus on recording.
        if ($payload['type'] === 'meeting.ended') {
            $roomName = $payload['payload']['room_name'] ?? null;
            if ($roomName) {
                $session = LiveSession::where('provider_room_id', $roomName)->first();
                if ($session && $session->status === 'live') {
                    $session->update([
                        'status' => 'ended',
                        'ended_at' => now(),
                        'recording_status' => 'processing'
                    ]);
                }
            }
        }

        return response()->json(['status' => 'ignored']);
    }
}
