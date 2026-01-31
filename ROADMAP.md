# Roadmap - Mini Service Desk com Integração Trello

Este projeto consiste em um sistema simples para abertura de chamados internos que cria automaticamente cards no Trello. A stack utilizada será Laravel, Vue.js, Tailwind CSS e Docker.

## Fase 1: Configuração e Infraestrutura
- [x] Inicializar projeto Laravel
- [x] Configurar ambiente Docker com Laravel Sail
- [x] Instalar e configurar Vue.js
- [x] Instalar e configurar Tailwind CSS
- [x] Configurar variáveis de ambiente (Trello API Key, Token, Board ID, List ID)

## Fase 2: Backend (Laravel)
- [x] Implementar `TrelloService`
    - [x] Integração com API do Trello
    - [x] Método para criar Card
    - [x] Método para upload de anexos no Card
    - [x] Tratamento de erros e Logs
    - [x] Método para listar Colunas (Listas) do Board
- [x] Implementar `TicketController`
    - [x] Endpoint `POST /api/tickets`
    - [x] Validação de dados (Request Form Request)
    - [x] Upload de arquivos (armazenamento temporário para envio ao Trello)
    - [x] Chamar `TrelloService`
    - [x] Endpoint `GET /api/lists` para popular dropdown
- [x] Definir Rotas da API
- [x] Implementar Autenticação com Trello (Socialite)

## Fase 3: Frontend (Vue.js + Tailwind)
- [x] Criar componente de Formulário de Chamado
    - [x] Campos: Tipo (Dropdown), Título, Descrição, Solicitante (Nome/Email), Prioridade, Sistema, Ambiente
    - [x] Upload de múltiplos arquivos (com validação de tamanho/tipo no front)
    - [x] Botão "Login com Trello"
    - [x] Seleção dinâmica de Lista/Projeto
- [x] Implementar integração com API (`axios` ou `fetch`)
- [x] Feedback visual (Loading, Sucesso com link do card, Erro)
- [x] Estilização responsiva com Tailwind CSS

## Fase 4: Testes e Qualidade
- [x] Testes Unitários (`TrelloService`)
- [ ] Testes de Feature/Integração (Endpoint de criação de ticket)
- [ ] Refatoração e Limpeza de código

## Fase 5: Documentação e Entrega
- [x] Criar README.md completo
    - [x] Instruções de instalação (Docker/Local)
    - [x] Configuração do Trello (como obter chaves e IDs)
    - [x] Exemplos de uso
- [ ] Revisão final dos critérios de aceite
