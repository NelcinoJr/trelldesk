<?php

namespace Tests\Unit;

use App\Services\TrelloService;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TrelloServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        
        Config::set('services.trello.key', 'fake-key');
        Config::set('services.trello.token', 'fake-token');
        Config::set('services.trello.board_id', 'fake-board');
        Config::set('services.trello.list_id', 'fake-list');
    }

    public function test_it_can_create_a_card()
    {
        Http::fake([
            'api.trello.com/*' => Http::response([
                'id' => '12345',
                'idShort' => 10,
                'shortUrl' => 'https://trello.com/c/fake',
                'name' => 'Teste Card',
            ], 200),
        ]);

        $service = new TrelloService();
        
        $data = [
            'title' => 'Teste Card',
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'type' => 'Bug',
            'priority' => 'Alta',
            'description' => 'Descrição do problema',
            'system' => 'CRM',
            'environment' => 'Produção',
            'list_id' => 'fake-list-from-data', // Now required
        ];

        $result = $service->createCard($data);

        $this->assertNotNull($result);
        $this->assertEquals('12345', $result['id']);
        $this->assertEquals('https://trello.com/c/fake', $result['shortUrl']);

        Http::assertSent(function ($request) {
            return $request->url() == 'https://api.trello.com/1/cards' &&
                   $request['key'] == 'fake-key' &&
                   $request['idList'] == 'fake-list-from-data';
        });
    }

    public function test_it_handles_create_card_error()
    {
        Http::fake([
            'api.trello.com/*' => Http::response(['error' => 'Something went wrong'], 500),
        ]);

        $service = new TrelloService();
        
        $data = [
            'title' => 'Teste Error',
            'name' => 'John',
            'email' => 'john@test.com',
            'type' => 'Bug',
            'priority' => 'Baixa',
            'description' => 'Desc',
            'list_id' => 'some-list',
        ];

        $result = $service->createCard($data);

        $this->assertNull($result);
    }
}
