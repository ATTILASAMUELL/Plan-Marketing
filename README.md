# Plan Marketing

Aplicação completa de planejamento de marketing com backend Laravel e frontend Vue.js, gerenciada via Docker Compose.

## Estrutura do Projeto

- **plan-marketing-back-end**: API Laravel (PHP 8.2)
- **plan-marketing-front-end**: Aplicação Vue.js 3
- **MySQL**: Banco de dados
- **Redis**: Cache e sessões
- **Nginx**: Servidor web para o backend

## Pré-requisitos

- Docker
- Docker Compose

## Como executar

1. Clone o repositório (se aplicável)

2. Execute o Docker Compose:
```bash
docker-compose up -d
```

3. Acesse as aplicações:
   - Frontend: http://localhost:8080
   - Backend API: http://localhost:8000
   - MySQL: localhost:3306
   - Redis: localhost:6379

## Configuração

### Backend (Laravel)

O arquivo `.env` do backend será criado automaticamente a partir do `.env.example`. As configurações de banco de dados e Redis já estão configuradas para funcionar com o Docker Compose.

**Redis**: O Laravel está configurado para usar Redis como driver de cache e sessões. O Redis melhora significativamente a performance da aplicação, especialmente para operações de cache e gerenciamento de sessões.

### Frontend (Vue.js)

O arquivo `.env` do frontend contém a URL da API. Por padrão, está configurado para `http://localhost:8000/api`.

## Comandos úteis

### Parar os containers
```bash
docker-compose down
```

### Ver logs
```bash
docker-compose logs -f
```

### Acessar container do backend
```bash
docker-compose exec backend bash
```

### Executar migrations
```bash
docker-compose exec backend php artisan migrate
```

### Acessar container do frontend
```bash
docker-compose exec frontend sh
```

### Acessar Redis CLI
```bash
docker-compose exec redis redis-cli
```

### Limpar cache do Redis
```bash
docker-compose exec redis redis-cli FLUSHALL
```

## Estrutura de Serviços

- **mysql**: Banco de dados MySQL 8.0 na porta 3306
- **redis**: Cache Redis 7 na porta 6379
- **backend**: Aplicação Laravel (PHP-FPM) na porta 9000 (interno)
- **nginx**: Servidor web na porta 8000 (proxying para backend)
- **frontend**: Aplicação Vue.js na porta 8080

## Desenvolvimento

Os volumes estão configurados para hot-reload, então as alterações nos arquivos serão refletidas automaticamente nos containers.

## Funcionalidades

### Frontend (Vue.js)

- **Projetos**: Criação, listagem e visualização de projetos com cálculo de progresso ponderado
- **Tarefas**: Criação, listagem, edição e exclusão de tarefas com níveis de dificuldade (Baixa, Média, Alta)
- **Kanban**: Quadro Kanban interativo para visualização e gerenciamento de tarefas por projeto
  - Visualização em colunas (Pendentes, Em Progresso, Concluídas)
  - Drag and drop para mover tarefas entre colunas
  - Menu Kanban aparece apenas quando há projetos cadastrados

### Backend (Laravel)

- **Arquitetura Hexagonal (Ports & Adapters)**: Separação clara entre domínio, aplicação e infraestrutura
- **API RESTful**: Endpoints para gerenciamento de projetos e tarefas
- **Cálculo de Progresso Ponderado**: Sistema de pontos de esforço baseado na dificuldade das tarefas
  - Baixa: 1 ponto
  - Média: 4 pontos
  - Alta: 12 pontos
- **Redis**: Cache e gerenciamento de sessões para melhor performance
  - Cache de consultas frequentes
  - Sessões em memória para melhor escalabilidade
  - Persistência de dados com AOF (Append Only File)
 
Segue fotos do sistema:

<img width="1010" height="804" alt="image" src="https://github.com/user-attachments/assets/e66c6a47-8624-48af-9d0d-4185a86117b4" />

<img width="1014" height="628" alt="image" src="https://github.com/user-attachments/assets/2c270397-f8e4-4870-aa6d-81a35784dbe7" />

<img width="1014" height="611" alt="image" src="https://github.com/user-attachments/assets/647a5661-da80-40ad-98ff-ef36a3d85dc2" />

<img width="1011" height="813" alt="image" src="https://github.com/user-attachments/assets/7c449edd-e78f-4977-b719-6ec84a8a205a" />


