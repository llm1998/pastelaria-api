# 🥟 Pastelaria API

[![PHP](https://img.shields.io/badge/PHP-8.1%2B-blue.svg)](https://php.net/)
[![Lumen](https://img.shields.io/badge/Lumen-10.x-orange.svg)](https://lumen.laravel.com/)
[![Docker](https://img.shields.io/badge/Docker-Compose-blue.svg)](https://docs.docker.com/compose/)
[![Tests](https://img.shields.io/badge/Tests-20%20Essential-green.svg)](#testes)

API RESTful para gerenciamento de pedidos de uma pastelaria, desenvolvida com **Lumen** (Laravel micro-framework) seguindo as melhores práticas de desenvolvimento.

## 📋 Sobre o Projeto

Esta API foi desenvolvida como parte de um Back-end Challenge e contempla o gerenciamento completo de:

- **👥 Clientes** - Cadastro, consulta, atualização e remoção
- **🍽️ Produtos** - Gestão de cardápio com fotos em base64
- **📦 Pedidos** - Sistema de pedidos com envio automático de email

### 🎯 Principais Funcionalidades

- ✅ **CRUD completo** para todos os módulos
- ✅ **Validações robustas** (email único, dados obrigatórios)
- ✅ **Upload de imagens** via base64
- ✅ **Sistema de email** automático após criação do pedido
- ✅ **Soft Delete** em todos os modelos
- ✅ **Relacionamentos** bem estruturados
- ✅ **Dockerização** completa
- ✅ **Testes essenciais** otimizados (20 testes críticos)

## 🏗️ Arquitetura

### **Stack Tecnológica:**
- **Backend:** PHP 8.1+ / Lumen 10.x
- **Banco de dados:** MariaDB 10.11
- **Servidor web:** Nginx
- **Container:** Docker + Docker Compose
- **Email:** Mailpit (desenvolvimento)
- **Queue:** Database driver com worker

### **Arquitetura dos Containers:**

| Container | Função | Porta | Descrição |
|-----------|--------|-------|-----------|
| **php-fpm** | Backend API | - | Executa o código PHP/Lumen, processa requisições da API |
| **nginx** | Servidor Web | 8080 | Proxy reverso, serve arquivos estáticos e roteia para PHP-FPM |
| **mariadb** | Banco de Dados | 3306 | Armazena dados de clientes, produtos e pedidos |
| **mailpit** | Email Testing | 8025/1025 | Captura emails enviados para visualização em desenvolvimento |
| **queue-worker** | Processamento | - | Processa jobs em background (envio de emails) |

### **Fluxo de Comunicação:**
```
Cliente → Nginx (8080) → PHP-FPM → MariaDB (3306)
                    ↓
              Queue Worker → Mailpit (8025)
```

### **Estrutura do Projeto:**
```
pastelaria-api/
├── app/
│   ├── Http/Controllers/     # Controllers da API
│   ├── Models/              # Modelos Eloquent
│   ├── Mail/                # Classes de email
│   ├── Jobs/                # Jobs para queue
│   └── Services/            # Serviços auxiliares
├── database/
│   ├── migrations/          # Migrações do banco
│   ├── factories/           # Factories para testes
│   └── seeders/             # Seeders com dados iniciais
├── tests/
│   ├── Feature/             # Testes de API/HTTP
│   └── Unit/                # Testes unitários
├── docker/                  # Configurações Docker
└── routes/web.php           # Definição das rotas
```

## 🚀 Como Executar o Projeto

### **Pré-requisitos:**
- Docker Desktop instalado
- Docker Compose
- Git

### **1. Clone o repositório:**
```bash
git clone <seu-repositorio>
cd pastelaria-api
```

### **2. Configure o ambiente:**
```bash
# Copie o arquivo de ambiente (se necessário)
cp .env.example .env
```

### **3. Suba os containers:**
```bash
docker-compose up -d
```

**O que acontece ao executar este comando:**
- 🐘 **PHP-FPM** - Inicia o interpretador PHP com extensões necessárias
- 🌐 **Nginx** - Configura servidor web e proxy para PHP-FPM
- 🗄️ **MariaDB** - Cria banco de dados e usuário configurados
- 📧 **Mailpit** - Inicia servidor SMTP para captura de emails
- ⚙️ **Queue Worker** - Inicia processamento de jobs em background

### **4. Execute as migrações e seeders:**
```bash
# Instalar dependências
docker exec -t pastelaria-api-php-fpm-1 composer install

# Executar migrações
docker exec -t pastelaria-api-php-fpm-1 php artisan migrate

# Executar seeders (produtos pré-cadastrados)
docker exec -t pastelaria-api-php-fpm-1 php artisan db:seed
```

### **5. Acesse a aplicação:**
- **API:** http://localhost:8080
- **Mailpit (emails):** http://localhost:8025
- **Banco de dados:** localhost:3306

## 📡 Endpoints da API

### **Clientes (`/customers`)**
```http
GET    /customers           # Listar clientes
POST   /customers           # Criar cliente
GET    /customers/{id}      # Buscar cliente específico
PUT    /customers/{id}      # Atualizar cliente
DELETE /customers/{id}      # Remover cliente (soft delete)
```

**Parâmetros de listagem (`GET /customers`):**
- `query` - Busca textual em nome e email (ex: `?query=name%3DJoão`)
- `per_page` - Itens por página (ex: `?per_page=15`)
- `page` - Página atual (ex: `?page=2`)
- Filtros por campo: `name=João&email=joao@example.com`
- Ordenação: `order[column]%3Dcreated_at&order[direction]%3Ddesc`

**Exemplo:** `GET /customers?query=name%3DTaylor&order[column]%3Dcreated_at&order[direction]%3Ddesc&per_page=10`

### **Produtos (`/products`)**
```http
GET    /products            # Listar produtos
POST   /products            # Criar produto (com foto base64)
GET    /products/{id}       # Buscar produto específico
PUT    /products/{id}       # Atualizar produto
DELETE /products/{id}       # Remover produto (soft delete)
```

**Parâmetros de listagem (`GET /products`):**
- `query` - Busca textual em nome (ex: `?query=name%3DPastel`)
- `per_page` - Itens por página (ex: `?per_page=15`)
- `page` - Página atual (ex: `?page=2`)
- Filtros por campo: `name=Pastel&price=5.50`
- Ordenação: `order[column]%3Dprice&order[direction]%3Dasc`

**Exemplo:** `GET /products?query=name%3DPastel&order[column]%3Dprice&order[direction]%3Dasc&per_page=10`

### **Pedidos (`/purchase-orders`)**
```http
GET    /purchase-orders     # Listar pedidos
POST   /purchase-orders     # Criar pedido (dispara email automático)
GET    /purchase-orders/{id} # Buscar pedido específico
PUT    /purchase-orders/{id} # Atualizar pedido
DELETE /purchase-orders/{id} # Remover pedido (soft delete)
```

**Parâmetros de listagem (`GET /purchase-orders`):**
- `per_page` - Itens por página (ex: `?per_page=15`)
- `page` - Página atual (ex: `?page=2`)
- `customerId` - Filtrar por cliente específico (ex: `?customerId=1`)
- `productId` - Filtrar por produto específico (ex: `?productId=2`)
- Ordenação: `order[column]%3Dcreated_at&order[direction]%3Ddesc`

**Exemplo:** `GET /purchase-orders?query=customerId%3D1&order[column]%3Dcreated_at&order[direction]%3Ddesc&per_page=10`

## 📝 Exemplos de Uso

### **Listar Clientes com Filtros:**
```bash
# Buscar clientes por nome
curl --location --globoff 'http://localhost:8080/customers?query=name%3DJoão' \
--header 'Accept: application/json'

# Buscar por nome específico e ordenar por data de criação
curl --location --globoff 'http://localhost:8080/customers?query=name%3DTaylor&order[column]%3Dcreated_at&order[direction]%3Ddesc' \
--header 'Accept: application/json'

# Paginação com 10 itens por página
curl --location --globoff 'http://localhost:8080/customers?per_page=10&page=2' \
--header 'Accept: application/json'

# Filtros combinados
curl --location --globoff 'http://localhost:8080/customers?query=name%3DJoão&order[column]%3Dname&order[direction]%3Dasc&per_page=5' \
--header 'Accept: application/json'
```

### **Listar Produtos com Filtros:**
```bash
# Buscar produtos por nome
curl --location --globoff 'http://localhost:8080/products?query=name%3DPastel' \
--header 'Accept: application/json'

# Ordenar por preço crescente
curl --location --globoff 'http://localhost:8080/products?order[column]%3Dprice&order[direction]%3Dasc' \
--header 'Accept: application/json'

# Filtrar por nome específico
curl --location --globoff 'http://localhost:8080/products?query=name%3DPastel%20de%20Carne' \
--header 'Accept: application/json'

# Exemplo completo com query, ordenação e paginação
curl --location --globoff 'http://localhost:8080/products?query=name%3DPastel&order[column]%3Dprice&order[direction]%3Dasc&per_page=10' \
--header 'Accept: application/json'

# Exemplo com catupiry
curl --location --globoff 'http://localhost:8080/products?query=name%3Dcatupiry&per_page=10&page=1' \
--header 'Accept: application/json'
```

### **Listar Pedidos com Filtros:**
```bash
# Filtrar pedidos por cliente
curl --location --globoff 'http://localhost:8080/purchase-orders?query=customerId%3D1' \
--header 'Accept: application/json'

# Filtrar por produto e ordenar por data
curl --location --globoff 'http://localhost:8080/purchase-orders?query=productId%3D2&order[column]%3Dcreated_at&order[direction]%3Ddesc' \
--header 'Accept: application/json'

# Combinar filtros
curl --location --globoff 'http://localhost:8080/purchase-orders?query=customerId%3D1&order[column]%3Dcreated_at&order[direction]%3Ddesc&per_page=10' \
--header 'Accept: application/json'
```

### **Criar Cliente:**
```bash
curl --location 'http://localhost:8080/customers' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--data '{
    "name": "João Silva",
    "email": "joao@example.com",
    "phone": "11999999999",
    "address": "Rua das Flores, 123",
    "birthdate": "1990-01-01",
    "neighborhood": "Centro",
    "zipcode": "12345-678"
}'
```

### **Criar Produto:**
```bash
curl --location 'http://localhost:8080/products' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--data '{
    "name": "Pastel de Carne",
    "price": 5.50,
    "photo": "data:image/jpeg;base64,/9j/4AAQSkZJRgABA..."
}'
```

### **Criar Pedido:**
```bash
curl --location 'http://localhost:8080/purchase-orders' \
--header 'Content-Type: application/json' \
--header 'Accept: application/json' \
--data '{
    "customerId": 1,
    "productId": 1
}'
```

## 🗄️ Estrutura do Banco de Dados

### **Tabela `customers`:**
- `id`, `name`, `email` (unique), `phone`, `address`, `birthdate`, `neighborhood`, `zipcode`
- `created_at`, `updated_at`, `deleted_at`

### **Tabela `products`:**
- `id`, `name`, `price`, `photo`
- `created_at`, `updated_at`, `deleted_at`

### **Tabela `purchase_orders`:**
- `id`, `customer_id` (FK), `product_id` (FK)
- `created_at`, `updated_at`, `deleted_at`

### **Relacionamentos:**
- Cliente → Pedidos (1:N)
- Produto → Pedidos (1:N)
- Cliente ↔ Produtos (N:M através de pedidos)

## 🧪 Testes

O projeto possui **20 testes essenciais** otimizados que cobrem todos os pontos críticos da aplicação:

### **Estrutura dos Testes (20 testes):**

#### **🔧 Testes de Feature (14 testes):**
- **CustomerController** (5 testes): CRUD, validação de email único, paginação, soft delete, filtros
- **ProductController** (5 testes): CRUD, validação de preço/imagem, paginação, soft delete
- **PurchaseOrderController** (4 testes): Criação, relacionamentos, validações, soft delete

#### **🧪 Testes Unitários (6 testes):**
- **CoreFunctionalityTest** (6 testes): Relacionamentos, soft delete, email dispatch, factories, constraints

### **Executar todos os testes:**
```bash
docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit
```

### **Executar testes específicos:**
```bash
# Testes de Feature (API/HTTP)
docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit tests/Feature/

# Testes Unitários
docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit tests/Unit/

# Classe específica
docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit tests/Feature/CustomerControllerTest.php

# Teste específico
docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit --filter test_store_creates_customer_with_valid_data
```

### **Cobertura dos Testes:**
- ✅ **CRUD Completo:** Create, Read, Update, Delete para todos os modelos
- ✅ **Validações Críticas:** Email único, preço válido, imagem obrigatória
- ✅ **Soft Delete:** Exclusão lógica em todos os modelos
- ✅ **Relacionamentos:** Associações entre Customer, Product e PurchaseOrder
- ✅ **Sistema de Email:** Dispatch automático e conteúdo correto
- ✅ **Paginação:** Listagem com controle de páginas
- ✅ **Filtros:** Busca e filtros nos endpoints

**📊 Veja a documentação completa dos testes em:** [`TESTS_README.md`](TESTS_README.md)

## 📧 Sistema de Email

Após cada criação de pedido, um email é enviado automaticamente para o cliente contendo:

- Detalhes do pedido (ID, data)
- Informações do produto (nome, preço)
- Dados do cliente
- Template responsivo em HTML

**Desenvolvimento:** Emails são capturados pelo Mailpit (http://localhost:8025)

## 🔧 Comandos Úteis

### **Container Management:**
```bash
# Subir containers
docker-compose up -d

# Parar containers
docker-compose down

# Ver logs
docker-compose logs -f

# Ver logs de um container específico
docker-compose logs -f php-fpm    # Backend PHP
docker-compose logs -f nginx      # Servidor web
docker-compose logs -f mariadb    # Banco de dados
docker-compose logs -f mailpit    # Email testing
docker-compose logs -f queue-worker # Processamento background

# Acessar containers
docker exec -it pastelaria-api-php-fpm-1 bash        # Container PHP
docker exec -it pastelaria-api-nginx-1 bash          # Container Nginx
docker exec -it pastelaria-api-mariadb-1 bash        # Container MariaDB

# Status dos containers
docker-compose ps

# Reiniciar containers específicos
docker-compose restart php-fpm
docker-compose restart queue-worker
```

### **Comandos por Container:**

#### **PHP-FPM (Backend):**
```bash
# Instalar dependências
docker exec -t pastelaria-api-php-fpm-1 composer install

# Limpar cache
docker exec -t pastelaria-api-php-fpm-1 php artisan cache:clear

# Executar testes
docker exec -t pastelaria-api-php-fpm-1 php vendor/bin/phpunit
```

#### **MariaDB (Banco de Dados):**
```bash
# Acessar banco via CLI
docker exec -it pastelaria-api-mariadb-1 mysql -u user -p pastelaria

# Backup do banco
docker exec pastelaria-api-mariadb-1 mysqldump -u user -ppassword pastelaria > backup.sql

# Restaurar backup
docker exec -i pastelaria-api-mariadb-1 mysql -u user -ppassword pastelaria < backup.sql
```

#### **Queue Worker (Jobs):**
```bash
# Reiniciar worker
docker exec -t pastelaria-api-php-fpm-1 php artisan queue:restart

# Ver status das filas
docker exec -t pastelaria-api-php-fpm-1 php artisan queue:work --once

# Listar jobs falhados
docker exec -t pastelaria-api-php-fpm-1 php artisan queue:failed
```

### **Artisan Commands:**
```bash
# Executar migrações
docker exec -t pastelaria-api-php-fpm-1 php artisan migrate

# Executar seeders
docker exec -t pastelaria-api-php-fpm-1 php artisan db:seed

# Reiniciar queue
docker exec -t pastelaria-api-php-fpm-1 php artisan queue:restart

# Limpar cache
docker exec -t pastelaria-api-php-fpm-1 php artisan cache:clear
```

## 🛠️ Tecnologias Utilizadas

| Tecnologia | Versão | Propósito |
|------------|--------|-----------|
| **PHP** | 8.1+ | Linguagem backend |
| **Lumen** | 10.x | Framework micro |
| **MariaDB** | 10.11 | Banco de dados |
| **Nginx** | Latest | Servidor web |
| **Docker** | Latest | Containerização |
| **Composer** | 2.x | Gerenciador de dependências |
| **PHPUnit** | 10.x | Framework de testes |
| **Mailpit** | Latest | Captura de emails (dev) |

## 📞 Contato

- **Desenvolvedor:** Lucas Ledier Morel
- **Email:** lucas_lmorel@hotmail.com
- **LinkedIn:** https://www.linkedin.com/in/lucas-ledier-morel-912115124/
- **GitHub:** [\[llm1998\]](https://github.com/llm1998)

---

**🚀 Projeto desenvolvido com foco em qualidade, boas práticas e escalabilidade!**
