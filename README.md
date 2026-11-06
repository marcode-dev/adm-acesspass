# Administração AcessPass

## Descrição geral

Acesso Pass é um sistema de gestão de eventos e controle de portaria desenvolvido em Laravel. O projeto permite criar e administrar eventos, turmas, alunos e visitantes, com dashboards analíticos e importação de listas por CSV/JSON.

## Capturas do sistema

<div align="center">
  <img src="public/images/screenshots/login.png" alt="Tela de login" width="420" />
  <img src="public/images/screenshots/painel-administrativo-entradas.png" alt="Painel administrativo de entradas" width="420" />
  <img src="public/images/screenshots/painel-administrativo-analytics.png" alt="Analytics do painel administrativo" width="420" />
  <img src="public/images/screenshots/configuracoes-evento.png" alt="Configurações do evento" width="420" />
</div>

## Funcionalidades principais

- Autenticação de usuários
- CRUD de eventos, turmas e alunos
- Portal administrativo de evento com abas de analytics, pessoas, configurações e importação
- Upload de mídia para eventos
- Dashboard de fluxo de entrada e ranking de turmas
- Registro e gerenciamento de visitantes
- Importação de visitantes via CSV ou JSON
- Controle de portaria para validação de acesso
- Interfaces protegidas por usuário proprietário do evento

## Tecnologias utilizadas

- PHP 8.2
- Laravel 12
- Tailwind CSS
- Vite
- Alpine.js
- Axios
- SQLite / banco de dados configurável via `.env`
- Pest PHP para testes

## Fluxo do sistema

1. Usuário faz login no sistema
2. Acessa o dashboard principal
3. Cria um evento e define dados como nome, categoria, data, horários, local e capacidade
4. Faz upload de imagem/mídia do evento
5. Administra o evento pelo painel de eventos:
   - visualiza analytics e fluxo de visitantes
   - gerencia pessoas e turmas
   - ajusta configurações do evento
   - importa listas de visitantes
6. Registra visitantes pela portaria ou via importação
7. Visualiza relatórios de entradas e presença no evento

## Estrutura do projeto

- `app/Http/Controllers/` — controllers do sistema
- `app/Models/` — modelos Eloquent: Evento, Turma, Aluno, Visitante, User
- `database/migrations/` — migrações de banco de dados
- `resources/views/` — views Blade para dashboard, evento, turma, aluno e auth
- `routes/web.php` — rotas web principais do sistema
- `public/` — assets públicos e imagens de evento
- `tests/` — testes automatizados

## Instalação

Pré-requisitos:

- PHP 8.2+
- Composer
- Node.js e npm
Passos:

```
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
```

Para rodar localmente:

```
php artisan serve
```

Acesse a aplicação em [http://localhost:8000](http://localhost:8000/).

## Rotas principais

- `/` — redireciona para o login
- `/dashboard` — dashboard principal
- `/dashboard-admin` — dashboard administrativo
- `/eventos` — lista de eventos
- `/eventos/create` — criar evento
- `/eventos/{evento}/admin` — painel administrativo do evento
- `/eventos/{evento}/admin/analytics` — analytics do evento
- `/eventos/{evento}/admin/pessoas` — gerenciamento de pessoas/visitantes
- `/eventos/{evento}/admin/configuracoes` — configurações do evento
- `/eventos/{id}/midia` — tela de upload de mídia do evento
- `/importacao` — importação de visitantes por arquivo
- `/portaria` — acesso à portaria
- `/profile` — edição de perfil de usuário

## Status do projeto
- Funcionalidades principais implementadas para gestão de eventos, portaria e importação de visitantes
