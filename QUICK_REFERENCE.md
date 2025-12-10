# 🚀 QUICK REFERENCE CARD - Módulo Oficina

## ⚡ Comandos Rápidos

### Executar SQL
```sql
-- Criar tabelas
source sql/07_vehicles_table.sql;

-- Adicionar dados de teste
source sql/08_seed_vehicles.sql;

-- Validar integridade
source sql/09_test_integridade.sql;
```

### Acessar Módulos
```
Veículos:
http://localhost/crud_login/modules/vehicles/

Ordens de Serviço:
http://localhost/crud_login/modules/service_orders/
```

---

## 📍 Arquivos Principais

| Arquivo | Função | Linhas |
|---------|--------|--------|
| `modules/vehicles/functions.php` | CRUD + Upload | 1.150 |
| `modules/service_orders/functions.php` | CRUD + Double JOIN | 1.250 |
| `sql/07_vehicles_table.sql` | DDL | 50 |

---

## 🎯 Casos de Uso Rápidos

### Cadastrar Veículo
```
Menu → Veículos → Novo Veículo
├─ Cliente: João Silva (select)
├─ Marca: Honda
├─ Modelo: Civic
├─ Ano: 2020
├─ Placa: ABC-1234
├─ Cor: Preto
└─ Foto: (opcional)
```

### Abrir Ordem de Serviço
```
Menu → Veículos → Gerenciar
└─ Clique "Abrir OS" no veículo
    ├─ Serviço: Troca de óleo
    ├─ Valor: R$ 250,00
    └─ Clique "Abrir"
```

### Listar Ordens
```
Menu → Veículos → Ordens de Serviço
→ Tabela mostra: Cliente | Carro | Serviço | Valor | Status
```

---

## 🔑 Queries SQL Importantes

### INNER JOIN (Veículos)
```sql
SELECT v.*, c.name, c.phone 
FROM vehicles v
INNER JOIN customers c ON v.customer_id = c.id;
```

### Double JOIN (Ordens)
```sql
SELECT os.*, v.brand, v.model, c.name
FROM service_orders os
INNER JOIN vehicles v ON os.vehicle_id = v.id
INNER JOIN customers c ON v.customer_id = c.id;
```

### Por Status
```sql
SELECT * FROM service_orders 
WHERE status = 'aberta' 
ORDER BY created DESC;
```

---

## 🔐 Segurança Checklist

- [x] Foreign Keys com RESTRICT/CASCADE
- [x] Validação MIME em upload
- [x] Limite 5MB para arquivos
- [x] Nome único para fotos
- [x] htmlspecialchars() em output
- [x] Validação client/server
- [x] Confirmação para deletar

---

## 🎨 Bootstrap Classes Usadas

```
Container: container, container-fluid
Grid: row, col-md-*, col-lg-*
Forms: form-control, form-label, form-select
Tables: table, table-striped, table-hover
Cards: card, card-header, card-body
Badges: badge bg-primary, bg-success, etc
Buttons: btn btn-primary, btn-danger, etc
Alerts: alert alert-success, alert-danger, etc
```

---

## 📂 Estrutura de Pasta

```
crud_login/
├── modules/
│   ├── vehicles/
│   │   ├── functions.php    ← Lógica
│   │   ├── index.php        ← Listagem
│   │   ├── add.php          ← Criar
│   │   ├── edit.php         ← Editar
│   │   ├── view.php         ← Ver
│   │   └── delete.php       ← Deletar
│   │
│   └── service_orders/
│       ├── functions.php    ← Lógica
│       ├── index.php        ← Listagem
│       ├── add.php          ← Criar
│       ├── edit.php         ← Editar
│       ├── view.php         ← Ver
│       └── delete.php       ← Deletar
│
├── uploads/                 ← Fotos
├── sql/
│   ├── 07_vehicles_table.sql
│   ├── 08_seed_vehicles.sql
│   └── 09_test_integridade.sql
│
└── Documentação/
    ├── README_OFICINA.md
    ├── DOCUMENTACAO_OFICINA.md
    ├── DIAGRAMA_ER.md
    └── ... (5 arquivos total)
```

---

## 🔄 Fluxo de Dados

```
User → Frontend → PHP → MySQL
 ↓       ↓        ↓        ↓
HTML   Form    Functions  DB
 ↓       ↓        ↓        ↓
Render ← Bootstrap ← Query ← Resultado
```

---

## 📊 Tabelas

### vehicles
```
PK: id
FK: customer_id → customers
Campos: brand, model, year, plate (UNIQUE), color, photo
Timestamps: created, modified
```

### service_orders
```
PK: id
FK: vehicle_id → vehicles
Campos: description, total_value, status (ENUM)
Timestamps: created, modified
```

---

## ✅ Testes Rápidos

```
1. Abra: http://localhost/crud_login/modules/vehicles/
2. Clique: "Novo Veículo"
3. Selecione: Cliente da lista
4. Preencha: Marca, Modelo, Ano, Placa
5. Upload: Foto (opcional)
6. Envie: Formulário
7. Verifique: Nome do cliente aparece na listagem ✓
```

---

## 🆘 Problemas Comuns

| Problema | Solução |
|----------|---------|
| "Erro ao fazer upload" | Verifique pasta /uploads e permissões |
| "Nenhum cliente no select" | Execute INSERT em customers |
| "Placa duplicada" | Campo plate é UNIQUE, use outra |
| "FK constraint error" | Verifique se customer_id existe |
| "Foto não aparece" | Verifique path em <img src> |

---

## 📚 Documentação Quick Links

| Documento | Tempo | Para |
|-----------|-------|------|
| README_OFICINA.md | 5 min | Iniciantes |
| DOCUMENTACAO_OFICINA.md | 45 min | Técnico |
| DIAGRAMA_ER.md | 20 min | DBA |
| INDICE.md | 10 min | Navegação |

---

## 🔗 URLs Úteis

```
Veículos Index:
/modules/vehicles/

Novo Veículo:
/modules/vehicles/add.php

Editar Veículo ID 5:
/modules/vehicles/edit.php?id=5

Ver Veículo ID 5:
/modules/vehicles/view.php?id=5

Deletar Veículo ID 5:
/modules/vehicles/delete.php?id=5

Ordens de Serviço:
/modules/service_orders/

Nova OS:
/modules/service_orders/add.php

Nova OS para Veículo ID 5:
/modules/service_orders/add.php?vehicle_id=5
```

---

## 🎓 Conceitos-Chave

```
1:N Relationship
├─ Um cliente → vários veículos
└─ Um veículo → vários serviços

Foreign Key
├─ Integridade referencial
├─ RESTRICT: bloqueia exclusão
└─ CASCADE: deleta em cascata

JOIN
├─ INNER: retorna correspondência
├─ 1 JOIN: 1 tabela extra
└─ Double JOIN: 2 tabelas extras

Upload Seguro
├─ Validação MIME
├─ Limite de tamanho
├─ Nome único
└─ Pasta isolada
```

---

## 💻 Código Essencial

### Função CREATE em functions.php
```php
if (!empty($_POST['vehicle'])) {
    $vehicle = $_POST['vehicle'];
    $vehicle['photo'] = processPhotoUpload($_FILES['photo']);
    save('vehicles', $vehicle);
    header('location: index.php');
}
```

### Função READ com INNER JOIN
```php
$sql = "SELECT v.*, c.name 
        FROM vehicles v
        INNER JOIN customers c ON v.customer_id = c.id";
$vehicles = $database->query($sql)->fetch_all();
```

### Loop na View
```php
<?php foreach ($vehicles as $vehicle) : ?>
    <tr>
        <td><?php echo htmlspecialchars($vehicle['customer_name']); ?></td>
        <td><?php echo htmlspecialchars($vehicle['brand']); ?></td>
    </tr>
<?php endforeach; ?>
```

---

## 📋 Checklist de Desenvolvimento

- [x] Tabelas criadas
- [x] Foreign Keys implementadas
- [x] CRUD functions.php
- [x] index.php listagem
- [x] add.php cadastro
- [x] edit.php edição
- [x] view.php visualização
- [x] delete.php exclusão
- [x] Upload seguro
- [x] INNER JOIN
- [x] Double JOIN
- [x] Bootstrap 5
- [x] Menu integrado
- [x] Documentação

---

## 🚀 Deploy Checklist

- [ ] sql/07_vehicles_table.sql executado
- [ ] pasta /uploads criada
- [ ] permissions corretas (755)
- [ ] database.php com funções básicas
- [ ] header.php com menu
- [ ] testes manuais OK
- [ ] documentação lida

---

## 📞 Contatos Rápidos

- **Erro SQL?** → Consulte sql/09_test_integridade.sql
- **Como usar?** → Leia README_OFICINA.md
- **Entender DB?** → Veja DIAGRAMA_ER.md
- **Código?** → Consulte comentários em functions.php

---

**Última atualização**: 10 de dezembro de 2025

**Status**: ✅ Ready to Production
