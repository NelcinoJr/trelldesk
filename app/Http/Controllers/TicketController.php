<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Services\TrelloService;
use Illuminate\Http\JsonResponse;

class TicketController extends Controller
{
    protected TrelloService $trelloService;

    public function __construct(TrelloService $trelloService)
    {
        $this->trelloService = $trelloService;
    }

    public function getBoards(): JsonResponse
    {
        $boards = $this->trelloService->getBoards();
        return response()->json($boards);
    }

    public function getLists(): JsonResponse
    {
        $boardId = request('boardId');
        
        if (!$boardId) {
            return response()->json(['message' => 'Board ID is required'], 400);
        }

        $lists = $this->trelloService->getLists($boardId);
        return response()->json($lists);
    }

    public function store(StoreTicketRequest $request): JsonResponse
    {
        if (!session('trello_user')) {
            return response()->json(['message' => 'Você precisa estar logado.'], 401);
        }

        $data = $request->validated();
        
        // Force user data from session, but allow email override if session email is missing
        $user = session('trello_user');
        $data['name'] = $user['name'];
        // Use session email if available, otherwise keep the validated request email
        if (!empty($user['email'])) {
            $data['email'] = $user['email'];
        }

        // 1. Create Card
        $card = $this->trelloService->createCard($data);

        if (!$card) {
            return response()->json(['message' => 'Erro ao criar chamado no Trello.'], 500);
        }

        // 2. Upload Attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $this->trelloService->attachFile($card['id'], $file);
            }
        }

        return response()->json([
            'message' => 'Chamado criado com sucesso!',
            'ticket_id' => $card['idShort'], // Trello internal short ID
            'url' => $card['shortUrl'],
        ], 201);
    }
}
