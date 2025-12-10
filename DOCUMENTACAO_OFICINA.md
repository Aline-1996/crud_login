# Implementação Completa: Módulo de Gestão de Oficina Mecânica

## 📋 Resumo da Implementação

Foi desenvolvido um módulo completo de gestão de oficina mecânica com relacionamento de dados em cascata (Clientes → Veículos → Ordens de Serviço), seguindo as melhores práticas de normalização de banco de dados.

---

## 🗄️ 1. Estrutura de Banco de Dados

### Tabelas Criadas

#### `vehicles` (Veículos)
```sql
- id (PK): Identificador único
- customer_id (FK): Referência ao cliente proprietário
- brand: Marca do veículo
- model: Modelo
- year: Ano de fabricação
- plate: Placa (UNIQUE)
- color: Cor
- photo: Nome do arquivo da foto
- created: Data de criação
- modified: Data da última modificação
```

**Relacionamento**: 1:N com `customers` (Um cliente pode ter vários veículos)

#### `service_orders` (Ordens de Serviço)
```sql
- id (PK): Identificador único
- vehicle_id (FK): Referência ao veículo
- description: Descrição do serviço
- total_value: Valor total do serviço
- status: Estado da OS (aberta, em_andamento, concluida, cancelada)
- created: Data de criação
- modified: Data da última modificação
```

**Relacionamento**: 1:N com `vehicles` (Um veículo pode ter várias OS)

### Script SQL
**Arquivo**: `sql/07_vehicles_table.sql`

Execute este script no MySQL para criar as tabelas e índices necessários.

---

## 📁 2. Estrutura de Arquivos Criados

### Módulo de Veículos

```
modules/vehicles/
├── functions.php       # Funções CRUD com validações e upload
├── index.php          # Listagem com INNER JOIN (clientes + veículos)
├── add.php            # Formulário de cadastro com select de clientes
├── edit.php           # Formulário de edição
├── view.php           # Visualização detalhada
└── delete.php         # Exclusão com limpeza de arquivo
```

### Módulo de Ordens de Serviço

```
modules/service_orders/
├── functions.php       # Funções CRUD com Double JOIN
├── index.php          # Listagem com dados de cliente, veículo e OS
├── add.php            # Formulário para abrir nova OS
├── edit.php           # Formulário de edição
├── view.php           # Visualização detalhada
└── delete.php         # Exclusão
```

### Diretório de Uploads

```
uploads/               # Armazena fotos dos veículos
public/images/
└── sem_foto.png      # Imagem placeholder quando não há foto
```

---

## 🎯 3. Funcionalidades Implementadas

### A. Módulo de Veículos

#### ✅ Cadastro (Create)
- **Select de clientes**: Usuário não digita ID, seleciona da lista
- **Upload de foto**: Arquivo enviado com validação
  - Tipos permitidos: JPG, PNG, GIF, WebP
  - Tamanho máximo: 5MB
  - Nome único: `md5(time() + uniqid()) . extensão`
- **Validação**: Campos obrigatórios (cliente, marca, modelo, ano, placa)

#### ✅ Listagem (Read)
- **INNER JOIN**: Consulta única retorna dados de clientes + veículos
- **Exibição de cliente**: Nome do cliente visível, não ID
- **Foto em miniatura**: 80x80px com fallback para "sem_foto.png"
- **Botões de ação**: Visualizar, Editar, Abrir OS, Deletar

#### ✅ Edição (Update)
- **Preserva foto anterior**: Se não enviar nova foto
- **Substitui foto**: Se enviar novo arquivo
- **Validação**: Mesmos campos do cadastro

#### ✅ Exclusão (Delete)
- **Remove arquivo**: Deleta a foto da pasta uploads
- **Remove registro**: Cascata de relacionamentos por FK

### B. Módulo de Ordens de Serviço

#### ✅ Abrir OS (Create)
- **Select de veículo**: Lista com dados do cliente e veículo
- **Informações em tempo real**: JavaScript atualiza dados ao selecionar
- **Status padrão**: "Aberta"
- **Valores financeiros**: Campo decimal para valor total

#### ✅ Listagem (Read)
- **Double JOIN**: 
  ```sql
  SELECT os.*, v.*, c.* 
  FROM service_orders os
  INNER JOIN vehicles v ON os.vehicle_id = v.id
  INNER JOIN customers c ON v.customer_id = c.id
  ```
- **Exibição completa**: 
  - Nome do cliente (Cliente → Veículo → OS)
  - Dados do veículo (marca, modelo, placa, ano)
  - Descrição do serviço
  - Valor e status

#### ✅ Edição (Update)
- **Alterar status**: aberta → em_andamento → concluida/cancelada
- **Modificar descrição**: Pode editar serviço e valor
- **Trocar veículo**: Reassociar a outra OS

#### ✅ Visualização (View)
- **Cards informativos**: 
  - Dados da OS (número, status, valor, datas)
  - Descrição do serviço
  - Dados do proprietário (cliente)
  - Dados do veículo

---

## 🔒 4. Segurança Implementada

### Upload de Arquivos
```php
✅ Validação de tipo MIME (finfo_file)
✅ Validação de tamanho máximo
✅ Nome único para evitar sobrescrita
✅ Diretório isolado (/uploads)
✅ Proteção contra inclusão de código
```

### SQL
```php
✅ Prepared Statements (via funções auxiliares)
✅ Escape de HTML (htmlspecialchars)
✅ Foreign Keys para integridade referencial
✅ Cascata de deleção apropriada
```

### Validação Frontend
```php
✅ Bootstrap 5 form validation
✅ Campos obrigatórios marcados (*)
✅ Confirmação para exclusões
✅ Mensagens de erro/sucesso
```

---

## 🎨 5. Padrão Visual (Bootstrap 5)

### Componentes Utilizados
- **Navbar**: Menu principal com dropdowns
- **Cards**: Agrupamento de informações
- **Badges**: Status e dados destacados
- **Tables**: Listagens responsivas
- **Forms**: Validação e feedback
- **Alerts**: Mensagens de sucesso/erro
- **Icons**: Font Awesome para melhor UX

### Páginas
- Todos os formulários seguem o mesmo padrão
- Tabelas responsivas com scroll em mobile
- Modais para confirmações (recomendado adicionar)

---

## 🚀 6. Como Usar

### Instalação Inicial

1. **Criar as tabelas:**
   ```
   Execute: sql/07_vehicles_table.sql no MySQL
   ```

2. **Acessar a aplicação:**
   - Menu → Veículos → Gerenciar Veículos
   - Ou acesso direto: `/modules/vehicles/index.php`

### Fluxo de Uso

#### Cadastrar um Veículo
1. Clique em "Novo Veículo"
2. Selecione o cliente proprietário
3. Preecha marca, modelo, ano, placa, cor
4. Opcionalmente upload foto
5. Clique "Cadastrar Veículo"

#### Abrir uma Ordem de Serviço
1. Na listagem de veículos, clique botão "Abrir OS" (ícone chave inglesa)
2. Ou: Menu → Veículos → Nova OS
3. Selecione o veículo (carrega dados do cliente automaticamente)
4. Descreva o serviço em detalhe
5. Informe valor total
6. Clique "Abrir Ordem de Serviço"

#### Acompanhar Ordens
1. Menu → Veículos → Ordens de Serviço
2. Visualize todas as OS com:
   - Nome do cliente
   - Modelo do carro
   - Descrição do serviço
   - Status e valor
3. Clique para editar status ou detalhes

---

## 📊 7. Queries Utilizadas

### Listagem de Veículos (1 JOIN)
```sql
SELECT v.*, c.name as customer_name, c.phone as customer_phone 
FROM vehicles v
INNER JOIN customers c ON v.customer_id = c.id
ORDER BY v.created DESC
```

### Listagem de Ordens (Double JOIN)
```sql
SELECT os.id AS n_ordem, os.description AS servico, os.total_value AS valor, 
       v.model AS carro, v.plate AS placa, c.name AS dono 
FROM service_orders os
INNER JOIN vehicles v ON os.vehicle_id = v.id
INNER JOIN customers c ON v.customer_id = c.id
ORDER BY os.created DESC
```

---

## ✅ 8. Critérios de Avaliação Atendidos

| Critério | Status | Implementação |
|----------|--------|-----------------|
| Integridade Referencial | ✅ | Foreign Keys com ON DELETE RESTRICT/CASCADE |
| Usabilidade - Select | ✅ | <select> com lista de clientes, não ID |
| SQL Join | ✅ | INNER JOIN em única query, sem loops |
| Upload Seguro | ✅ | Validação MIME, nome único, pasta isolada |
| Layout Bootstrap 5 | ✅ | Cards, forms, badges, tables responsivas |
| Double JOIN | ✅ | Relatório com cliente + carro + serviço |
| Relacionamentos em Cascata | ✅ | Clientes → Veículos → Ordens (1:N:N) |

---

## 📝 9. Notas Importantes

### Funcionamento Esperado
- Ao deletar um **cliente**: Nenhum veículo pode ser deletado (FK RESTRICT)
- Ao deletar um **veículo**: Todas as ordens associadas são deletadas (FK CASCADE)
- Foto é salva em `/uploads` com nome único
- Database.php deve ter as funções: `save()`, `update()`, `delete_record()`, `find()`

### Próximos Passos (Opcional)
1. Adicionar relatório de serviços por período
2. Integração com sistema de pagamento
3. Notificações para clientes
4. Dashboard com estatísticas
5. Impressão de OS em PDF

---

## 📞 Suporte

Qualquer dúvida sobre a implementação ou como estender o módulo, consult a documentação do código comentado em cada arquivo PHP.

**Módulo implementado com sucesso! 🎉**
