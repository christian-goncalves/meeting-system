# Projeto: meeting-system

## Visão Geral

- **Nome:** meeting-system
- **Descrição curta:** Aplicação para gerenciar reuniões: organizações, reuniões, pautas, participantes, atas e ações.
- **Objetivo:** Permitir criar e acompanhar reuniões e as ações resultantes, registrando participantes, pautas e atas.

## Requisitos

- **Problema:** Organizar e registrar informações de reuniões e acompanhar responsabilidades.
- **Público-alvo:** Equipes e responsáveis por conduzir reuniões e acompanhar ações.
- **Status da autenticação:** Não implementada (middleware comentado em `routes/web.php`). Implementado fallback temporário `id_user = 1` para testes locais.

## Arquitetura & Tech Stack

- **Framework:** PHP 8.4, Laravel 12.53.0
- **Banco de dados:** MySQL (migrations em `database/migrations`)
- **Frontend:** Blade templates (`resources/views`), assets gerenciados por Vite (`resources/js`, `resources/css`, `vite.config.js`)
- **Padrões:** MVC com SoftDeletes nos modelos; validações inline nos controllers; IDs das entidades ofuscados em rotas via `Crypt`.

## Modelos (ER)

- **Organization**
  - Campos relevantes: `id`, `name`, `slug`
  - Relações: hasMany Meetings
  - Arquivo: [app/Models/Organization.php](app/Models/Organization.php)

- **Meeting**
  - Campos relevantes: `id`, `id_organization`, `title`, `description`, `meeting_date`, `location`, `status`, `id_created_by`
  - Relações: belongsTo Organization, belongsTo User (criador)
  - Arquivo: [app/Models/Meeting.php](app/Models/Meeting.php)
  - Migration: [database/migrations/2026_03_06_000002_create_meetings_table.php](database/migrations/2026_03_06_000002_create_meetings_table.php)

- **MeetingParticipant**
  - Campos: `id`, `id_meeting`, `id_user`, `role`, `attendance`
  - Relações: belongsTo Meeting, belongsTo User
  - Arquivo: [app/Models/MeetingParticipant.php](app/Models/MeetingParticipant.php)

- **MeetingAgenda**
  - Campos: `id`, `id_meeting`, `title`, `description`, `sort_order`
  - Relações: belongsTo Meeting
  - Arquivo: [app/Models/MeetingAgenda.php](app/Models/MeetingAgenda.php)

- **MeetingMinute**
  - Campos: `id`, `id_meeting`, `id_user`, `content`
  - Relações: belongsTo Meeting, belongsTo User
  - Arquivo: [app/Models/MeetingMinute.php](app/Models/MeetingMinute.php)

- **MeetingAction**
  - Campos: `id`, `id_meeting`, `id_user`, `title`, `description`, `due_date`, `status`
  - Relações: belongsTo Meeting, belongsTo User
  - Arquivo: [app/Models/MeetingAction.php](app/Models/MeetingAction.php)

- **User**
  - Arquivo: [app/Models/User.php](app/Models/User.php)
  - Observação: factory utilizada em `DatabaseSeeder` para criar um usuário de teste.

## Rotas / Endpoints Principais

As rotas são definidas em [routes/web.php](routes/web.php).

- Organização
  - `GET /organization` → OrganizationController@index
  - `GET /organization/create` → OrganizationController@createOrganization
  - `POST /organization/create` → OrganizationController@createSubmit
  - `GET /organization/details/{id}` → OrganizationController@organizationDetails

- Reuniões
  - `GET /meeting` → MeetingController@index
  - `GET /meeting/create` → MeetingController@createMeeting
  - `POST /meeting/create` → MeetingController@createSubmit
  - `GET /meeting/details/{id}` → MeetingController@meetingDetails

- Participantes
  - `GET /meeting/{id}/participants` → MeetingParticipantController@index
  - `GET /meeting/{id}/participants/create` → MeetingParticipantController@create
  - `POST /meeting/{id}/participants/create` → MeetingParticipantController@createSubmit
  - `POST /meeting/{meetingId}/participants/{participantId}/delete` → MeetingParticipantController@destroySubmit

- Pautas (Agendas)
  - `GET /meeting/{id}/agendas` → MeetingAgendaController@index
  - `GET /meeting/{id}/agendas/create` → MeetingAgendaController@create
  - `POST /meeting/{id}/agendas/create` → MeetingAgendaController@createSubmit
  - `POST /meeting/{meetingId}/agendas/{agendaId}/delete` → MeetingAgendaController@destroySubmit

- Atas (Minutes)
  - `GET /meeting/{id}/minutes` → MeetingMinuteController@index
  - `GET /meeting/{id}/minutes/create` → MeetingMinuteController@create
  - `POST /meeting/{id}/minutes/create` → MeetingMinuteController@createSubmit
  - `POST /meeting/{meetingId}/minutes/{minuteId}/delete` → MeetingMinuteController@destroySubmit

- Ações (Actions)
  - `GET /meeting/{id}/actions` → MeetingActionController@index
  - `GET /meeting/{id}/actions/create` → MeetingActionController@create
  - `POST /meeting/{id}/actions/create` → MeetingActionController@createSubmit
  - `POST /meeting/{meetingId}/actions/{actionId}/delete` → MeetingActionController@destroySubmit

## Como Rodar (Setup Local)

1. Instalar dependências PHP:

```bash
composer install
```

2. Instalar dependências JS e compilar (opcional):

```bash
npm install
npm run dev
```

3. Rodar migrations e seeders:

```bash
php artisan migrate:fresh --seed
```

4. Iniciar servidor local:

```bash
php artisan serve
```

Usuário de teste criado pelo seeder: ver [database/seeders/DatabaseSeeder.php](database/seeders/DatabaseSeeder.php).

## Testes

- Não há suíte de testes automatizados incluída. Foi criado um teste ad-hoc para validação manual: `tests/tmp_controller_test.php` (usado para validar salvamento sem autenticação).

## Bugs Conhecidos / Observações

- Acesso direto a `auth()->user()->id` causava erro quando usuário não autenticado. Corrigido em controllers principais usando validação e fallback temporário `id_user = 1`.
- Middleware de autenticação está comentado em `routes/web.php`; remover fallback e habilitar autenticação quando disponível.

Arquivos alterados para fallback local:

- [app/Http/Controllers/MeetingActionController.php](app/Http/Controllers/MeetingActionController.php)
- [app/Http/Controllers/MeetingMinuteController.php](app/Http/Controllers/MeetingMinuteController.php)
- [app/Http/Controllers/MeetingController.php](app/Http/Controllers/MeetingController.php)

## Decisões de Design

- IDs nas rotas são ofuscados com `Crypt::encrypt`/`Crypt::decrypt`; controllers tratam `decrypt` com try/catch e `abort(404)` em erro.
- Validações simples são realizadas inline nos controllers via `$request->validate`.
- Modelos usam `SoftDeletes` para permitir remoção lógica.

## Roadmap Recomendado

1. Implementar autenticação e remover fallbacks `id_user = 1`.
2. Adicionar autorização/roles (organizer, participant, guest) em permissões.
3. Adicionar testes automatizados (Feature/Unit).
4. Criar API JSON (REST) com autenticação por token (opcional).
5. Melhorias de UX: filters, busca, paginação, export de atas/ações.

## Anexos / Links Rápidos

- Rotas: [routes/web.php](routes/web.php)
- Controllers: [app/Http/Controllers](app/Http/Controllers)
- Models: [app/Models](app/Models)
- Migrations: [database/migrations](database/migrations)
- Seeders: [database/seeders](database/seeders)
- Views: [resources/views](resources/views)

---

Documento gerado automaticamente a partir da inspeção do repositório em 2026-03-07.



# Contexto Técnico do Projeto

## 1. Visão geral do projeto

**Nome do sistema**  
Meeting System

**Objetivo do sistema**  
Sistema web para gestão de reuniões organizacionais, permitindo registrar reuniões, participantes, pautas, atas e ações decorrentes das decisões tomadas.

**Domínio do sistema**  
Governança organizacional e gestão de reuniões e atas.

O sistema permite:

- cadastrar organizações
- registrar reuniões
- associar participantes
- definir pautas
- registrar atas
- acompanhar ações decorrentes das reuniões

---

# 2. Estrutura do domínio

O domínio do sistema é composto pelas seguintes entidades principais:

### Organization
Representa uma organização dentro do sistema.

Campos principais:

- id
- name
- slug
- created_at
- updated_at
- deleted_at

---

### Meeting
Representa uma reunião realizada por uma organização.

Campos principais:

- id
- id_organization
- title
- description
- meeting_date
- location
- status
- id_created_by
- created_at
- updated_at
- deleted_at

---

### MeetingParticipant
Representa um participante de uma reunião.

Campos principais:

- id
- id_meeting
- id_user
- role
- attendance
- created_at
- updated_at
- deleted_at

---

### MeetingAgenda
Representa um item de pauta da reunião.

Campos principais:

- id
- id_meeting
- title
- description
- sort_order
- created_at
- updated_at
- deleted_at

---

### MeetingMinute
Representa a ata da reunião.

Campos principais:

- id
- id_meeting
- id_user
- content
- created_at
- updated_at
- deleted_at

---

### MeetingAction
Representa uma ação decorrente de decisões tomadas na reunião.

Campos principais:

- id
- id_meeting
- id_user
- title
- description
- due_date
- status
- created_at
- updated_at
- deleted_at

---

### User
Representa usuários do sistema.

Utilizado principalmente para:

- autenticação
- criação de reuniões
- registro de atas
- atribuição de ações
- participação em reuniões

---

# 3. Relacionamentos entre entidades

### Organization


Organization
hasMany User
hasMany Meeting


---

### Meeting


Meeting
belongsTo Organization
belongsTo User (id_created_by)

hasMany MeetingParticipant
hasMany MeetingAgenda
hasOne MeetingMinute
hasMany MeetingAction


---

### MeetingParticipant


MeetingParticipant
belongsTo Meeting
belongsTo User


---

### MeetingAgenda


MeetingAgenda
belongsTo Meeting


---

### MeetingMinute


MeetingMinute
belongsTo Meeting
belongsTo User


---

### MeetingAction


MeetingAction
belongsTo Meeting
belongsTo User


---

# 4. Fluxos já implementados

## Organização

Fluxos implementados:

- criar organização
- listar organizações
- visualizar detalhes da organização

Rotas principais:


/organization
/organization/create
/organization/details/{id}


---

## Reunião

Fluxos implementados:

- criar reunião
- listar reuniões
- visualizar detalhes da reunião

Rotas principais:


/meeting
/meeting/create
/meeting/details/{id}


---

## Participantes da reunião

Fluxos implementados:

- adicionar participante à reunião
- listar participantes da reunião
- remover participante

Rotas relacionadas:


/meeting/{id}/participants
/meeting/{id}/participants/create


---

## Pauta da reunião

Fluxos implementados:

- criar item de pauta
- listar pauta da reunião

Rotas relacionadas:


/meeting/{id}/agenda
/meeting/{id}/agenda/create


---

## Ata da reunião

Fluxos implementados:

- criar ata
- visualizar ata da reunião

Rotas relacionadas:


/meeting/{id}/minutes
/meeting/{id}/minutes/create


---

## Ações da reunião

Fluxos implementados:

- criar ação
- listar ações da reunião

Rotas relacionadas:


/meeting/{id}/actions
/meeting/{id}/actions/create


---

# 5. Estrutura atual do projeto

Estrutura principal do projeto Laravel:


app/
├─ Http/
│ └─ Controllers/
│ OrganizationController
│ MeetingController
│ MeetingParticipantController
│ MeetingAgendaController
│ MeetingMinuteController
│ MeetingActionController
│
└─ Models/
Organization
Meeting
MeetingParticipant
MeetingAgenda
MeetingMinute
MeetingAction
User


---


database/
├─ migrations/
│ create_organizations_table
│ create_meetings_table
│ create_meeting_participants_table
│ create_meeting_agendas_table
│ create_meeting_minutes_table
│ create_meeting_actions_table
│
└─ seeders/
OrganizationSeeder
MeetingSeeder
MeetingParticipantSeeder
MeetingAgendaSeeder
MeetingMinuteSeeder
MeetingActionSeeder


---


resources/
└─ views/
organization/
index.blade.php
create.blade.php
details.blade.php

  meeting/
       index.blade.php
       create.blade.php
       details.blade.php

---


routes/
web.php


---

# 6. Padrões do projeto

O projeto segue padrões estruturais definidos na base de conhecimento (KB).

### Convenções de banco

Foreign keys utilizam prefixo obrigatório:


id_organization
id_meeting
id_user
id_created_by


Nunca utilizar:


organization_id
meeting_id
user_id


---

### Campos de controle

Todas as tabelas possuem campos manuais:


created_at
updated_at
deleted_at


Exemplo:


$table->dateTime('created_at')->useCurrent();
$table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();
$table->dateTime('deleted_at')->nullable()->default(null);


---

### SoftDeletes

Todos os models principais utilizam:


use SoftDeletes;


---

### Controllers

Regras aplicadas:

- métodos POST terminam com **Submit**

Exemplo:


createSubmit
editSubmit
deleteSubmit


---

### Validação

A validação é feita **diretamente no controller**:


$request->validate([...], [...]);


Mensagens de erro em **português**.

---

### Estrutura de dados em controllers

Sempre utilizar:


$data = [];
$data['subtitle'] = 'Título da página';


---

### IDs em rotas

IDs recebidos por URL são criptografados.

Descriptografia obrigatória:


try {
$id = Crypt::decrypt($id);
} catch (\Exception $e) {
abort(404);
}


---

# Estado atual do projeto

O sistema possui:

- domínio principal implementado
- migrations criadas
- models implementados
- controllers criados
- rotas definidas
- views básicas funcionando

A autenticação ainda não foi implementada e temporariamente foi utilizado fallback de usuário para testes locais.
