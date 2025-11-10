# Testes da API Pastelaria# 🧪 Documentação dos Testes Unitários - Pastelaria API



Este projeto possui **20 testes essenciais** que cobrem os principais pontos críticos da aplicação.Esta documentação descreve a suíte completa de testes unitários criada para a API da Pastelaria, cobrindo todos os requisitos do Back-end Challenge.



## Estrutura dos Testes## 📁 Estrutura dos Testes



### 🔧 Testes de Feature (14 testes)```

tests/

#### CustomerController (5 testes)├── Feature/                          # Testes de funcionalidades (HTTP requests)

- ✅ **Criação de cliente** - Valida dados obrigatórios e persistência│   ├── CustomerControllerTest.php    # Testes do controlador de clientes

- ✅ **Validação de email duplicado** - Impede criação com email existente│   ├── ProductControllerTest.php     # Testes do controlador de produtos

- ✅ **Paginação** - Testa listagem com paginação correta│   └── PurchaseOrderControllerTest.php # Testes do controlador de pedidos

- ✅ **Soft delete** - Verifica exclusão lógica de clientes├── Unit/                             # Testes unitários (lógica isolada)

- ✅ **Filtro de busca** - Testa funcionalidade de pesquisa│   ├── ModelTest.php                 # Testes dos modelos

│   ├── ModelRelationshipsTest.php    # Testes de relacionamentos

#### ProductController (5 testes)│   ├── PurchaseOrderEmailTest.php    # Testes do sistema de email

- ✅ **Criação de produto** - Valida dados e imagem base64 obrigatórios│   └── SoftDeleteTest.php            # Testes de soft delete

- ✅ **Validação de preço** - Impede preços negativos ou zero├── ExampleTest.php                   # Teste de exemplo

- ✅ **Validação de imagem** - Exige imagem base64 válida└── TestCase.php                      # Classe base dos testes

- ✅ **Paginação** - Testa listagem com paginação```

- ✅ **Soft delete** - Verifica exclusão lógica de produtos

## 🎯 Cobertura de Requisitos

#### PurchaseOrderController (4 testes)

- ✅ **Criação de pedido** - Valida relacionamentos obrigatórios### ✅ **Validações Implementadas**

- ✅ **Validação de cliente** - Impede pedidos com cliente inválido

- ✅ **Relacionamentos** - Testa carregamento de customer e product#### **CustomerControllerTest.php**

- ✅ **Soft delete** - Verifica exclusão lógica de pedidos- ✅ Email único entre clientes

- ✅ Campos obrigatórios (nome, email)

### 🧪 Testes Unitários (6 testes)- ✅ Formato válido de email

- ✅ Validação de tamanhos máximos

#### CoreFunctionalityTest- ✅ CRUDL completo (Create, Read, Update, Delete, List)

- ✅ **Relacionamentos dos modelos** - Testa associações Customer, Product, PurchaseOrder- ✅ Paginação e filtros

- ✅ **Soft Delete** - Verifica funcionamento em todos os modelos- ✅ Soft delete

- ✅ **Dispatch de email** - Confirma envio automático ao criar pedido

- ✅ **Conteúdo do email** - Valida subject e destinatário corretos#### **ProductControllerTest.php**

- ✅ **Factories dos modelos** - Testa criação via factory pattern- ✅ Foto obrigatória (base64)

- ✅ **Validação e constraints** - Verifica regras de unicidade de email- ✅ Preço obrigatório e maior que zero

- ✅ Validação de formato de imagem

## Executar Testes- ✅ CRUDL completo

- ✅ Atualização de imagens

### Todos os testes- ✅ Soft delete

```bash

docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit#### **PurchaseOrderControllerTest.php**

```- ✅ Relacionamentos válidos (customer_id, product_id)

- ✅ Disparo de email após criação

### Com documentação- ✅ CRUDL completo

```bash- ✅ Filtros por cliente e produto

docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit --testdox- ✅ Soft delete

```

### ✅ **Relacionamentos Testados**

### Testes específicos

```bash#### **ModelRelationshipsTest.php**

# Apenas testes de feature- ✅ Cliente tem muitos pedidos (1:N)

docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit tests/Feature- ✅ Cliente tem muitos produtos através de pedidos (N:M via pivot)

- ✅ Produto tem muitos pedidos (1:N)

# Apenas testes unitários- ✅ Produto tem muitos clientes através de pedidos (N:M via pivot)

docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit tests/Unit- ✅ Pedido pertence a cliente (N:1)

- ✅ Pedido pertence a produto (N:1)

# Classe específica- ✅ Relacionamentos com soft deletes

docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit tests/Feature/CustomerControllerTest.php- ✅ Eager loading automático

```

### ✅ **Sistema de Email Testado**

## Cobertura dos Testes

#### **PurchaseOrderEmailTest.php**

### ✅ Funcionalidades Cobertas- ✅ Mailable pode ser construído

- **CRUD completo** - Create, Read, Update, Delete para todos os modelos- ✅ Job é disparado na criação do pedido

- **Validações críticas** - Email único, preço válido, imagem obrigatória- ✅ Email é enviado para o cliente

- **Soft Delete** - Exclusão lógica em todos os modelos- ✅ Tratamento de erro (cliente sem email)

- **Relacionamentos** - Associações entre Customer, Product e PurchaseOrder- ✅ Conteúdo correto do email

- **Sistema de Email** - Dispatch automático e conteúdo correto- ✅ Configuração de retry do job

- **Paginação** - Listagem com controle de páginas- ✅ Múltiplos emails funcionam

- **Filtros** - Busca e filtros nos endpoints

### ✅ **Soft Delete Testado**

### 🎯 Pontos Críticos Validados

- **Integridade de dados** - Constraints de banco e validações#### **SoftDeleteTest.php**

- **Business rules** - Regras de negócio essenciais- ✅ Todos os modelos implementam soft delete

- **API endpoints** - Respostas HTTP corretas- ✅ Registros ficam ocultos em consultas normais

- **Email notifications** - Sistema de notificação funcionando- ✅ Registros podem ser restaurados

- **Data persistence** - Persistência e recuperação de dados- ✅ Force delete remove permanentemente

- ✅ Relacionamentos funcionam com soft delete

## Estrutura de Arquivos- ✅ Consultas específicas (onlyTrashed, withTrashed)



```### ✅ **Modelos Testados**

tests/

├── Feature/#### **ModelTest.php**

│   ├── CustomerControllerTest.php    (5 testes)- ✅ Criação com dados válidos

│   ├── ProductControllerTest.php     (5 testes)- ✅ Atributos fillable corretos

│   └── PurchaseOrderControllerTest.php (4 testes)- ✅ Cast de tipos correto

├── Unit/- ✅ Timestamps automáticos

│   └── CoreFunctionalityTest.php     (6 testes)- ✅ Traits implementadas (SoftDeletes, HasFactory, FilterableTrait)

└── TestCase.php                      (Base class)- ✅ Nomes de tabelas corretos

```- ✅ Factories funcionais



## Notas Importantes## 🏃‍♂️ Como Executar os Testes



- **Database Migrations**: Usa `DatabaseMigrations` para ambiente limpo### **Executar todos os testes:**

- **Factories**: Utiliza emails únicos para evitar conflitos```bash

- **Soft Delete**: Verifica exclusão lógica sem `assertSoftDeleted()`docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit

- **Email Testing**: Testa dispatch via observer pattern```

- **Relacionamentos**: Valida eager loading automático

### **Executar testes específicos:**

---```bash

# Testes de Feature (HTTP)

**Total: 20 testes essenciais** cobrindo todos os pontos críticos da API Pastelaria.docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit tests/Feature/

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