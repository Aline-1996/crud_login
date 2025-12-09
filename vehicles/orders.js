// Este arquivo depende da importação correta do Firebase no seu HTML (firebase.js)
// e dos arquivos script.js (para logout) e utils.js (se você tiver).

// Variáveis de referência do Firestore
const db = firebase.firestore();
const ordersCollection = db.collection('orders');
const customersCollection = db.collection('customers');
const vehiclesCollection = db.collection('vehicles');

// Referências aos elementos do DOM
const orderForm = document.getElementById('order-form');
const clientIdSelect = document.getElementById('client-id');
const vehicleIdSelect = document.getElementById('vehicle-id');
const orderListBody = document.getElementById('order-list');
const noOrdersRow = document.getElementById('no-orders');
const submitButton = document.getElementById('submit-button');
const cancelEditButton = document.getElementById('cancel-edit-button');
const formTitle = document.getElementById('form-title');
const displayOrderId = document.getElementById('display-order-id');

let customers = [];
let vehicles = [];

// =======================================================
// 1. CARREGAR DADOS INICIAIS (Clientes e Veículos)
// =======================================================

async function loadCustomersAndVehicles() {
    // Carregar Clientes
    try {
        const customerSnapshot = await customersCollection.get();
        customers = customerSnapshot.docs.map(doc => ({
            id: doc.id,
            ...doc.data()
        }));
        
        // Popular o <select> de Clientes
        clientIdSelect.innerHTML = '<option value="" disabled selected>Selecione um cliente...</option>';
        customers.forEach(customer => {
            const option = document.createElement('option');
            option.value = customer.id;
            option.textContent = customer.name;
            clientIdSelect.appendChild(option);
        });

    } catch (error) {
        console.error("Erro ao carregar clientes: ", error);
        // Exibe um erro amigável se necessário
    }
    
    // Carregar Veículos
    try {
        const vehicleSnapshot = await vehiclesCollection.get();
        vehicles = vehicleSnapshot.docs.map(doc => ({
            id: doc.id,
            ...doc.data()
        }));
    } catch (error) {
        console.error("Erro ao carregar veículos: ", error);
    }

    // Inicializa a escuta de ordens de serviço
    setupOrdersListener();
}

// =======================================================
// 2. FUNÇÃO PARA FILTRAR E POPULAR VEÍCULOS
// =======================================================

function populateVehicles(selectedClientId) {
    vehicleIdSelect.innerHTML = '';
    vehicleIdSelect.disabled = true;
    
    if (!selectedClientId) {
        vehicleIdSelect.innerHTML = '<option value="" disabled selected>Selecione um cliente primeiro</option>';
        return;
    }

    const clientVehicles = vehicles.filter(v => v.ownerId === selectedClientId);

    if (clientVehicles.length === 0) {
        vehicleIdSelect.innerHTML = '<option value="" disabled selected>Nenhum veículo para este cliente</option>';
    } else {
        vehicleIdSelect.innerHTML = '<option value="" disabled selected>Selecione o veículo...</option>';
        clientVehicles.forEach(vehicle => {
            const option = document.createElement('option');
            option.value = vehicle.id;
            option.textContent = `${vehicle.make} ${vehicle.model} (${vehicle.plate})`;
            vehicleIdSelect.appendChild(option);
        });
        vehicleIdSelect.disabled = false;
    }
}

// Evento para carregar veículos ao selecionar um cliente
clientIdSelect.addEventListener('change', (e) => {
    populateVehicles(e.target.value);
});


// =======================================================
// 3. ENVIAR FORMULÁRIO (SALVAR E EDITAR)
// =======================================================

orderForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const orderId = document.getElementById('order-id').value;
    const orderData = {
        status: document.getElementById('status').value,
        totalValue: parseFloat(document.getElementById('total-value').value),
        clientId: clientIdSelect.value,
        vehicleId: vehicleIdSelect.value,
        description: document.getElementById('description').value,
        // Adiciona ou atualiza a data de modificação
        updatedAt: firebase.firestore.FieldValue.serverTimestamp()
    };

    try {
        if (orderId) {
            // Modo Edição
            await ordersCollection.doc(orderId).update(orderData);
            displayMessage('Ordem de Serviço atualizada com sucesso!', 'success');
        } else {
            // Modo Cadastro
            orderData.createdAt = firebase.firestore.FieldValue.serverTimestamp();
            await ordersCollection.add(orderData);
            displayMessage('Ordem de Serviço salva com sucesso!', 'success');
        }
        resetForm();
    } catch (error) {
        console.error("Erro ao salvar a Ordem de Serviço: ", error);
        displayMessage('Erro ao salvar a Ordem de Serviço.', 'danger');
    }
});


// =======================================================
// 4. PREENCHER FORMULÁRIO PARA EDIÇÃO
// =======================================================

function fillFormForEdit(order) {
    document.getElementById('order-id').value = order.id;
    formTitle.textContent = `Editar OS: #${order.id.substring(0, 6)}`;
    displayOrderId.value = `#${order.id.substring(0, 6)}`;
    
    document.getElementById('status').value = order.status;
    document.getElementById('total-value').value = order.totalValue;
    document.getElementById('description').value = order.description;

    // Seleciona o cliente e popula o veículo
    clientIdSelect.value = order.clientId;
    populateVehicles(order.clientId); 
    // Garante que o select do veículo seja preenchido corretamente
    setTimeout(() => {
        vehicleIdSelect.value = order.vehicleId;
    }, 50); // Pequeno atraso para garantir que populateVehicles terminou

    // Altera os botões
    submitButton.textContent = 'Atualizar OS';
    cancelEditButton.classList.remove('d-none');
}

// =======================================================
// 5. LISTAR ORDENS DE SERVIÇO (Sincronização em Tempo Real)
// =======================================================

function setupOrdersListener() {
    // Escuta em tempo real por mudanças na coleção 'orders'
    ordersCollection.orderBy('createdAt', 'desc').onSnapshot(snapshot => {
        orderListBody.innerHTML = '';
        const orders = snapshot.docs.map(doc => ({
            id: doc.id,
            ...doc.data()
        }));

        if (orders.length === 0) {
            // Se não houver ordens, exibe a mensagem de 'Nenhuma Ordem'
            const tr = document.createElement('tr');
            tr.id = 'no-orders';
            tr.innerHTML = '<td colspan="6" class="text-secondary fst-italic text-center">Nenhuma Ordem de Serviço cadastrada.</td>';
            orderListBody.appendChild(tr);
            return;
        }

        // Remove a mensagem de 'Nenhuma Ordem' se houver dados
        // (Isso é mais robusto se feito no início, mas vamos manter a estrutura da tabela)

        orders.forEach(order => {
            const tr = document.createElement('tr');
            tr.innerHTML = createOrderRowHTML(order);
            orderListBody.appendChild(tr);
        });

        // Adiciona listeners para os novos botões de Ações
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', (e) => {
                const orderId = e.target.dataset.id;
                const orderToEdit = orders.find(o => o.id === orderId);
                if (orderToEdit) {
                    fillFormForEdit(orderToEdit);
                }
            });
        });

        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', async (e) => {
                if (confirm('Tem certeza que deseja excluir esta Ordem de Serviço?')) {
                    const orderId = e.target.dataset.id;
                    await deleteOrder(orderId);
                }
            });
        });
    }, error => {
        console.error("Erro ao ouvir a coleção de ordens: ", error);
        displayMessage('Erro ao carregar o histórico de ordens.', 'danger');
    });
}

// =======================================================
// 6. FUNÇÃO PARA GERAR O HTML DA LINHA DA TABELA
// =======================================================

function getStatusBadge(statusValue) {
    const statusMap = {
        'aberta': { text: 'Aberta', class: 'info' },
        'em_servico': { text: 'Em Serviço', class: 'warning' },
        'pronta': { text: 'Pronta', class: 'primary' },
        'finalizada': { text: 'Finalizada/Paga', class: 'success' },
        'cancelada': { text: 'Cancelada', class: 'danger' }
    };
    const status = statusMap[statusValue] || { text: 'Desconhecido', class: 'secondary' };
    return `<span class="badge text-bg-${status.class}">${status.text}</span>`;
}

function createOrderRowHTML(order) {
    const client = customers.find(c => c.id === order.clientId) || { name: 'Cliente Não Encontrado' };
    const vehicle = vehicles.find(v => v.id === order.vehicleId) || { make: 'Veículo', model: 'Não Encontrado', plate: 'N/A' };
    
    // Formata o valor para R$
    const formattedValue = new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(order.totalValue);

    return `
        <td>#${order.id.substring(0, 6)}</td>
        <td>${getStatusBadge(order.status)}</td>
        <td>${client.name}</td>
        <td>${vehicle.make} ${vehicle.model} (${vehicle.plate})</td>
        <td>${formattedValue}</td>
        <td>
            <button class="btn btn-sm btn-primary edit-btn me-2" data-id="${order.id}">
                <i class="fas fa-edit"></i> Editar
            </button>
            <button class="btn btn-sm btn-danger delete-btn" data-id="${order.id}">
                <i class="fas fa-trash"></i> Excluir
            </button>
        </td>
    `;
}

// =======================================================
// 7. EXCLUIR ORDEM DE SERVIÇO
// =======================================================

async function deleteOrder(id) {
    try {
        await ordersCollection.doc(id).delete();
        displayMessage('Ordem de Serviço excluída com sucesso!', 'warning');
    } catch (error) {
        console.error("Erro ao excluir OS: ", error);
        displayMessage('Erro ao excluir a Ordem de Serviço.', 'danger');
    }
}

// =======================================================
// 8. FUNÇÕES DE UTILIDADE (Limpar e Mensagem)
// =======================================================

function resetForm() {
    orderForm.reset();
    document.getElementById('order-id').value = '';
    formTitle.textContent = 'Nova Ordem de Serviço';
    displayOrderId.value = '(Novo)';
    
    // Reseta botões
    submitButton.textContent = 'Salvar Ordem de Serviço';
    cancelEditButton.classList.add('d-none');
    
    // Reseta seleções de cliente/veículo
    clientIdSelect.value = '';
    populateVehicles('');
}

function displayMessage(message, type) {
    const messageBox = document.getElementById('message-box');
    messageBox.textContent = message;
    messageBox.className = `alert alert-${type} d-block`;
    setTimeout(() => {
        messageBox.classList.add('d-none');
    }, 5000);
}

// =======================================================
// INICIALIZAÇÃO
// =======================================================
document.addEventListener('DOMContentLoaded', loadCustomersAndVehicles);

// Disponibiliza a função globalmente para o onclick no HTML
window.resetForm = resetForm;