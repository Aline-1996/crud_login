<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo CRUD de Ordens de Serviço</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Inter', sans-serif; } 
        .os-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border-left: 5px solid;
        }
        .os-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
        .status-pending { border-left-color: #ffc107; } /* Amarelo */
        .status-progress { border-left-color: #0d6efd; } /* Azul */
        .status-completed { border-left-color: #198754; } /* Verde */
    </style>
</head>
<body class="bg-light min-vh-100 p-3 p-sm-5">

    <div id="app" class="container-sm">
        <header class="mb-4 p-3 bg-white shadow rounded-3">
            <h1 class="fs-3 fw-bold text-dark border-bottom border-primary pb-2">
                ⚙️ Cadastro de Ordens de Serviço (OS)
            </h1>
            <p class="text-secondary small mt-1">Registre o serviço prestado, vinculado a um veículo.</p>
        </header>

        <!-- Formulário de Cadastro/Edição de OS -->
        <div class="bg-white p-4 shadow rounded-3 mb-4">
            <h2 id="form-title" class="fs-4 fw-semibold text-primary mb-3">Nova Ordem de Serviço</h2>
            <form id="service-order-form" class="row g-3">
                <input type="hidden" id="os-id">
                <input type="hidden" id="os-vehicle-id">

                <!-- Campo Veículo (Chave de 2º Nível) -->
                <div class="col-md-12">
                    <label for="vehicle-select" class="form-label">Veículo (Cliente / Placa) <span class="text-danger">*</span></label>
                    <select id="vehicle-select" required class="form-select form-select-lg">
                        <option value="" disabled selected>Selecione um veículo...</option>
                    </select>
                    <small id="vehicle-select-help" class="form-text text-danger d-none">
                        ⚠️ Nenhum veículo encontrado. Cadastre um veículo primeiro!
                    </small>
                </div>
                
                <!-- Data do Serviço -->
                <div class="col-md-6">
                    <label for="service-date" class="form-label">Data do Serviço <span class="text-danger">*</span></label>
                    <input type="date" id="service-date" required class="form-control form-control-lg">
                </div>
                
                <!-- Valor Total -->
                <div class="col-md-6">
                    <label for="total-value" class="form-label">Valor Total (R$) <span class="text-danger">*</span></label>
                    <input type="number" id="total-value" required placeholder="Ex: 550.00" step="0.01"
                           class="form-control form-control-lg">
                </div>

                <!-- Descrição do Serviço -->
                <div class="col-12">
                    <label for="description" class="form-label">Descrição do Serviço <span class="text-danger">*</span></label>
                    <textarea id="description" required rows="3" placeholder="Ex: Troca de óleo, filtros e pastilhas de freio."
                              class="form-control form-control-lg"></textarea>
                </div>

                <!-- Status -->
                <div class="col-md-12">
                    <label for="status-select" class="form-label">Status <span class="text-danger">*</span></label>
                    <select id="status-select" required class="form-select form-select-lg">
                        <option value="pending">Pendente</option>
                        <option value="progress">Em Progresso</option>
                        <option value="completed">Concluída</option>
                    </select>
                </div>
                
                <!-- Botão de Ação -->
                <div class="col-12 d-flex justify-content-end space-x-2 mt-3">
                    <button type="submit" id="submit-button"
                            class="btn btn-primary btn-lg shadow-sm">
                        Salvar OS
                    </button>
                    <button type="button" id="cancel-edit-button"
                            class="btn btn-secondary btn-lg shadow-sm d-none"
                            onclick="resetForm()">
                        Cancelar Edição
                    </button>
                </div>
            </form>
        </div>

        <!-- Mensagens do Sistema -->
        <div id="message-box" class="alert d-none" role="alert"></div>

        <!-- Lista de Ordens de Serviço -->
        <div class="bg-white p-4 shadow rounded-3">
            <h2 class="fs-4 fw-semibold text-dark mb-3 d-flex align-items-center justify-content-between">
                Lista de Ordens de Serviço
                <div id="loading-spinner" class="spinner-border text-primary spinner-border-sm d-none" role="status"></div>
            </h2>
            
            <div id="service-order-list" class="list-group">
                <p id="no-orders" class="text-secondary fst-italic text-center">Nenhuma Ordem de Serviço cadastrada.</p>
                <!-- OSs serão injetadas aqui -->
            </div>
        </div>

        <footer class="mt-4 text-center small text-secondary p-3">
            ID do Usuário Atual: <span id="user-id-display" class="font-monospace text-dark">Carregando...</span>
        </footer>
    </div>


    <!-- Firebase & Custom Script -->
    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
        import { getAuth, signInAnonymously, signInWithCustomToken, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
        import { getFirestore, doc, collection, onSnapshot, addDoc, updateDoc, deleteDoc, query, serverTimestamp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";
        import { setLogLevel } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";

        // Configurações e Variáveis Globais
        setLogLevel('Debug');
        const firebaseConfig = JSON.parse(typeof __firebase_config !== 'undefined' ? __firebase_config : '{}');
        const initialAuthToken = typeof __initial_auth_token !== 'undefined' ? __initial_auth_token : null;
        const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-mechanic-app';
        
        let db, auth;
        let userId = null;
        let isAuthReady = false;
        
        // Caches para desnormalização de leitura (JOIN)
        let customerCache = {}; 
        let vehicleCache = {}; 

        // Elementos UI
        const form = document.getElementById('service-order-form');
        const osList = document.getElementById('service-order-list');
        const noOrdersMsg = document.getElementById('no-orders');
        const formTitle = document.getElementById('form-title');
        const submitButton = document.getElementById('submit-button');
        const cancelEditButton = document.getElementById('cancel-edit-button');
        const messageBox = document.getElementById('message-box');
        const spinner = document.getElementById('loading-spinner');
        const userIdDisplay = document.getElementById('user-id-display');
        const vehicleSelect = document.getElementById('vehicle-select');
        const vehicleSelectHelp = document.getElementById('vehicle-select-help');

        // --- Funções de Utilidade ---

        function showMessage(message, type = 'success') {
            messageBox.textContent = message;
            
            let alertClass = '';
            switch (type) {
                case 'success': alertClass = 'alert-success'; break;
                case 'error': alertClass = 'alert-danger'; break;
                case 'info': alertClass = 'alert-info'; break;
                default: alertClass = 'alert-secondary';
            }

            messageBox.className = `alert ${alertClass} d-block`;
            messageBox.classList.remove('d-none');
            setTimeout(() => messageBox.classList.add('d-none'), 5000);
        }

        // Funções para obter caminhos de coleção
        function getCustomerCollectionPath() {
            if (!userId) return null;
            return `artifacts/${appId}/users/${userId}/customers`;
        }
        
        function getVehicleCollectionPath(customerId) {
            if (!userId || !customerId) return null;
            return `artifacts/${appId}/users/${userId}/customers/${customerId}/vehicles`;
        }

        // Caminho da OS: artifacts/{appId}/users/{userId}/customers/{customerId}/vehicles/{vehicleId}/service_orders
        function getServiceOrderCollectionPath(customerId, vehicleId) {
            if (!userId || !customerId || !vehicleId) return null;
            return `artifacts/${appId}/users/${userId}/customers/${customerId}/vehicles/${vehicleId}/service_orders`;
        }

        // --- Carregamento de Caches (Nível 1 e 2) e Dropdown ---

        function loadCustomersAndVehicles() {
            if (!isAuthReady || !userId) return;

            const customersColPath = getCustomerCollectionPath();
            if (!customersColPath) return;

            // 1. Listener para a coleção de Clientes (Nível 1)
            onSnapshot(collection(db, customersColPath), (customerSnapshot) => {
                customerCache = {}; 
                vehicleCache = {};
                
                customerSnapshot.forEach(doc => {
                    const customer = { id: doc.id, ...doc.data() };
                    customerCache[customer.id] = customer; 
                });

                if (Object.keys(customerCache).length === 0) {
                    vehicleSelectHelp.textContent = '⚠️ Nenhum cliente encontrado. Cadastre um cliente e um veículo primeiro!';
                    vehicleSelectHelp.classList.remove('d-none');
                    submitButton.disabled = true;
                    vehicleSelect.innerHTML = '<option value="" disabled selected>Selecione um veículo...</option>';
                    loadServiceOrders(); // Limpa a lista de OSs
                    return;
                }
                
                // 2. Iterar sobre os clientes para criar listeners para Veículos (Nível 2)
                const customerIds = Object.keys(customerCache);
                let vehicleListeners = [];

                customerIds.forEach(customerId => {
                    const vehicleColPath = getVehicleCollectionPath(customerId);
                    const q = query(collection(db, vehicleColPath));
                    
                    // Listener para Veículos sob CADA Cliente
                    const unsubscribe = onSnapshot(q, (vehicleSnapshot) => {
                        // Limpa os veículos deste cliente do cache (para evitar duplicatas)
                        vehicleCache = Object.fromEntries(
                            Object.entries(vehicleCache).filter(([key, value]) => value.customer_id !== customerId)
                        );
                        
                        vehicleSnapshot.forEach(doc => {
                            const vehicle = { id: doc.id, ...doc.data(), customer_id: customerId };
                            // Chave do cache: customerId_vehicleId
                            vehicleCache[`${customerId}_${vehicle.id}`] = vehicle; 
                        });
                        
                        // Atualiza o dropdown e dispara o carregamento das OSs sempre que um veículo mudar
                        updateVehicleDropdown();
                        loadServiceOrders(); 
                    });
                    
                    vehicleListeners.push(unsubscribe); // Armazena o listener
                });
                
                // Se houver clientes, mas o cache de veículos for vazio (inicialmente)
                updateVehicleDropdown();
                
            }, (error) => {
                console.error("Erro ao carregar Clientes/Veículos:", error);
                showMessage("Erro ao carregar dados de Clientes e Veículos.", "error");
            });
        }
        
        function updateVehicleDropdown() {
            vehicleSelect.innerHTML = '<option value="" disabled selected>Selecione um veículo...</option>';
            const vehicles = Object.values(vehicleCache).sort((a, b) => {
                const customerNameA = customerCache[a.customer_id]?.name || 'Z';
                const customerNameB = customerCache[b.customer_id]?.name || 'Z';
                
                if (customerNameA !== customerNameB) {
                    return customerNameA.localeCompare(customerNameB);
                }
                return a.plate.localeCompare(b.plate);
            });
            
            vehicles.forEach(vehicle => {
                const customerName = customerCache[vehicle.customer_id]?.name || 'Cliente Desconhecido';
                const option = document.createElement('option');
                // Valor: customerId|vehicleId
                option.value = `${vehicle.customer_id}|${vehicle.id}`; 
                option.textContent = `${customerName} / ${vehicle.plate} (${vehicle.make} ${vehicle.model})`;
                vehicleSelect.appendChild(option);
            });
            
            if (vehicles.length === 0) {
                vehicleSelectHelp.textContent = '⚠️ Nenhum veículo encontrado. Cadastre um veículo primeiro!';
                vehicleSelectHelp.classList.remove('d-none');
                submitButton.disabled = true;
            } else {
                vehicleSelectHelp.classList.add('d-none');
                submitButton.disabled = false;
            }
        }
        
        // --- NÍVEL 3: Ordens de Serviço (CRUD) ---
        
        let allServiceOrders = [];
        let osListeners = [];
        
        function loadServiceOrders() {
            if (!isAuthReady || !userId) return;
            
            // Limpa listeners antigos
            osListeners.forEach(unsubscribe => unsubscribe());
            osListeners = [];
            allServiceOrders = [];
            
            const vehicleEntries = Object.entries(vehicleCache);
            spinner.classList.remove('d-none');
            osList.innerHTML = '';
            
            if (vehicleEntries.length === 0) {
                spinner.classList.add('d-none');
                noOrdersMsg.classList.remove('d-none');
                return;
            }

            // Iterar sobre todos os veículos no cache para criar listeners de OS (Nível 3)
            vehicleEntries.forEach(([key, vehicle]) => {
                const [customerId, vehicleId] = key.split('_');
                const osColPath = getServiceOrderCollectionPath(customerId, vehicleId);

                if (!osColPath) return;

                const q = query(collection(db, osColPath));
                
                // onSnapshot para OS sob CADA VEÍCULO
                const unsubscribe = onSnapshot(q, (snapshot) => {
                    const osByVehicle = [];
                    snapshot.forEach(doc => {
                        // Inclui as chaves parentais para o CRUD (customerId e vehicleId)
                        osByVehicle.push({ 
                            id: doc.id, 
                            ...doc.data(), 
                            customer_id: customerId,
                            vehicle_id: vehicleId
                        });
                    });
                    
                    // Remove OSs antigas deste veículo e adiciona as novas/atualizadas
                    allServiceOrders = allServiceOrders.filter(os => os.vehicle_id !== vehicleId).concat(osByVehicle);
                    
                    // Ordenamos pela data do serviço (mais recente primeiro)
                    allServiceOrders.sort((a, b) => new Date(b.service_date) - new Date(a.service_date));
                    
                    renderServiceOrders(allServiceOrders);
                    spinner.classList.add('d-none');

                }, (error) => {
                    console.error(`Erro ao carregar OS para o veículo ${vehicleId}:`, error);
                    spinner.classList.add('d-none');
                });
                
                osListeners.push(unsubscribe); // Armazena o listener
            });
        }
        
        async function saveServiceOrder(data) {
            const osId = document.getElementById('os-id').value;
            // O dropdown retorna "customerId|vehicleId"
            const [customerId, vehicleId] = data.vehicle_info.split('|');
            
            const osColPath = getServiceOrderCollectionPath(customerId, vehicleId);
            if (!osColPath) {
                showMessage("Erro: O veículo selecionado é inválido.", "error");
                return;
            }

            const action = osId ? 'Edição' : 'Cadastro';
            
            // Verifica se o ID original do veículo mudou durante a edição
            const originalVehicleId = document.getElementById('os-vehicle-id').value; 
            const hasVehicleChanged = originalVehicleId && originalVehicleId !== data.vehicle_info;


            const finalData = {
                vehicle_info: data.vehicle_info, // customerId|vehicleId (Denormalização de leitura)
                service_date: data.service_date,
                total_value: Number(data.total_value),
                description: data.description,
                status: data.status,
            };
            
            try {
                if (osId) {
                    if (hasVehicleChanged) {
                         // Se o veículo mudou: Deleta do veículo antigo e adiciona ao novo.
                        const [origCustomerId, origVehicleId] = originalVehicleId.split('|');
                        const originalPath = getServiceOrderCollectionPath(origCustomerId, origVehicleId);
                        
                        // 1. Deleta a OS antiga
                        await deleteDoc(doc(db, originalPath, osId));
                        
                        // 2. Adiciona a OS ao novo veículo (com um novo ID de documento)
                        await addDoc(collection(db, osColPath), {
                            ...finalData,
                            created_at: serverTimestamp(),
                            updated_at: serverTimestamp()
                        });

                    } else {
                        // Veículo não mudou: Apenas atualiza o documento existente.
                         await updateDoc(doc(db, osColPath, osId), {
                            ...finalData,
                            updated_at: serverTimestamp()
                        });
                    }

                } else {
                    // Novo cadastro
                    await addDoc(collection(db, osColPath), {
                        ...finalData,
                        created_at: serverTimestamp(),
                        updated_at: serverTimestamp()
                    });
                }
                showMessage(`Ordem de Serviço salva com sucesso!`, 'success');
                resetForm();
            } catch (error) {
                console.error(`Erro ao tentar ${action.toLowerCase()} OS:`, error);
                showMessage(`Erro ao ${action.toLowerCase()} OS. Verifique o console.`, "error");
            }
        }

        async function deleteServiceOrder(id, vehicleInfo) {
            const [customerId, vehicleId] = vehicleInfo.split('|');
            const osColPath = getServiceOrderCollectionPath(customerId, vehicleId);
            if (!osColPath) return;

            if (!window.confirm(`Tem certeza que deseja excluir esta Ordem de Serviço (OS ID: ${id})?`)) return;

            try {
                await deleteDoc(doc(db, osColPath, id));
                showMessage(`Ordem de Serviço excluída com sucesso.`, 'success');
            } catch (error) {
                console.error("Erro ao deletar Ordem de Serviço:", error);
                showMessage("Erro ao deletar OS. Verifique o console.", "error");
            }
        }
        
        // --- Funções de Manipulação da UI ---

        function renderServiceOrders(orders) {
            osList.innerHTML = '';
            if (orders.length === 0) {
                noOrdersMsg.classList.remove('d-none');
            } else {
                noOrdersMsg.classList.add('d-none');
                
                orders.forEach(os => {
                    const vehicleKey = `${os.customer_id}_${os.vehicle_id}`;
                    const vehicle = vehicleCache[vehicleKey];
                    const customer = customerCache[os.customer_id];
                    
                    const vehicleDisplay = vehicle ? `${vehicle.plate} (${vehicle.make} ${vehicle.model})` : 'Veículo Desconhecido';
                    const customerDisplay = customer ? customer.name : 'Cliente Desconhecido';
                    
                    const statusMap = {
                        'pending': { text: 'Pendente', class: 'status-pending' },
                        'progress': { text: 'Em Progresso', class: 'status-progress' },
                        'completed': { text: 'Concluída', class: 'status-completed' }
                    };
                    const statusInfo = statusMap[os.status] || { text: 'Desconhecido', class: '' };
                    
                    const dateDisplay = new Date(os.service_date).toLocaleDateString('pt-BR');
                    const valueDisplay = os.total_value.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                    
                    const card = document.createElement('div');
                    card.className = `os-card list-group-item list-group-item-action py-3 mb-2 ${statusInfo.class}`;
                    
                    // Escapar strings para uso no HTML
                    const descEscaped = os.description.replace(/'/g, "\\'");
                    
                    card.innerHTML = `
                        <div class="d-flex align-items-start justify-content-between">
                            <div class="d-flex flex-column w-100">
                                <span class="badge rounded-pill bg-dark mb-1 text-uppercase small">${statusInfo.text}</span>
                                <h3 class="fs-5 fw-bold mb-1 text-primary">${valueDisplay} - OS de ${dateDisplay}</h3>
                                
                                <p class="mb-1 small text-dark">
                                    <span class="fw-semibold">Veículo:</span> ${vehicleDisplay}
                                </p>
                                <p class="mb-2 small text-secondary">
                                    <span class="fw-semibold">Cliente:</span> ${customerDisplay}
                                </p>
                                <p class="mb-0 small fst-italic text-wrap">${os.description.substring(0, 100)}${os.description.length > 100 ? '...' : ''}</p>
                            </div>
                            <div class="btn-group flex-shrink-0 ms-3" role="group">
                                <button onclick="editServiceOrder('${os.id}', '${os.vehicle_info}', '${os.service_date}', '${os.total_value}', '${descEscaped}', '${os.status}')"
                                        class="btn btn-outline-primary btn-sm" title="Editar">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                                      <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.105l-4 1a.5.5 0 0 1-.65-.65l1-4a.5.5 0 0 1 .105-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 9.5-1-.26 1-.26 3.5-3.5 1 1z"/>
                                    </svg>
                                </button>
                                <button onclick="deleteServiceOrder('${os.id}', '${os.vehicle_info}')"
                                        class="btn btn-outline-danger btn-sm" title="Excluir">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                      <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                                      <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    `;
                    osList.appendChild(card);
                });
            }
        }

        window.editServiceOrder = (id, vehicleInfo, serviceDate, totalValue, description, status) => {
            document.getElementById('os-id').value = id;
            document.getElementById('os-vehicle-id').value = vehicleInfo; // Armazena a chave original (customer|vehicle)
            document.getElementById('service-date').value = serviceDate;
            document.getElementById('total-value').value = totalValue;
            document.getElementById('description').value = description;
            document.getElementById('status-select').value = status;
            
            // Seleciona o veículo correto no dropdown
            vehicleSelect.value = vehicleInfo;
            
            formTitle.textContent = 'Editar Ordem de Serviço';
            submitButton.textContent = 'Salvar Alterações';
            cancelEditButton.classList.remove('d-none');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        window.resetForm = () => {
            document.getElementById('service-order-form').reset();
            document.getElementById('os-id').value = '';
            document.getElementById('os-vehicle-id').value = ''; // Limpa a chave original
            document.getElementById('status-select').value = 'pending'; // Padrão
            vehicleSelect.value = ''; // Reseta a seleção
            
            formTitle.textContent = 'Nova Ordem de Serviço';
            submitButton.textContent = 'Salvar OS';
            cancelEditButton.classList.add('d-none');
        }
        
        // --- Event Listeners e Inicialização ---

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const selectedVehicle = vehicleSelect.value;
            
            if (!selectedVehicle) {
                showMessage("Selecione um veículo.", "error");
                return;
            }

            const data = {
                vehicle_info: selectedVehicle,
                service_date: document.getElementById('service-date').value.trim(),
                total_value: document.getElementById('total-value').value.trim(),
                description: document.getElementById('description').value.trim(),
                status: document.getElementById('status-select').value,
            };
            
            if (!data.service_date || !data.total_value || !data.description) {
                showMessage("Todos os campos marcados com * são obrigatórios.", "error");
                return;
            }

            await saveServiceOrder(data);
        });

        async function initializeFirebase() {
            try {
                const app = initializeApp(firebaseConfig);
                db = getFirestore(app);
                auth = getAuth(app);
                
                if (initialAuthToken) {
                    await signInWithCustomToken(auth, initialAuthToken);
                } else {
                    await signInAnonymously(auth);
                }

                onAuthStateChanged(auth, (user) => {
                    if (user) {
                        userId = user.uid;
                        userIdDisplay.textContent = userId;
                        isAuthReady = true;
                        // O primeiro passo é carregar clientes e veículos
                        loadCustomersAndVehicles(); 
                    } else {
                        userId = null;
                        isAuthReady = true; 
                        userIdDisplay.textContent = 'Anônimo';
                    }
                });

            } catch (error) {
                console.error("Erro na inicialização do Firebase:", error);
                showMessage("Erro ao conectar ao banco de dados. Verifique a configuração.", "error");
            }
        }
        
        // Expõe funções ao escopo global para o HTML
        window.deleteServiceOrder = deleteServiceOrder; 
        window.editServiceOrder = window.editServiceOrder; 
        window.resetForm = resetForm;

        document.addEventListener('DOMContentLoaded', initializeFirebase);

        // Adiciona o script do Bootstrap 5 ao final para garantir que o DOM esteja pronto
        const bootstrapScript = document.createElement('script');
        bootstrapScript.src = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js";
        document.head.appendChild(bootstrapScript);

    </script>
</body>
</html>