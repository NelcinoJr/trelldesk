# TrellDesk - Mini Service Desk

Sistema simples de abertura de chamados com integração automática ao Trello.

## Funcionalidades

- **Abertura de Chamados**: Formulário web integrado ao Trello.
- **Login com Trello**: Autenticação OAuth para preenchimento automático de dados.
- **Seleção de Projeto**: Listagem dinâmica das colunas/listas do Trello.
- **Upload de Anexos**: Envio direto para o card criado.

## Requisitos

- Docker Desktop (com WSL2 no Windows)
- Node.js & NPM

## Instalação e Configuração

1. **Configuração de Ambiente**

   Certifique-se de que o arquivo `.env` existe e configure as credenciais do Trello:

   ```env
   TRELLO_KEY=sua_api_key
   TRELLO_TOKEN=seu_server_token
   TRELLO_SECRET=seu_oauth_secret  <-- Necessário para Login
   TRELLO_BOARD_ID=id_do_board
   TRELLO_LIST_ID=id_da_lista_padrao
   ```

   *Nota: `TRELLO_SECRET` é obtido em https://trello.com/app-key (abaixo da chave API).*

2. **Docker (Laravel Sail)**

   Suba o ambiente de desenvolvimento:

   ```bash
   docker compose up -d
   ```

3. **Dependências e Setup**

   Execute os comandos abaixo para finalizar a instalação (dentro do container ou via `sail`):

   ```bash
   # Instalar dependências PHP
   docker compose exec laravel.test composer install

   # Gerar chave da aplicação
   docker compose exec laravel.test php artisan key:generate

   # Rodar migrações (banco de dados)
   docker compose exec laravel.test php artisan migrate

   # Instalar dependências Frontend e compilar
   docker compose exec laravel.test npm install
   docker compose exec laravel.test npm run build
   ```

4. **Execução**

   Acesse a aplicação em: [http://localhost](http://localhost)

## Estrutura do Projeto

- **Frontend**: Vue.js 3 + Tailwind CSS (via Vite).
- **Backend**: Laravel 12 (API + Web Routes para Auth).
- **Integração**: `App\Services\TrelloService` gerencia a comunicação com a API do Trello.
- **Autenticação**: Laravel Socialite com Provider Trello.

## Decisões Técnicas

- **Upload de Arquivos**: Os arquivos são enviados para o servidor (Laravel) e imediatamente re-enviados para o Trello como anexos.
- **Validação**: Validação robusta no Backend (`StoreTicketRequest`) e feedback visual no Frontend.
- **Docker**: Uso do Laravel Sail para padronizar o ambiente de desenvolvimento.
- **Build**: Uso de `npm run build` para gerar assets estáticos e evitar problemas de conexão com servidor dev em ambientes Docker complexos.
# trelldesk
