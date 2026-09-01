<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class DailyStreamingService
{
    protected $apiKey;
    protected $baseUrl = 'https://api.daily.co/v1';

    public function __construct()
    {
        $this->apiKey = config('services.daily.api_key');
    }

    /**
     * Create a new Daily room.
     *
     * @param string $name Optional unique name for the room.
     * @param array $properties Additional room properties.
     * @return array|null
     */
    public function createRoom(string $name = null, array $properties = [])
    {
        $payload = [
            'privacy' => 'private',
        ];

        if ($name) {
            $payload['name'] = $name;
        }

        $defaultProperties = [
            'enable_chat' => true,
            'enable_screenshare' => true,
            'start_video_off' => true,
            'start_audio_off' => true,
            'owner_only_broadcast' => true, // Only owners can turn on cam/mic
            'enable_recording' => 'cloud',
        ];

        $payload['properties'] = array_merge($defaultProperties, $properties);

        try {
            $response = Http::withToken($this->apiKey)
                ->post("{$this->baseUrl}/rooms", $payload);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Daily.co Create Room Error', ['response' => $response->body()]);
            return null;
        } catch (Exception $e) {
            Log::error('Daily.co Exception', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Create a meeting token for a user.
     *
     * @param string $roomName
     * @param bool $isOwner
     * @param string $userName
     * @param string $userId
     * @return string|null
     */
    public function createToken(string $roomName, bool $isOwner = false, string $userName = '', string $userId = '')
    {
        $properties = [
            'room_name' => $roomName,
            'is_owner' => $isOwner,
            'user_name' => $userName,
            'user_id' => (string)$userId,
        ];

        try {
            $response = Http::withToken($this->apiKey)
                ->post("{$this->baseUrl}/meeting-tokens", [
                    'properties' => $properties
                ]);

            if ($response->successful()) {
                return $response->json('token');
            }

            Log::error('Daily.co Create Token Error', ['response' => $response->body()]);
            return null;
        } catch (Exception $e) {
            Log::error('Daily.co Exception', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Get a recording details by ID.
     */
    public function getRecording($recordingId)
    {
        try {
            $response = Http::withToken($this->apiKey)
                ->get("{$this->baseUrl}/recordings/{$recordingId}");

            if ($response->successful()) {
                return $response->json();
            }
            return null;
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Delete a room.
     */
    public function deleteRoom($roomName)
    {
        try {
            Http::withToken($this->apiKey)
                ->delete("{$this->baseUrl}/rooms/{$roomName}");
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
