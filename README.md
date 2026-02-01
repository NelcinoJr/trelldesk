# 📋 TrellDesk - Mini Service Desk

O **TrellDesk** é um sistema simples e eficiente para abertura de chamados internos. Ele conecta seus colaboradores diretamente ao Trello, criando cards automaticamente com todas as informações necessárias (incluindo anexos!), sem que eles precisem acessar o quadro do Trello diretamente.

Ideal para times de TI, RH ou Facilities que usam o Trello para gerenciar tarefas mas precisam de um formulário de entrada estruturado.

---

## ✨ Funcionalidades

- **Integração Total**: Cria cards no Trello instantaneamente.
- **Login com Trello**: Autenticação segura usando sua conta do Trello.
- **Anexos**: Suporte para envio de múltiplos arquivos.
- **Seleção Dinâmica**: Escolha em qual lista (coluna) do Trello o card será criado.
- **Feedback Visual**: Saiba exatamente quando o chamado foi criado com sucesso.

---

## 🛠 Pré-requisitos

Para rodar este projeto, você precisará apenas de:

1.  **Docker Desktop** instalado e rodando.
    *   [Download Docker Desktop](https://www.docker.com/products/docker-desktop/)
2.  **Git** (para baixar o projeto).
    *   [Download Git](https://git-scm.com/downloads)

> **Nota para usuários Windows:** Certifique-se de que o WSL2 está configurado no seu Docker Desktop.

---

## 🚀 Instalação Passo a Passo

Siga estes passos exatos para rodar o projeto sem erros.

### 1. Baixar o projeto
Abra seu terminal (PowerShell, CMD ou Terminal) e rode:

```bash
git clone https://github.com/seu-usuario/trelldesk.git
cd trelldesk
```

### 2. Configurar o arquivo de ambiente
Copie o modelo de configuração:

```bash
cp .env.example .env
```
*(No Windows, se o comando `cp` não funcionar, use `copy .env.example .env`)*

### 3. Instalar dependências (Primeira vez)
Este comando usa um container temporário para instalar as dependências do Laravel sem que você precise ter PHP instalado na sua máquina:

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs
```
*(Se estiver no Windows PowerShell e o comando acima der erro de sintaxe, tente apenas `docker compose run --rm laravel.test composer install` após o passo 4, mas o ideal é ter as dependências antes).*

### 4. Iniciar o ambiente (Sail)
Agora vamos subir os containers do projeto:

```bash
./vendor/bin/sail up -d
```
*(O parâmetro `-d` deixa o terminal livre. Se for a primeira vez, pode demorar alguns minutos para baixar as imagens).*

### 5. Configurar Chaves e Banco de Dados
Com o sistema rodando, execute:

```bash
# Gerar a chave de criptografia do Laravel
./vendor/bin/sail artisan key:generate

# Criar as tabelas no banco de dados
./vendor/bin/sail artisan migrate

# Instalar dependências do Frontend e construir os arquivos
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

---

## 🔑 Como obter as Chaves do Trello

Para que o sistema converse com o Trello, você precisa configurar 4 chaves no seu arquivo `.env`.

1.  Acesse: [https://trello.com/power-ups/admin](https://trello.com/power-ups/admin)
2.  Clique em **"New"** para criar uma integração (dê um nome, ex: "TrellDesk").
3.  Gere a **API Key**.
    *   Copie a chave e cole em `TRELLO_KEY` no seu `.env`.
4.  Gere o **Token**.
    *   Na mesma página, clique no link "Token" (geralmente diz "manually generate a token"). Autorize e copie o token gerado.
    *   Cole em `TRELLO_TOKEN` no `.env`.
5.  **OAuth Secret** (Para o Login funcionar).
    *   Volte na página da API Key. O "OAuth Secret" fica logo abaixo da Key.
    *   Cole em `TRELLO_SECRET` no `.env`.
6.  **IDs do Board e da Lista**.
    *   Abra o quadro do Trello que você quer usar.
    *   Adicione `.json` ao final da URL (ex: `trello.com/b/xYz123/meu-quadro.json`).
    *   Busque (Ctrl+F) por `"id":` logo no começo para achar o ID do Board (`TRELLO_BOARD_ID`).
    *   Busque por `"lists"` para achar o ID da lista onde os cards cairão por padrão (`TRELLO_LIST_ID`).

**Exemplo do seu `.env` final:**
```ini
TRELLO_KEY=sua_chave_aqui
TRELLO_TOKEN=seu_token_aqui
TRELLO_SECRET=seu_segredo_aqui
TRELLO_BOARD_ID=id_do_board
TRELLO_LIST_ID=id_da_lista
TRELLO_REDIRECT_URI=http://localhost/auth/trello/callback
```

---

## 📖 Como Usar

1.  Acesse **http://localhost** no seu navegador.
2.  **Login**: Clique em "Entrar com Trello" para autenticar.
    *   ![Print da Tela de Login](https://via.placeholder.com/600x400?text=Tela+de+Login+Placeholder)
3.  **Preencher**:
    *   Escolha a **Lista** (Coluna) de destino.
    *   Preencha Título, Descrição, Prioridade, etc.
    *   Anexe arquivos se necessário.
    *   ![Print do Formulário Preenchido](https://via.placeholder.com/600x400?text=Formulario+Preenchido+Placeholder)
4.  **Enviar**: Clique em "Criar Chamado".
5.  **Sucesso**: Você verá uma mensagem de confirmação e um link direto para o card criado no Trello.
    *   ![Print da Mensagem de Sucesso](https://via.placeholder.com/600x400?text=Sucesso+e+Link+Placeholder)

---

## 🗺 Roadmap do Projeto

Status atual do desenvolvimento:

- [x] **Fase 1: Configuração** (Docker, Vue, Tailwind)
- [x] **Fase 2: Backend** (Integração API Trello, Uploads)
- [x] **Fase 3: Frontend** (Formulário, Drag & Drop, Login)
- [x] **Fase 4: Qualidade** (Testes Unitários, Validações)
- [x] **Fase 5: Entrega** (Documentação, Refinamento)

---

## ❓ Troubleshooting (Resolução de Problemas)

- **Erro "Connection Refused"**: Certifique-se de que o Docker está rodando (`docker ps`).
- **Erro de Permissão no Linux/Mac**: Use `sudo` ou configure seu usuário no grupo docker.
- **Login não funciona**: Verifique se o `TRELLO_SECRET` e `TRELLO_REDIRECT_URI` estão corretos no `.env`.
