# API de Fretes e Transportadoras

Este projeto é uma **API REST para gerenciamento e cálculo de fretes**, desenvolvida com foco em **boas práticas de backend**, organização de código e escalabilidade.

A aplicação permite **consultar transportadoras, simular valores de frete e gerenciar informações logísticas**, simulando um cenário comum de sistemas de e-commerce e marketplaces.

---

## 🎯 Objetivo do Projeto

* Centralizar regras de cálculo de frete
* Expor endpoints REST para consumo por outros sistemas
* Simular integrações com transportadoras
* Demonstrar arquitetura backend aplicada a problemas reais

---

## 🛠️ Tecnologias Utilizadas

* **PHP**
* **Laravel**
* **MySQL / PostgreSQL**
* **API REST**
* **JSON**
* **MVC Architecture**

---

## 📂 Estrutura do Projeto

```text
api-transportadoras/
│
├── app/
│   ├── Controllers/
│   ├── Models/
│   └── Services/
│
├── routes/
│   └── api.php
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── tests/
└── README.md
```

---

## 🔧 Funcionalidades principais

* Cadastro de transportadoras
* Consulta de transportadoras disponíveis
* Simulação de frete por:

  * peso
  * distância
  * valor do pedido
* Retorno padronizado em JSON
* Validação de dados de entrada

---

## 🔌 Exemplos de endpoints

### 🔹 Listar transportadoras

```http
GET /api/transportadoras
```

### 🔹 Simular frete

```http
POST /api/frete/calcular
```

#### Payload de exemplo:

```json
{
  "peso": 5,
  "distancia": 120,
  "valor_pedido": 250
}
```

#### Resposta:

```json
{
  "transportadora": "Transportes XPTO",
  "valor_frete": 38.50,
  "prazo_dias": 4
}
```

---

## ▶️ Como executar o projeto

### 1️⃣ Clonar o repositório

```bash
git clone https://github.com/seu-usuario/api-transportadoras.git
```

### 2️⃣ Instalar dependências

```bash
composer install
```

### 3️⃣ Configurar o ambiente

```bash
cp .env.example .env
php artisan key:generate
```

Configure o banco de dados no `.env`.

---

### 4️⃣ Rodar migrations

```bash
php artisan migrate
```

---

### 5️⃣ Iniciar o servidor

```bash
php artisan serve
```

---

## 🧪 Testes

```bash
php artisan test
```

---

## 🔐 Segurança e boas práticas

* Validação de requests
* Separação de responsabilidades (Controller / Service)
* Código preparado para autenticação futura
* Estrutura pronta para testes automatizados

---

## 🚀 Possíveis melhorias futuras

* Autenticação com JWT
* Integração real com APIs de transportadoras
* Cache de cálculos frequentes
* Versionamento de API
* Documentação com Swagger / OpenAPI
* Deploy em ambiente cloud (AWS / Azure)

---

## 🧠 Aprendizados demonstrados

Este projeto demonstra:

* Criação de APIs REST
* Modelagem de regras de negócio
* Arquitetura backend escalável
* Organização de código em Laravel
* Pensamento de **system design aplicado**

---

## 👤 Autor

Felipe

Projeto desenvolvido para fins de estudo e demonstração de habilidades em backend.
