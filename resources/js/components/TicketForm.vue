<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const props = defineProps({
    user: Object,
});

const form = ref({
    name: props.user ? props.user.name : '',
    email: props.user ? props.user.email : '',
    type: 'Dúvida/Operação',
    priority: 'Média',
    title: '',
    description: '',
    system: '',
    environment: '',
    list_id: '',
});

const boards = ref([]);
const lists = ref([]);
const selectedBoard = ref('');
const files = ref([]);
const loading = ref(false);
const message = ref(null);
const error = ref(null);
const ticketUrl = ref(null);

const handleFileUpload = (event) => {
    files.value = Array.from(event.target.files);
};

const fetchBoards = async () => {
    if (!props.user) return;
    try {
        const response = await axios.get('/api/boards');
        boards.value = response.data;
    } catch (err) {
        console.error("Erro ao buscar quadros:", err);
    }
};

const fetchLists = async () => {
    if (!selectedBoard.value) {
        lists.value = [];
        return;
    }
    
    try {
        const response = await axios.get(`/api/lists?boardId=${selectedBoard.value}`);
        lists.value = response.data;
    } catch (err) {
        console.error("Erro ao buscar listas:", err);
        lists.value = [];
    }
};

const onBoardChange = () => {
    form.value.list_id = ''; // Reset list selection
    fetchLists();
};

onMounted(() => {
    fetchBoards();
});

const submitForm = async () => {
    loading.value = true;
    message.value = null;
    error.value = null;
    ticketUrl.value = null;

    const formData = new FormData();
    // Name and Email are enforced by backend session, but we send them to satisfy request validation if needed
    // or we can remove required from request. 
    // Backend overrides them anyway.
    formData.append('name', form.value.name);
    formData.append('email', form.value.email);
    
    formData.append('type', form.value.type);
    formData.append('priority', form.value.priority);
    formData.append('title', form.value.title);
    formData.append('description', form.value.description);
    formData.append('system', form.value.system);
    formData.append('environment', form.value.environment);
    
    if (form.value.list_id) {
        formData.append('list_id', form.value.list_id);
    }

    files.value.forEach((file) => {
        formData.append('attachments[]', file);
    });

    try {
        const response = await axios.post('/api/tickets', formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        });
        message.value = `Chamado criado com sucesso! ID: ${response.data.ticket_id}`;
        ticketUrl.value = response.data.url;
        resetForm();
    } catch (err) {
        error.value = err.response?.data?.message || 'Erro ao enviar chamado. Tente novamente.';
        console.error(err);
    } finally {
        loading.value = false;
    }
};

const resetForm = () => {
    // Keep board selection, reset list? Or reset everything?
    // Let's keep board but reset list selection for now, or maybe keep both.
    // User often opens multiple tickets for same board.
    // But requirement implies "Limpeza" so let's reset form fields but maybe keep board if convenient.
    // For now, strict reset.
    
    form.value = {
        name: props.user ? props.user.name : '',
        email: props.user ? props.user.email : '',
        type: 'Dúvida/Operação',
        priority: 'Média',
        title: '',
        description: '',
        system: '',
        environment: '',
        list_id: '',
    };
    // Note: selectedBoard is NOT in form object, so it persists unless we reset it.
    // Let's persist it for better UX.
    
    files.value = [];
    document.getElementById('attachments').value = '';
};
</script>

<template>
    <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md mt-10">
        
        <!-- Tela de Login (Se não estiver logado) -->
        <div v-if="!user" class="text-center py-10">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">TrellDesk</h1>
            <p class="text-gray-600 mb-8">Faça login com sua conta do Trello para abrir chamados.</p>
            
            <a href="/auth/trello/redirect" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 md:py-4 md:text-lg md:px-10">
                <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm-1.6 17.6H5.6v-9.6h4.8v9.6zm9.6 0h-4.8v-14.4h4.8v14.4z"/></svg>
                Entrar com Trello
            </a>
        </div>

        <!-- Formulário (Se estiver logado) -->
        <div v-else>
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Novo Chamado</h1>
                <div class="text-sm text-gray-600 text-right">
                    <p>Olá, <strong>{{ user.name }}</strong></p>
                    <a href="/auth/logout" class="text-red-500 hover:underline">Sair</a>
                </div>
            </div>

            <div v-if="message" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <p>{{ message }}</p>
                <a v-if="ticketUrl" :href="ticketUrl" target="_blank" class="font-bold underline">Ver no Trello</a>
            </div>

            <div v-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ error }}
            </div>

            <form @submit.prevent="submitForm" class="space-y-4">
                <!-- Projeto (Board) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Projeto (Quadro Trello) *</label>
                    <select v-model="selectedBoard" @change="onBoardChange" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border p-2">
                        <option value="" disabled>Selecione um quadro...</option>
                        <option v-for="board in boards" :key="board.id" :value="board.id">
                            {{ board.name }}
                        </option>
                    </select>
                </div>

                <!-- Lista (Coluna) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Lista (Coluna) *</label>
                    <select v-model="form.list_id" :disabled="!selectedBoard" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border p-2 disabled:bg-gray-100">
                        <option value="" disabled>Selecione uma lista...</option>
                        <option v-for="list in lists" :key="list.id" :value="list.id">
                            {{ list.name }}
                        </option>
                    </select>
                </div>

                <!-- Tipo e Prioridade -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tipo *</label>
                        <select v-model="form.type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border p-2">
                            <option>Bug</option>
                            <option>Melhoria</option>
                            <option>Dúvida/Operação</option>
                            <option>Acesso/Permissão</option>
                            <option>Infra/DevOps</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Prioridade *</label>
                        <select v-model="form.priority" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border p-2">
                            <option>Baixa</option>
                            <option>Média</option>
                            <option>Alta</option>
                        </select>
                    </div>
                </div>

                <!-- E-mail -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">E-mail para contato *</label>
                    <input v-model="form.email" type="email" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border p-2">
                </div>

                <!-- Título -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Título *</label>
                    <input v-model="form.title" type="text" maxlength="120" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border p-2">
                    <p class="text-xs text-gray-500 mt-1">{{ form.title.length }}/120</p>
                </div>

                <!-- Descrição -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Descrição Detalhada *</label>
                    <textarea v-model="form.description" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border p-2"></textarea>
                </div>

                <!-- Sistema e Ambiente (Opcionais) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Sistema/Produto</label>
                        <input v-model="form.system" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border p-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ambiente</label>
                        <select v-model="form.environment" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border p-2">
                            <option value="">Selecione...</option>
                            <option>Produção</option>
                            <option>Homologação</option>
                            <option>Dev</option>
                        </select>
                    </div>
                </div>

                <!-- Anexos -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Anexos</label>
                    <input id="attachments" type="file" multiple @change="handleFileUpload" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="text-xs text-gray-500 mt-1">Máx 10MB por arquivo.</p>
                </div>

                <div class="pt-4">
                    <button type="submit" :disabled="loading" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50">
                        <span v-if="loading">Enviando...</span>
                        <span v-else>Abrir Chamado</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
