# 🚗 Módulo de Gestão de Oficina Mecânica

**Status**: ✅ Implementação Completa

---

## ⚡ Quick Start (5 minutos)

### 1️⃣ Criar Banco de Dados
```sql
Abra phpMyAdmin ou MySQL Workbench
Execute: sql/07_vehicles_table.sql
```

### 2️⃣ (Opcional) Inserir Dados de Teste
```sql
Execute: sql/08_seed_vehicles.sql
Nota: Ajuste os customer_id conforme clientes existentes
```

### 3️⃣ Acessar a Aplicação
```
Menu Principal → Veículos → Gerenciar Veículos
ou
http://localhost/crud_login/modules/vehicles/
```

---

## 📋 O que foi Implementado

### 🚗 **Módulo Veículos**
- ✅ Cadastro com foto (upload seguro)
- ✅ Listagem com dados do cliente (INNER JOIN)
- ✅ Edição com preview de foto
- ✅ Exclusão com limpeza de arquivo
- ✅ Validação em todos os campos

### 🔧 **Módulo Ordens de Serviço**
- ✅ Abrir nova OS com veículo pré-selecionado
- ✅ Listagem com Double JOIN (cliente + carro + serviço)
- ✅ Controle de status (aberta → em_andamento → concluida)
- ✅ Edição e exclusão de ordens
- ✅ Valores e datas automatizados

### 🗄️ **Banco de Dados**
- ✅ 2 tabelas novas: `vehicles` e `service_orders`
- ✅ Foreign Keys com integridade referencial
- ✅ Índices para otimização
- ✅ Relacionamentos em cascata

---

## 📁 Arquivos Criados

### Banco de Dados
```
sql/07_vehicles_table.sql   (Tabelas e FK)
sql/08_seed_vehicles.sql    (Dados de teste)
```

### Módulos
```
modules/vehicles/
├── functions.php (Core CRUD)
├── index.php     (Listagem)
├── add.php       (Cadastro)
├── edit.php      (Edição)
├── view.php      (Visualização)
└── delete.php    (Exclusão)

modules/service_orders/
├── functions.php (Core CRUD + Double JOIN)
├── index.php     (Listagem)
├── add.php       (Abrir OS)
├── edit.php      (Edição)
├── view.php      (Visualização)
└── delete.php    (Exclusão)
```

### Estrutura
```
uploads/              (Fotos dos veículos)
public/images/        (Imagens estáticas)
└── sem_foto.png      (Placeholder)
```

### Documentação
```
DOCUMENTACAO_OFICINA.md  (Guia completo)
SUMARIO_CRIACAO.md       (Resumo técnico)
README.md                (Este arquivo)
```

---

## 🎯 Principais Features

### 1. Select de Clientes Automático
Ao cadastrar veículo, não precisa digitar ID:
```html
<select name="vehicle[customer_id]">
  <option value="1">João Silva (000.000.000-00)</option>
  <option value="2">Maria Santos (111.111.111-11)</option>
  ...
</select>
```

### 2. Upload Seguro
- ✅ Validação MIME (image/jpeg, image/png, etc)
- ✅ Limite 5MB
- ✅ Nome único: `md5(time()) + extensão`
- ✅ Pasta isolada: `/uploads`

### 3. INNER JOIN (Não repetir dados)
```sql
SELECT v.*, c.name, c.phone 
FROM vehicles v
INNER JOIN customers c ON v.customer_id = c.id
```
**Resultado**: Tabela mostra nome do cliente, não ID

### 4. Double JOIN (Relatório Completo)
```sql
SELECT os.*, v.brand, v.model, c.name
FROM service_orders os
INNER JOIN vehicles v ON os.vehicle_id = v.id
INNER JOIN customers c ON v.customer_id = c.id
```
**Resultado**: Uma linha com cliente + carro + serviço

---

## 🔐 Segurança

| Aspecto | Implementado |
|---------|-------------|
| Foreign Keys | ✅ RESTRICT em clientes, CASCADE em veículos |
| Upload MIME | ✅ Validação com finfo_file() |
| Tamanho arquivo | ✅ Máximo 5MB |
| Nome arquivo | ✅ md5(time()) para evitar colisão |
| HTML Escape | ✅ htmlspecialchars() em toda saída |
| Validação Form | ✅ Frontend + Backend |
| Pasta isolada | ✅ Uploads fora de document root |

---

## 🎨 Interface

- **Framework**: Bootstrap 5
- **Icons**: Font Awesome
- **Responsivo**: Mobile, Tablet, Desktop
- **Cards**: Agrupamento de informações
- **Badges**: Status colorido
- **Forms**: Validação real-time

---

## 📊 Exemplo de Uso

### Cenário: Atender Cliente

```
1. Recepciona: João Silva chegou com seu Honda Civic
   └─ Clica: Menu → Veículos → Gerenciar

2. Localiza: Procura "João Silva" na listagem
   └─ Vê: "Honda Civic" - "ABC-1234" com foto

3. Abre OS: Clica botão "Abrir OS" (chave inglesa)
   └─ Sistema já preencheu: Cliente = João, Veículo = Civic

4. Descreve: "Troca de óleo e filtro"
   └─ Informa: Valor = R$ 180,00

5. Acompanha: Menu → Veículos → Ordens de Serviço
   └─ Vê: Status "aberta" → "em_andamento" → "concluida"

6. Relatório: Gerente consulta todas as ordens
   └─ Vê: Cliente | Carro | Serviço | Valor | Status
```

---

## 🧪 Teste Rápido

### Testar Select de Clientes
1. Menu → Veículos → Novo Veículo
2. Clique no <select> - deve listar clientes
3. Selecione um cliente

### Testar Upload
1. No formulário de novo veículo
2. Clique "Escolher arquivo"
3. Selecione uma foto JPG/PNG
4. Submit - deve aparecer miniatura na listagem

### Testar Double JOIN
1. Cadastre um cliente, um veículo, e uma OS
2. Menu → Veículos → Ordens de Serviço
3. Verifique: uma linha mostra cliente + carro + serviço

---

## ⚙️ Configuração (Se Necessário)

### Mudar Limite de Upload
Em `modules/vehicles/functions.php`:
```php
$maxFileSize = 5 * 1024 * 1024; // Altere para tamanho desejado
```

### Adicionar Tipos de Arquivo
Em `modules/vehicles/functions.php`:
```php
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
// Adicione novos tipos conforme necessário
```

### Alterar Status de Ordem
Em `modules/service_orders/add.php`:
```php
<option value="aberta">Aberta</option>
// Modifique conforme fluxo da sua oficina
```

---

## 📞 Problemas Comuns

### "Erro ao fazer upload"
- [ ] Pasta `/uploads` existe e tem permissão 755?
- [ ] Arquivo é realmente imagem (JPG/PNG)?
- [ ] Arquivo < 5MB?

### "Nenhum cliente aparece no select"
- [ ] Existem clientes cadastrados em `customers`?
- [ ] Execute: `SELECT * FROM customers;`

### "Placa duplicada"
- [ ] Campo plate tem UNIQUE constraint
- [ ] Mude a placa para algo diferente

### "Erro de Foreign Key"
- [ ] Verifique se customer_id existe em `customers`
- [ ] Não tente deletar cliente com veículos

---

## 📚 Documentação Completa

Para detalhes técnicos completos:
- **DOCUMENTACAO_OFICINA.md** - Guia técnico completo
- **SUMARIO_CRIACAO.md** - Resumo de implementação
- Comentários no código PHP

---

## ✅ Checklist de Aprovação

- [x] Tabelas criadas com FK
- [x] CRUD de veículos funcionando
- [x] CRUD de ordens funcionando
- [x] Select de clientes (sem digitar ID)
- [x] Upload seguro com validação
- [x] Foto exibida em miniatura
- [x] INNER JOIN funcionando
- [x] Double JOIN funcionando
- [x] Bootstrap 5 aplicado
- [x] Menu integrado
- [x] Mensagens de erro/sucesso
- [x] Validação client/server

---

## 🚀 Próximas Melhorias

- Adicionar busca/filtro
- Implementar paginação
- Gerar PDF das ordens
- Dashboard com gráficos
- Agendamento de serviços
- Notificação por email
- Integração de pagamento

---

**Desenvolvido com ❤️ seguindo as melhores práticas**

Qualquer dúvida, consulte os arquivos de documentação ou o código comentado.

**Bom uso! 🎉**
