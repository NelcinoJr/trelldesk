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

    public function getLists(): JsonResponse
    {
        $lists = $this->trelloService->getLists();
        return response()->json($lists);
    }

    public function store(StoreTicketRequest $request): JsonResponse
    {
        if (!session('trello_user')) {
            return response()->json(['message' => 'Você precisa estar logado.'], 401);
        }

        $data = $request->validated();
        
        // Force user data from session
        $user = session('trello_user');
        $data['name'] = $user['name'];
        $data['email'] = $user['email'];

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
