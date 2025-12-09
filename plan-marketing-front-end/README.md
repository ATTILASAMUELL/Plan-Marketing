# Plan Marketing Frontend

Frontend Vue.js 3 com arquitetura modular baseada em Domain Driven Design.

## 🏗️ Arquitetura Modular

Este projeto utiliza uma **Arquitetura Modular / Domain Driven** para organizar o código por domínios de negócio.

### Estrutura

```
src/
├── modules/              # Módulos por domínio
│   ├── projects/         # Módulo de Projetos
│   │   ├── pages/        # Páginas do módulo
│   │   ├── components/    # Componentes específicos
│   │   ├── store/        # Store Pinia
│   │   └── services/     # Serviços de API
│   ├── tasks/            # Módulo de Tarefas
│   │   ├── pages/
│   │   ├── components/
│   │   ├── store/
│   │   └── services/
│   ├── kanban/           # Módulo Kanban
│   │   └── pages/
│   └── home/             # Módulo Home
│       └── pages/
│
└── shared/               # Recursos compartilhados
    ├── components/       # Componentes reutilizáveis
    ├── services/         # Serviços compartilhados (API)
    └── utils/            # Utilitários e helpers
```

## 📦 Tecnologias

- **Vue.js 3** - Framework JavaScript
- **Vue Router 4** - Roteamento
- **Pinia** - Gerenciamento de estado
- **Tailwind CSS** - Framework CSS utilitário
- **Axios** - Cliente HTTP
- **Vue CLI** - Ferramentas de build

## 🚀 Instalação

```bash
npm install
```

## 💻 Desenvolvimento

```bash
npm run serve
```

A aplicação estará disponível em `http://localhost:8080`

## 🏭 Build

```bash
npm run build
```

## 📁 Estrutura de Módulos

### Módulo Projects

- **Pages**: `ProjectList.vue`, `ProjectDetail.vue`
- **Store**: `projectStore.js` (Pinia)
- **Service**: `projectService.js` (API calls)

### Módulo Tasks

- **Pages**: `TaskList.vue`
- **Store**: `taskStore.js` (Pinia)
- **Service**: `taskService.js` (API calls)

### Módulo Kanban

- **Pages**: `Kanban.vue` - Quadro Kanban para visualização e gerenciamento de tarefas por projeto
- **Funcionalidades**: 
  - Visualização de tarefas em colunas (Pendentes, Em Progresso, Concluídas)
  - Drag and drop para mover tarefas entre colunas
  - Seleção de projeto para visualizar suas tarefas
  - Exclusão de tarefas com confirmação

### Shared

- **Components**: `StatusBadge.vue`, `LoadingSpinner.vue`
- **Services**: `api.js` (Configuração do Axios)
- **Utils**: `helpers.js`, `constants.js`

## 🔄 Fluxo de Dados

```
Component (Vue)
    ↓
Store (Pinia)
    ↓
Service (API)
    ↓
Backend API
```

## 🎯 Funcionalidades

- ✅ Listagem de projetos
- ✅ Criação de projetos
- ✅ Detalhes do projeto com progresso
- ✅ Criação de tarefas
- ✅ Toggle de conclusão de tarefas
- ✅ Exclusão de tarefas
- ✅ Cálculo de progresso ponderado
- ✅ Quadro Kanban para visualização de tarefas por projeto
- ✅ Drag and drop para gerenciar status das tarefas

## 🔧 Configuração

### Variáveis de Ambiente

Crie um arquivo `.env`:

```
VUE_APP_API_URL=http://localhost:8000/api
```

### Alias

O projeto usa alias `@` para referenciar a pasta `src`:

```javascript
import api from '@/shared/services/api'
import { useProjectStore } from '@/modules/projects/store/projectStore'
```

## 📝 Convenções

- **Módulos**: Organizados por domínio de negócio
- **Pages**: Componentes de página dentro de cada módulo
- **Components**: Componentes específicos do módulo
- **Store**: Gerenciamento de estado com Pinia
- **Services**: Comunicação com API
- **Shared**: Recursos compartilhados entre módulos

## 🧪 Testes

```bash
npm run lint
```

## 📚 Documentação

- [Vue.js 3](https://vuejs.org/)
- [Vue Router](https://router.vuejs.org/)
- [Pinia](https://pinia.vuejs.org/)
- [Axios](https://axios-http.com/)

