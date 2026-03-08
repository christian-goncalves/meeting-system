# Mapa técnico — meeting-system

## Visão executiva

O **meeting-system** é uma aplicação Laravel para gestão de reuniões organizacionais. O core funcional cobre cadastro de organizações, criação de reuniões e gestão dos artefatos operacionais da reunião: participantes, pautas, atas e ações. A arquitetura é MVC, com Blade no frontend, MySQL no persistence layer, `SoftDeletes` nos modelos principais, validação inline nos controllers e IDs ofuscados nas rotas com `Crypt`. A autenticação ainda não está ativada em produção do projeto; o middleware está comentado e parte do fluxo usa fallback temporário `id_user = 1` para testes locais.   

---

## 1. Domínio de negócio

### Entidades principais

O domínio está organizado em seis entidades centrais:

* **Organization**: representa a organização dona das reuniões.
* **Meeting**: representa a reunião em si.
* **MeetingParticipant**: vincula usuários a reuniões com papel e presença.
* **MeetingAgenda**: representa itens de pauta da reunião.
* **MeetingMinute**: registra a ata.
* **MeetingAction**: registra ações derivadas da reunião.
* **User**: usuário do sistema, usado para criação de reunião, autoria de atas, atribuição de ações e participação.  

### Relacionamentos

O mapa relacional consolidado do sistema é este:

```text
Organization
 ├── hasMany Meeting
 └── hasMany User

Meeting
 ├── belongsTo Organization
 ├── belongsTo User (id_created_by)
 ├── hasMany MeetingParticipant
 ├── hasMany MeetingAgenda
 ├── hasMany MeetingAction
 └── hasOne / fluxo funcional de MeetingMinute

MeetingParticipant
 ├── belongsTo Meeting
 └── belongsTo User

MeetingAgenda
 └── belongsTo Meeting

MeetingMinute
 ├── belongsTo Meeting
 └── belongsTo User

MeetingAction
 ├── belongsTo Meeting
 └── belongsTo User
```

Isso é refletido tanto no documento de estado quanto nos models já existentes. `Organization` possui `hasMany(Meeting::class, 'id_organization')` e `hasMany(User::class, 'id_organization')`; `MeetingParticipant` e `MeetingMinute` usam `belongsTo` explícito com `id_meeting` e `id_user`.    

---

## 2. Modelo de dados

### Tabelas de domínio

As migrations de domínio já existem para:

* `organizations`
* `meetings`
* `meeting_participants`
* `meeting_agendas`
* `meeting_minutes`
* `meeting_actions` 

### Campos-chave por tabela

**organizations**

* `id`
* `name`
* `slug`
* `created_at`
* `updated_at`
* `deleted_at` 

**meetings**

* `id`
* `id_organization`
* `title`
* `description`
* `meeting_date`
* `location`
* `status`
* `id_created_by`
* `created_at`
* `updated_at`
* `deleted_at` 

**meeting_participants**

* `id`
* `id_meeting`
* `id_user`
* `role`
* `attendance`
* `created_at`
* `updated_at`
* `deleted_at` 

**meeting_agendas**

* `id`
* `id_meeting`
* `title`
* `description`
* `sort_order`
* `created_at`
* `updated_at`
* `deleted_at` 

**meeting_minutes**

* `id`
* `id_meeting`
* `id_user`
* `content`
* `created_at`
* `updated_at`
* `deleted_at` 

**meeting_actions**

* `id`
* `id_meeting`
* `id_user`
* `title`
* `description`
* `due_date`
* `status`
* `created_at`
* `updated_at`
* `deleted_at` 

### Observação técnica importante

As tabelas de domínio seguem o padrão manual de auditoria com `created_at`, `updated_at` e `deleted_at`. Já as migrations base do Laravel (`users`, `cache`, `jobs`) ainda mantêm convenções padrão do framework, inclusive `timestamps()` em `users`. Isso mostra que o padrão rígido do projeto foi aplicado ao domínio novo, não necessariamente às tabelas scaffolding do Laravel.  

---

## 3. Camada de modelos

Os models de domínio principais usam `SoftDeletes`, preservando remoção lógica. Isso está confirmado no documento de estado e nos arquivos `MeetingParticipant` e `MeetingMinute`, além dos demais já enviados anteriormente.   

### Posição de cada model

* `Organization`: agregado raiz do contexto organizacional.
* `Meeting`: agregado central do contexto de reunião.
* `MeetingParticipant`: entidade associativa entre reunião e usuário.
* `MeetingAgenda`: item ordenável subordinado à reunião.
* `MeetingMinute`: registro textual da ata, com autoria.
* `MeetingAction`: item acionável com responsável, prazo e status.
* `User`: entidade transversal de autenticação e relacionamento.  

---

## 4. Camada de controllers

### Controllers existentes

O sistema já possui seis controllers de negócio:

* `OrganizationController`
* `MeetingController`
* `MeetingParticipantController`
* `MeetingAgendaController`
* `MeetingMinuteController`
* `MeetingActionController` 

### Responsabilidade de cada controller

**OrganizationController**
Gerencia listagem, criação, persistência e detalhes de organizações. O fluxo encerra em uma tela de sucesso após `createSubmit`. 

**MeetingController**
Gerencia listagem de reuniões, criação de reunião e tela de detalhes, que funciona como hub de navegação para participantes, pauta, ata e ações. Isso também aparece nas views do módulo.  

**MeetingParticipantController**
Cobre listagem, formulário, criação e remoção de participantes. Na criação, valida `id_user`, `role` e `attendance`.  

**MeetingMinuteController**
Cobre listagem, criação e remoção de atas. Na criação, valida `content`, vincula `id_meeting` e atribui `id_user` a partir de `auth()->user()` com fallback local para `1`.  

**MeetingActionController**
Cobre listagem, criação e remoção de ações, incluindo os campos `title`, `description`, `due_date` e `status`. O projeto já registrou explicitamente as rotas desse módulo. 

**MeetingAgendaController**
Cobre listagem, criação e remoção de pautas. O documento de estado registra esse submódulo como implementado. 

---

## 5. Padrões arquiteturais do projeto

### Convenções operacionais

O projeto já consolidou estas regras estruturais:

* métodos POST terminam com `Submit`;
* validação é feita diretamente no controller com `$request->validate`;
* mensagens de validação estão em português;
* dados enviados para a view usam `$data`;
* IDs em rota são criptografados e descriptografados com `Crypt`;
* falha de decrypt aborta com `404`;
* modelos principais usam `SoftDeletes`. 

### Convenções de chave

O padrão do domínio usa prefixos explícitos em FK:

* `id_organization`
* `id_meeting`
* `id_user`
* `id_created_by`

e evita convenções implícitas como `organization_id`, `meeting_id` e `user_id`. 

### Tratamento de erro e helpers

A camada de view já utiliza dois helpers globais:

* `showValidationError($fieldName, $validationErrors)`
* `showServerError()`

Eles renderizam feedback textual para erro de validação e erro de servidor via sessão. 

---

## 6. Mapa de rotas funcionais

### Organização

* `GET /organization`
* `GET /organization/create`
* `POST /organization/create`
* `GET /organization/details/{id}` 

### Reunião

* `GET /meeting`
* `GET /meeting/create`
* `POST /meeting/create`
* `GET /meeting/details/{id}` 

### Participantes

* `GET /meeting/{id}/participants`
* `GET /meeting/{id}/participants/create`
* `POST /meeting/{id}/participants/create`
* `POST /meeting/{meetingId}/participants/{participantId}/delete`  

### Pauta

O documento de estado registra o fluxo como `/meeting/{id}/agenda` e `/meeting/{id}/agenda/create`, mas as rotas reais enviadas anteriormente usam o plural `agendas`. Para continuidade do desenvolvimento, a referência operacional correta deve ser o arquivo real de rotas já compartilhado, não apenas o resumo textual. Isso indica uma divergência de documentação que vale tratar como risco de consistência. 

### Ata

* `GET /meeting/{id}/minutes`
* `GET /meeting/{id}/minutes/create`
* `POST /meeting/{id}/minutes/create`
* `POST /meeting/{meetingId}/minutes/{minuteId}/delete`  

### Ações

* `GET /meeting/{id}/actions`
* `GET /meeting/{id}/actions/create`
* `POST /meeting/{id}/actions/create`
* `POST /meeting/{meetingId}/actions/{actionId}/delete` 

---

## 7. Mapa de navegação das telas

### Fluxo macro

```text
Organizações
 ├── Lista
 ├── Criar
 └── Detalhes

Reuniões
 ├── Lista
 ├── Criar
 ├── Sucesso
 └── Detalhes
      ├── Participantes
      │    ├── Lista
      │    └── Criar
      ├── Pauta
      │    ├── Lista
      │    └── Criar
      ├── Ata
      │    ├── Lista
      │    └── Criar
      └── Ações
           ├── Lista
           └── Criar
```

A tela `meeting.details` é o ponto de orquestração do módulo, com links diretos para `participants`, `agenda`, `minute` e `action`. 

### Padrão visual atual

As views estão em Blade, usando `auth-layout`, exibição simples em tabelas e formulários básicos. É um estágio de MVP, funcional e direto, sem camada de UX avançada ainda.   

---

## 8. Estado operacional do sistema

### O que já está pronto

O sistema já tem:

* domínio principal implementado;
* migrations criadas;
* models implementados;
* controllers criados;
* rotas definidas;
* views básicas funcionando. 

### Restrições atuais

* autenticação não implementada;
* middleware de auth comentado;
* fallback local `id_user = 1` em controllers-chave;
* ausência de suíte formal de testes automatizados.  

### Próximos eixos naturais de evolução

O próprio material do projeto aponta como roadmap:

1. implementar autenticação;
2. adicionar autorização por papéis;
3. criar testes automatizados;
4. considerar API JSON;
5. evoluir UX com filtros, busca, paginação e exportações. 

---

## 9. Leitura arquitetural final

Em termos de arquitetura de produto, o sistema está organizado em torno de um agregado principal:

```text
Organization → Meeting → {Participant, Agenda, Minute, Action}
```

A **Organization** é o contexto superior.
A **Meeting** é o núcleo transacional.
Os módulos **Participant**, **Agenda**, **Minute** e **Action** são bounded subcomponents da reunião, cada um com controller, rotas e views próprias.
A estrutura já está madura o suficiente para evoluir incrementalmente no CODEX com baixo risco de drift, desde que a continuidade preserve os padrões atuais de controller, naming, encrypt/decrypt, validação inline e estrutura de dados em Blade.  

Posso transformar esse mapa em um **prompt mestre para o CODEX VSCode** orientado à continuidade do desenvolvimento.
