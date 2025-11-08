# 🧪 Documentação dos Testes Unitários - Pastelaria API

Esta documentação descreve a suíte completa de testes unitários criada para a API da Pastelaria, cobrindo todos os requisitos do Back-end Challenge.

## 📁 Estrutura dos Testes

```
tests/
├── Feature/                          # Testes de funcionalidades (HTTP requests)
│   ├── CustomerControllerTest.php    # Testes do controlador de clientes
│   ├── ProductControllerTest.php     # Testes do controlador de produtos
│   └── PurchaseOrderControllerTest.php # Testes do controlador de pedidos
├── Unit/                             # Testes unitários (lógica isolada)
│   ├── ModelTest.php                 # Testes dos modelos
│   ├── ModelRelationshipsTest.php    # Testes de relacionamentos
│   ├── PurchaseOrderEmailTest.php    # Testes do sistema de email
│   └── SoftDeleteTest.php            # Testes de soft delete
├── ExampleTest.php                   # Teste de exemplo
└── TestCase.php                      # Classe base dos testes
```

## 🎯 Cobertura de Requisitos

### ✅ **Validações Implementadas**

#### **CustomerControllerTest.php**
- ✅ Email único entre clientes
- ✅ Campos obrigatórios (nome, email)
- ✅ Formato válido de email
- ✅ Validação de tamanhos máximos
- ✅ CRUDL completo (Create, Read, Update, Delete, List)
- ✅ Paginação e filtros
- ✅ Soft delete

#### **ProductControllerTest.php**
- ✅ Foto obrigatória (base64)
- ✅ Preço obrigatório e maior que zero
- ✅ Validação de formato de imagem
- ✅ CRUDL completo
- ✅ Atualização de imagens
- ✅ Soft delete

#### **PurchaseOrderControllerTest.php**
- ✅ Relacionamentos válidos (customer_id, product_id)
- ✅ Disparo de email após criação
- ✅ CRUDL completo
- ✅ Filtros por cliente e produto
- ✅ Soft delete

### ✅ **Relacionamentos Testados**

#### **ModelRelationshipsTest.php**
- ✅ Cliente tem muitos pedidos (1:N)
- ✅ Cliente tem muitos produtos através de pedidos (N:M via pivot)
- ✅ Produto tem muitos pedidos (1:N)
- ✅ Produto tem muitos clientes através de pedidos (N:M via pivot)
- ✅ Pedido pertence a cliente (N:1)
- ✅ Pedido pertence a produto (N:1)
- ✅ Relacionamentos com soft deletes
- ✅ Eager loading automático

### ✅ **Sistema de Email Testado**

#### **PurchaseOrderEmailTest.php**
- ✅ Mailable pode ser construído
- ✅ Job é disparado na criação do pedido
- ✅ Email é enviado para o cliente
- ✅ Tratamento de erro (cliente sem email)
- ✅ Conteúdo correto do email
- ✅ Configuração de retry do job
- ✅ Múltiplos emails funcionam

### ✅ **Soft Delete Testado**

#### **SoftDeleteTest.php**
- ✅ Todos os modelos implementam soft delete
- ✅ Registros ficam ocultos em consultas normais
- ✅ Registros podem ser restaurados
- ✅ Force delete remove permanentemente
- ✅ Relacionamentos funcionam com soft delete
- ✅ Consultas específicas (onlyTrashed, withTrashed)

### ✅ **Modelos Testados**

#### **ModelTest.php**
- ✅ Criação com dados válidos
- ✅ Atributos fillable corretos
- ✅ Cast de tipos correto
- ✅ Timestamps automáticos
- ✅ Traits implementadas (SoftDeletes, HasFactory, FilterableTrait)
- ✅ Nomes de tabelas corretos
- ✅ Factories funcionais

## 🏃‍♂️ Como Executar os Testes

### **Executar todos os testes:**
```bash
docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit
```

### **Executar testes específicos:**
```bash
# Testes de Feature (HTTP)
docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit tests/Feature/

# Testes Unitários
docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit tests/Unit/

# Teste específico
docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit tests/Feature/CustomerControllerTest.php
```

### **Executar teste específico por método:**
```bash
docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit tests/Feature/CustomerControllerTest.php --filter test_store_creates_customer_with_valid_data
```

## 📊 Estatísticas de Cobertura

### **Testes por Categoria:**

| Categoria | Testes | Descrição |
|-----------|--------|-----------|
| **Controllers** | 45+ | Testes de CRUDL para todos os módulos |
| **Validações** | 25+ | Email único, campos obrigatórios, formatos |
| **Relacionamentos** | 15+ | Todas as associações entre modelos |
| **Email** | 12+ | Sistema completo de envio de emails |
| **Soft Delete** | 15+ | Funcionalidade de exclusão suave |
| **Modelos** | 20+ | Estrutura e comportamento dos modelos |

### **Total: 130+ testes implementados**

## 🔧 Configuração dos Testes

### **TestCase Base:**
- ✅ DatabaseTransactions para isolamento
- ✅ Migrations automáticas
- ✅ Configuração de ambiente de teste

### **PHPUnit Configuration:**
- ✅ Ambiente configurado para testes
- ✅ Cache e Queue em modo síncrono
- ✅ Bootstrap automático

## 🎨 Padrões Utilizados

### **Nomenclatura:**
- ✅ Métodos em inglês: `test_method_does_something`
- ✅ Descritivos e específicos
- ✅ Seguindo convenções PSR

### **Estrutura:**
- ✅ Arrange, Act, Assert pattern
- ✅ Um conceito por teste
- ✅ Testes independentes

### **Assertions:**
- ✅ Specific assertions (assertEquals, assertTrue, etc.)
- ✅ Database assertions (seeInDatabase, notSeeInDatabase)
- ✅ JSON structure assertions

## ✨ Funcionalidades Testadas

### **Validação de Dados:**
- [x] Email único para clientes
- [x] Campos obrigatórios
- [x] Tipos de dados corretos
- [x] Limites de tamanho
- [x] Formatos válidos (email, base64)

### **CRUD Operations:**
- [x] Create com dados válidos
- [x] Read individual e listagem
- [x] Update parcial e completo
- [x] Delete (soft delete)
- [x] Paginação e filtros

### **Business Rules:**
- [x] Produto deve ter foto
- [x] Preço deve ser maior que zero
- [x] Email enviado após criação do pedido
- [x] Relacionamentos funcionam corretamente

### **Error Handling:**
- [x] Validação de entrada
- [x] Recursos não encontrados (404)
- [x] Dados inválidos (422)
- [x] Constraints de banco de dados

## 🚀 Benefícios da Suíte de Testes

1. **Confiabilidade:** Garante que todas as funcionalidades funcionam como esperado
2. **Regressão:** Detecta quebras quando código é modificado
3. **Documentação:** Serve como documentação viva do comportamento esperado
4. **Refatoração:** Permite mudanças no código com segurança
5. **Qualidade:** Força boas práticas de desenvolvimento

## 📝 Próximos Passos

Para melhorar ainda mais a suíte de testes, considere:

1. **Testes de Performance:** Medir tempo de resposta dos endpoints
2. **Testes de Carga:** Simular múltiplos usuários simultâneos
3. **Testes de Integração:** Testar fluxos completos end-to-end
4. **Cobertura de Código:** Usar ferramentas como PHPUnit Coverage
5. **Continuous Integration:** Integrar com GitHub Actions ou similar

---

Esta suíte de testes garante que a API da Pastelaria atende a todos os requisitos do challenge e mantém alta qualidade de código! 🎉