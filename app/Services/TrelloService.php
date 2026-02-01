<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\UploadedFile;

class TrelloService
{
    protected string $apiKey;
    protected string $apiToken;

    public function __construct()
    {
        $this->apiKey = config('services.trello.key');
        // Default to server token, but prefer user token if available
        $this->apiToken = session('trello_user.token') ?? config('services.trello.token');
    }

    /**
     * Create a new card in Trello.
     *
     * @param array $data
     * @return array|null
     */
    public function createCard(array $data): ?array
    {
        $url = "https://api.trello.com/1/cards";

        // Refresh token from session just in case
        $token = session('trello_user.token') ?? $this->apiToken;

        $payload = [
            'key' => $this->apiKey,
            'token' => $token,
            'idList' => $data['list_id'],
            'name' => $data['title'],
            'desc' => $this->formatDescription($data),
            'pos' => 'top',
        ];
        
        // Add labels if provided (needs label IDs or we can try to map names but IDs are better)
        // For MVP we might skip complex label mapping or use a default one if configured
        
        try {
            $response = Http::post($url, $payload);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Trello API Error (Create Card): ' . $response->body());
            return null;

        } catch (\Exception $e) {
            Log::error('Trello Service Exception (Create Card): ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Upload an attachment to a card.
     *
     * @param string $cardId
     * @param UploadedFile $file
     * @return array|null
     */
    public function attachFile(string $cardId, UploadedFile $file): ?array
    {
        $url = "https://api.trello.com/1/cards/{$cardId}/attachments";

        try {
            $response = Http::attach(
                'file',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            )->post($url, [
                'key' => $this->apiKey,
                'token' => $this->apiToken,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Trello API Error (Upload Attachment): ' . $response->body());
            return null;

        } catch (\Exception $e) {
            Log::error('Trello Service Exception (Upload Attachment): ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get boards for the authenticated user.
     *
     * @return array
     */
    public function getBoards(): array
    {
        $url = "https://api.trello.com/1/members/me/boards";
        
        // Refresh token from session
        $token = session('trello_user.token') ?? $this->apiToken;

        try {
            $response = Http::get($url, [
                'key' => $this->apiKey,
                'token' => $token,
                'filter' => 'open',
                'fields' => 'id,name,url'
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Trello API Error (Get Boards): ' . $response->body());
            return [];

        } catch (\Exception $e) {
            Log::error('Trello Service Exception (Get Boards): ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get lists from a specific board.
     *
     * @param string $boardId
     * @return array
     */
    public function getLists(string $boardId): array
    {
        $url = "https://api.trello.com/1/boards/{$boardId}/lists";
        
        // Refresh token from session
        $token = session('trello_user.token') ?? $this->apiToken;

        try {
            $response = Http::get($url, [
                'key' => $this->apiKey,
                'token' => $token,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Trello API Error (Get Lists): ' . $response->body());
            return [];

        } catch (\Exception $e) {
            Log::error('Trello Service Exception (Get Lists): ' . $e->getMessage());
            return [];
        }
    }

    protected function formatDescription(array $data): string
    {
        $desc = "**Solicitante:** {$data['name']} ({$data['email']})\n";
        $desc .= "**Tipo:** {$data['type']}\n";
        $desc .= "**Prioridade:** {$data['priority']}\n";
        
        if (!empty($data['system'])) {
            $desc .= "**Sistema:** {$data['system']}\n";
        }
        
        if (!empty($data['environment'])) {
            $desc .= "**Ambiente:** {$data['environment']}\n";
        }
        
        $desc .= "\n---\n\n";
        $desc .= $data['description'];

        return $desc;
    }
}
