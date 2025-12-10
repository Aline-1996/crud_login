# 📊 Diagrama Entidade-Relacionamento (ER)

## Estrutura Implementada

```
┌─────────────────────────────────────────────────────────┐
│                      RELACIONAMENTOS                      │
│                      EM CASCATA                           │
└─────────────────────────────────────────────────────────┘


┏━━━━━━━━━━━━━━━━━━━━━━━━━┓
┃      CUSTOMERS          ┃  (Raiz da Árvore)
┃      (Clientes)         ┃
┣━━━━━━━━━━━━━━━━━━━━━━━━━┫
┃ id (PK)                 ┃
┃ name                    ┃
┃ cpf                     ┃
┃ birthdate               ┃
┃ sex                     ┃
┃ address                 ┃
┃ hood                    ┃
┃ number                  ┃
┃ complement              ┃
┃ zip_code                ┃
┃ city                    ┃
┃ state                   ┃
┃ phone                   ┃
┃ mobile                  ┃
┃ created                 ┃
┃ modified                ┃
┗━━━━━━━━━━━━━━━━━━━━━━━━━┛
           │
           │ 1:N
           │ (1 cliente pode ter N veículos)
           │ ON DELETE: RESTRICT
           │ ON UPDATE: CASCADE
           ▼
┏━━━━━━━━━━━━━━━━━━━━━━━━━┓
┃      VEHICLES           ┃  (Galho da Árvore)
┃      (Veículos)         ┃
┣━━━━━━━━━━━━━━━━━━━━━━━━━┫
┃ id (PK)                 ┃
┃ customer_id (FK) ◄──────┼── Referencia customers
┃ brand                   ┃
┃ model                   ┃
┃ year                    ┃
┃ plate (UNIQUE)          ┃
┃ color                   ┃
┃ photo                   ┃
┃ created                 ┃
┃ modified                ┃
┗━━━━━━━━━━━━━━━━━━━━━━━━━┛
           │
           │ 1:N
           │ (1 veículo pode ter N ordens)
           │ ON DELETE: CASCADE
           │ ON UPDATE: CASCADE
           ▼
┏━━━━━━━━━━━━━━━━━━━━━━━━┓
┃   SERVICE_ORDERS        ┃  (Folha da Árvore)
┃  (Ordens de Serviço)    ┃
┣━━━━━━━━━━━━━━━━━━━━━━━━┫
┃ id (PK)                 ┃
┃ vehicle_id (FK) ◄───────┼── Referencia vehicles
┃ description             ┃
┃ total_value             ┃
┃ status (ENUM)           ┃
┃ created                 ┃
┃ modified                ┃
┗━━━━━━━━━━━━━━━━━━━━━━━━┛
```

---

## Índices Implementados

```sql
┌─ vehicles
│  ├─ PRIMARY KEY (id)
│  └─ INDEX idx_vehicle_customer (customer_id) ◄── Otimiza JOINs
│
└─ service_orders
   ├─ PRIMARY KEY (id)
   ├─ INDEX idx_service_vehicle (vehicle_id) ◄── Otimiza JOINs
   └─ INDEX idx_service_status (status) ◄── Filtros por status
```

---

## Fluxo de Dados

### 1. Cadastro de Veículo
```
Cliente seleciona em SELECT
        ↓
PHP valida customer_id em DB
        ↓
Insere em vehicles (com FK)
        ↓
Retorna successo/erro
```

### 2. Listagem de Veículos (INNER JOIN)
```
Frontend solicita /modules/vehicles/index.php
        ↓
PHP executa:
    SELECT v.*, c.name, c.phone
    FROM vehicles v
    INNER JOIN customers c ON v.customer_id = c.id
        ↓
Uma única query retorna:
    Dados do veículo + Nome do cliente
        ↓
Renderiza tabela com imagem
```

### 3. Abrir Ordem de Serviço
```
URL: add.php?vehicle_id=5
        ↓
JavaScript lê data-* attributes
        ↓
Exibe: Cliente + Carro + Placa
        ↓
User preenche descrição e valor
        ↓
Insere em service_orders (com FK para vehicle_id)
```

### 4. Listagem de Ordens (Double JOIN)
```
Frontend solicita /modules/service_orders/index.php
        ↓
PHP executa:
    SELECT os.*, v.brand, v.model, v.plate, c.name
    FROM service_orders os
    INNER JOIN vehicles v ON os.vehicle_id = v.id
    INNER JOIN customers c ON v.customer_id = c.id
        ↓
Uma única query retorna:
    Dados da OS + Dados do veículo + Dados do cliente
        ↓
Renderiza tabela com informações consolidadas
```

---

## Integridade Referencial

### Cenário 1: Deletar Cliente
```
DELETE FROM customers WHERE id = 1
        ↓
MySQL verifica: Existem veículos com customer_id = 1?
        ↓
SIM → ON DELETE: RESTRICT
        ↓
❌ ERRO: "Cannot delete row - Foreign key constraint fails"
        ↓
Resultado: Cliente NÃO é deletado
```

### Cenário 2: Deletar Veículo
```
DELETE FROM vehicles WHERE id = 5
        ↓
MySQL verifica: Existem ordens com vehicle_id = 5?
        ↓
SIM → ON DELETE: CASCADE
        ↓
✅ Deleta veículo E todas suas ordens
        ↓
Também deleta arquivo de foto do servidor
```

### Cenário 3: Inserir Veículo Inválido
```
INSERT INTO vehicles (customer_id=999, ...)
        ↓
MySQL verifica: Existe customer com id = 999?
        ↓
NÃO → Foreign Key constraint
        ↓
❌ ERRO: "Foreign key constraint fails"
        ↓
Resultado: Inserção é bloqueada
```

---

## Performance das Queries

### Query 1: Listar Veículos (1 JOIN)
```sql
SELECT v.*, c.name, c.phone 
FROM vehicles v
INNER JOIN customers c ON v.customer_id = c.id
WHERE v.created DESC
```

**Índices utilizados**:
- ✅ PRIMARY KEY (vehicles.id)
- ✅ INDEX (vehicles.customer_id)

**Tempo estimado**: O(log n)

### Query 2: Listar Ordens (Double JOIN)
```sql
SELECT os.*, v.brand, v.model, c.name
FROM service_orders os
INNER JOIN vehicles v ON os.vehicle_id = v.id
INNER JOIN customers c ON v.customer_id = c.id
ORDER BY os.created DESC
```

**Índices utilizados**:
- ✅ PRIMARY KEY (service_orders.id)
- ✅ INDEX (service_orders.vehicle_id)
- ✅ INDEX (vehicles.customer_id)

**Tempo estimado**: O(log n)

### Query 3: Filtrar por Status
```sql
SELECT * FROM service_orders
WHERE status = 'concluida'
ORDER BY created DESC
```

**Índices utilizados**:
- ✅ INDEX (service_orders.status)

**Tempo estimado**: O(log n)

---

## Normalização de Dados

### ❌ O Que EVITAR (Redundância)
```
Tabela service_orders (ERRADO):
┌──────────────────────────┐
│ id | vehicle_id | customer_id |  (redundante!)
│ 1  |     5      |      12     │
│ 2  |     5      |      12     │  (repetindo dados)
│ 3  |     7      |      15     │
└──────────────────────────┘

Problema: Se mudar de cliente, precisa atualizar
         em DUAS tabelas (vehicles E service_orders)
```

### ✅ O Que IMPLEMENTAMOS (Normalizado)
```
Tabela vehicles:
┌────────────────────┐
│ id | customer_id    │  (FK para clientes)
│ 5  |      12        │
│ 7  |      15        │
└────────────────────┘
        ↑
        │ Referência única
        │
Tabela service_orders:
┌────────────────────┐
│ id | vehicle_id     │  (FK para veículos)
│ 1  |      5         │
│ 2  |      5         │
│ 3  |      7         │
└────────────────────┘

Benefício: Inserir uma vez, modificar uma vez
          Sistema garante consistência via FK
```

---

## Casos de Uso Implementados

### Use Case 1: Cadastrar Novo Veículo
```
┌─ user seleciona cliente ─────→ vehicles INSERT com FK
└─ user faz upload foto ────────→ arquivo em /uploads
└─ user clica "Cadastrar" ─────→ banco registra + arquivo salvo
```

### Use Case 2: Consultar Veículos do Cliente
```
user clica "João Silva"
        ↓
Frontend já tem nome do cliente (INNER JOIN)
        ↓
Mostra todos seus veículos em uma tabela
```

### Use Case 3: Abrir Ordem de Serviço
```
user clica "Abrir OS" em Honda Civic
        ↓
Carrega página com:
  - Cliente: João Silva (pré-preenchido)
  - Carro: Honda Civic (pré-preenchido)
  - Placa: ABC-1234 (pré-preenchido)
        ↓
user só precisa descrever o serviço e valor
```

### Use Case 4: Relatório de Ordens
```
user acessa "Ordens de Serviço"
        ↓
Backend executa Double JOIN
        ↓
Uma única tabela mostra:
  - Cliente | Carro | Serviço | Valor | Status
```

---

## Comparação: Com vs Sem JOIN

### ❌ SEM JOIN (Ineficiente)
```php
// Listar veículos
$vehicles = query("SELECT * FROM vehicles");

foreach ($vehicles as $v) {
    // DENTRO DO LOOP - Query extra!
    $customer = query("SELECT name FROM customers WHERE id = " . $v['customer_id']);
    // Resultado: N+1 problema (muitas queries)
}
```
**Problema**: Se houver 1000 veículos = 1001 queries (1 + 1000)

### ✅ COM JOIN (Eficiente)
```php
// Uma única query
$vehicles = query("
    SELECT v.*, c.name
    FROM vehicles v
    INNER JOIN customers c ON v.customer_id = c.id
");

// Já vem tudo junto
foreach ($vehicles as $v) {
    echo $v['name']; // Cliente já está aqui
}
```
**Benefício**: Apenas 1 query, independente de quantos veículos

---

## Diagrama de Estados (Status OS)

```
        ┌─────────────────────────────┐
        │      Ordem Criada           │
        │       "aberta"              │
        └──────────────┬──────────────┘
                       │
                       ▼
        ┌─────────────────────────────┐
        │   Iniciou o Serviço         │
        │    "em_andamento"           │
        └──────────────┬──────────────┘
                       │
            ┌──────────┴──────────┐
            ▼                     ▼
  ┌──────────────────┐  ┌──────────────────┐
  │  Finalizado      │  │ Cancelado        │
  │  "concluida"     │  │ "cancelada"      │
  └──────────────────┘  └──────────────────┘
```

---

## Checklist de Validação

- [x] Tabelas criadas
- [x] Foreign Keys funcionando
- [x] Índices criados
- [x] INNER JOIN implementado
- [x] Double JOIN implementado
- [x] Cascata de deleção funcionando
- [x] Upload seguro
- [x] Validação de integridade
- [x] Sem redundância de dados
- [x] Performance otimizada

---

**Estrutura pronta para produção! ✅**
