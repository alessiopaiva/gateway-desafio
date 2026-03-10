# Multi Gateway Payment API

API RESTful para gerenciamento de pagamentos utilizando múltiplos gateways.

Projeto desenvolvido em **Laravel 10**, utilizando **Docker**, **MySQL** e **arquitetura multi-gateway com fallback automático**.

---

# Tecnologias

- Laravel 10
- PHP 8.2
- MySQL
- Docker
- Nginx
- Laravel Sanctum
- PHPUnit

---

# Arquitetura

A aplicação utiliza **Strategy Pattern** para integração com gateways.

Fluxo de pagamento:

TransactionController  
→ PaymentService  
→ GatewayManager  
→ Gateway1  
→ Gateway2 (fallback)

Se o primeiro gateway falhar, o sistema automaticamente tenta o próximo.

---

# Estrutura do projeto

app/
- Controllers
- Services
- Gateways
- Models

database/
- migrations
- seeders

tests/
- Feature

docker/
- nginx

---

# Rodando o projeto

### 1️⃣ Clonar repositório

git clone https://github.com/seuusuario/multigateway-payment-api

cd multigateway-payment-api

---

### 2️⃣ Subir containers

docker-compose up -d --build

---

### 3️⃣ Instalar dependências

docker exec -it laravel_app composer install

---

### 4️⃣ Configurar ambiente

copiar `.env.example`

cp .env.example .env

---

### 5️⃣ Rodar migrations

php artisan migrate --seed

---

# Endpoints principais

## Autenticação

POST /api/login

---

## Produtos

GET /api/products  
POST /api/products  
PUT /api/products/{id}  
DELETE /api/products/{id}

---

## Compras

POST /api/purchase

---

## Transações

GET /api/transactions  
GET /api/transactions/{id}

---

## Reembolso

POST /api/transactions/{id}/refund

---

## Gateways

PATCH /api/gateways/{id}/toggle  
PATCH /api/gateways/{id}/priority

---

# Gateways Mock

Rodar:

docker run -p 3001:3001 -p 3002:3002 matheusprotzen/gateways-mock

Gateway1

http://localhost:3001

Gateway2

http://localhost:3002

---

# Testes

Rodar:

php artisan test

---

# Usuário inicial

email:

admin@email.com

senha:

123456

role:

ADMIN