# Plan Marketing Backend

API Laravel com **Hexagonal Architecture (Ports & Adapters)** para gerenciamento de projetos e tarefas.

## 🏗️ Arquitetura

Este projeto utiliza a **Hexagonal Architecture**, uma das arquiteturas mais robustas para aplicações Laravel, que separa o domínio da infraestrutura.

### Estrutura

```
app/
├── Domain/              # Lógica de negócio pura (independente do Laravel)
│   ├── Entities/        # Entidades de domínio
│   ├── Repositories/    # Interfaces (Ports)
│   └── Services/        # Serviços de domínio
│
├── Application/         # Casos de uso e orquestração
│   ├── DTOs/           # Data Transfer Objects
│   └── UseCases/        # Casos de uso
│
└── Infrastructure/       # Adaptadores (Laravel, Database, HTTP)
    ├── Persistence/     # Implementações de repositórios
    ├── Http/            # Controllers, Requests, Resources
    └── Providers/       # Service Providers
```

📖 **Documentação completa**: Veja [ARCHITECTURE.md](./ARCHITECTURE.md)

## 🚀 Endpoints da API

### Projects

- `GET /api/projects` - Lista todos os projetos com suas tarefas
- `POST /api/projects` - Cria um novo projeto

**Exemplo de criação:**
```json
{
  "name": "Meu Projeto"
}
```

### Tasks

- `GET /api/tasks` - Lista todas as tarefas com seus projetos
- `POST /api/tasks` - Cria uma nova tarefa
- `PATCH /api/tasks/{id}/toggle` - Alterna o status de conclusão
- `DELETE /api/tasks/{id}` - Exclui uma tarefa

**Exemplo de criação:**
```json
{
  "title": "Implementar funcionalidade X",
  "difficulty": "alta",
  "project_id": 1,
  "completed": false
}
```

## 🔧 Tecnologias

- **Laravel 10+**
- **PHP 8.2+**
- **MySQL 8.0**
- **Docker & Docker Compose**

## 📦 Instalação

1. Execute o Docker Compose:
```bash
docker-compose up -d
```

2. Execute as migrations:
```bash
docker-compose exec backend php artisan migrate
```

3. Acesse a API:
   - API: http://localhost:8000
   - Health Check: http://localhost:8000/api/health

## 🧪 Testes

```bash
docker-compose exec backend php artisan test
```

## 📚 Princípios da Arquitetura

### 1. Separação de Responsabilidades
- **Domain**: Lógica de negócio pura
- **Application**: Casos de uso
- **Infrastructure**: Adaptadores (HTTP, Database)

### 2. Dependency Inversion
- Interfaces no Domain (Ports)
- Implementações no Infrastructure (Adapters)
- Injeção de dependências via Service Container

### 3. Testabilidade
- Lógica de negócio testável sem o Laravel
- Repositórios mockáveis
- UseCases isolados

## 🔄 Fluxo de Dados

```
HTTP Request
    ↓
Controller (Infrastructure)
    ↓
UseCase (Application)
    ↓
Service (Domain)
    ↓
Repository Interface (Domain)
    ↓
Repository Implementation (Infrastructure)
    ↓
Entity (Domain)
    ↓
Resource (Infrastructure)
    ↓
JSON Response
```

## 📝 Validação

A API utiliza Form Requests do Laravel para validação:
- `StoreProjectRequest`
- `StoreTaskRequest`

## 🎯 Recursos

A API utiliza Eloquent Resources para formatação:
- `ProjectResource`
- `TaskResource`

## 🔐 Segurança

- Validação de entrada via Form Requests
- CSRF protection desabilitado para API
- CORS configurado

## 📖 Documentação Adicional

- [ARCHITECTURE.md](./ARCHITECTURE.md) - Documentação detalhada da arquitetura
- [Laravel Documentation](https://laravel.com/docs)
