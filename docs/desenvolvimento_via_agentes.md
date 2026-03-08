Ordem correta de desenvolvimento

1. Definir o escopo do MVP

    Não comece por tudo.
    Comece pelo núcleo operacional:

    Organization
    User
    Meeting
    MeetingParticipant
    MeetingAgenda
    MeetingMinute
    MeetingAction

    Mas a primeira entrega de desenvolvimento deve focar só em:

    Organization
    Meeting
    MeetingParticipant
    MeetingAgenda
    MeetingMinute
    MeetingAction

    User você integra ao fluxo como base de autenticação e vínculo organizacional.

2. Criar o product_contract.md

    Esse arquivo vai representar o sistema inteiro.

    Exemplo inicial:

    # PRODUCT CONTRACT

    SYSTEM
    Gestão de Reuniões e Atas

    DESCRIPTION
    Sistema de governança organizacional para registro de reuniões, atas, decisões e acompanhamento de ações.

    ENTITIES
    Organization
    Meeting
    MeetingParticipant
    MeetingAgenda
    MeetingMinute
    MeetingAction
    User

3. Criar um feature_contract.md por entidade

    Agora você precisa descer do nível do produto para o nível da entidade.

    Comece por Organization.

    Exemplo:

    # FEATURE CONTRACT

    ENTITY
    Organization

    FIELDS
    name:string:150
    slug:string:150

    RELATIONS
    hasMany User
    hasMany Meeting

    Depois faça o de Meeting.

    Exemplo:

    # FEATURE CONTRACT

    ENTITY
    Meeting

    FIELDS
    id_organization:integer
    title:string:150
    description:text
    meeting_date:datetime
    location:string:150
    status:enum:scheduled,in_progress,finished,cancelled
    created_by:integer

    RELATIONS
    belongsTo Organization
    hasMany MeetingParticipant
    hasMany MeetingAgenda
    hasOne MeetingMinute
    hasMany MeetingAction

4. Padronizar os nomes para o seu projeto

    Como sua KB impõe padrão específico, você precisa adaptar os nomes para ele.

    No seu padrão, o ideal é usar:

    id_organization
    id_meeting
    id_user
    id_responsible_user

    E não:

    organization_id
    meeting_id
    user_id

    Porque sua convenção exige prefixo id_.

    KB_MIGRATIONS

    KB_MODELS

5. Escolher a primeira feature vertical

    A primeira feature deve ser Meeting, porque ela ancora o resto do domínio.

    Primeira sequência real de implementação:

    1 Organization
    2 Meeting
    3 MeetingParticipant
    4 MeetingAgenda
    5 MeetingMinute
    6 MeetingAction

6. Gerar primeiro a camada de dados

    Antes de controller, view e fluxo, o próximo passo técnico é fechar:

    migrations
    models
    seeders mínimos

    Ordem recomendada:

    a) Migration de organizations

    Campos:

    id
    name
    slug
    created_at
    updated_at
    deleted_at

    b) Migration de meetings

    Campos:

    id
    id_organization
    title
    description
    meeting_date
    location
    status
    created_by
    created_at
    updated_at
    deleted_at

    c) Demais tabelas dependentes

7. Fechar o mapa de relacionamentos

    Antes de gerar código, deixe isso explícito.

    Organization
    hasMany User
    hasMany Meeting

    Meeting
    belongsTo Organization
    hasMany MeetingParticipant
    hasMany MeetingAgenda
    hasOne MeetingMinute
    hasMany MeetingAction

    MeetingParticipant
    belongsTo Meeting
    belongsTo User

    MeetingAgenda
    belongsTo Meeting

    MeetingMinute
    belongsTo Meeting
    belongsTo User

    MeetingAction
    belongsTo Meeting
    belongsTo User

8. Definir os status e enums do domínio

    Você precisa congelar isso agora para evitar retrabalho.

    meeting.status
    scheduled
    in_progress
    finished
    cancelled

    meeting_participants.role
    organizer
    participant
    guest

    meeting_participants.attendance
    present
    absent

    meeting_actions.status
    pending
    in_progress
    completed

    Se quiser manter tudo em PT-BR no banco, também pode. Mas defina uma vez e mantenha consistência.

9. Definir o primeiro fluxo funcional

    Seu primeiro fluxo operacional deve ser:

    criar organização
    criar reunião
    adicionar participantes
    adicionar pauta
    registrar ata
    criar ações

    Esse é o fluxo mínimo que prova o produto.

10. Próximo passo real no projeto

    O próximo passo prático é este:

    preencher o product_contract.md
    preencher o feature_contract.md da entidade Organization
    preencher o feature_contract.md da entidade Meeting

    Depois disso, a fábrica já terá insumo suficiente para começar a geração da primeira feature.

    Resumo executivo

    O projeto deve avançar nesta ordem:

    1 definir product contract
    2 definir feature contracts
    3 padronizar campos com id_
    4 fechar relacionamentos
    5 começar por Organization e Meeting
    6 gerar migrations e models primeiro
    7 depois controllers, rotas e seeders

O seu próximo passo imediato é criar os contratos de Organization e Meeting.


# Ordem correta de desenvolvimento

## 1. Definir o escopo do MVP

Não comece por tudo.  
Comece pelo núcleo operacional:


Organization
User
Meeting
MeetingParticipant
MeetingAgenda
MeetingMinute
MeetingAction


Mas a primeira entrega de desenvolvimento deve focar só em:


Organization
Meeting
MeetingParticipant
MeetingAgenda
MeetingMinute
MeetingAction


`User` você integra ao fluxo como base de autenticação e vínculo organizacional.

---

## 2. Criar o `product_contract.md`

Esse arquivo vai representar o sistema inteiro.

### Exemplo inicial

```md
# PRODUCT CONTRACT

SYSTEM
Gestão de Reuniões e Atas

DESCRIPTION
Sistema de governança organizacional para registro de reuniões, atas, decisões e acompanhamento de ações.

ENTITIES
Organization
Meeting
MeetingParticipant
MeetingAgenda
MeetingMinute
MeetingAction
User
3. Criar um feature_contract.md por entidade

Agora você precisa descer do nível do produto para o nível da entidade.

Comece por Organization.

Exemplo
# FEATURE CONTRACT

ENTITY
Organization

FIELDS
name:string:150
slug:string:150

RELATIONS
hasMany User
hasMany Meeting

Depois faça o de Meeting.

Exemplo
# FEATURE CONTRACT

ENTITY
Meeting

FIELDS
id_organization:integer
title:string:150
description:text
meeting_date:datetime
location:string:150
status:enum:scheduled,in_progress,finished,cancelled
created_by:integer

RELATIONS
belongsTo Organization
hasMany MeetingParticipant
hasMany MeetingAgenda
hasOne MeetingMinute
hasMany MeetingAction
4. Padronizar os nomes para o seu projeto

Como sua KB impõe padrão específico, você precisa adaptar os nomes para ele.

No seu padrão, o ideal é usar:

id_organization
id_meeting
id_user
id_responsible_user

E não:

organization_id
meeting_id
user_id

Porque sua convenção exige prefixo id_.

KB_MIGRATIONS
KB_MODELS
5. Escolher a primeira feature vertical

A primeira feature deve ser Meeting, porque ela ancora o resto do domínio.

Primeira sequência real de implementação:

1 Organization
2 Meeting
3 MeetingParticipant
4 MeetingAgenda
5 MeetingMinute
6 MeetingAction
6. Gerar primeiro a camada de dados

Antes de controller, view e fluxo, o próximo passo técnico é fechar:

migrations
models
seeders mínimos
Ordem recomendada
a) Migration de organizations

Campos:

id
name
slug
created_at
updated_at
deleted_at
b) Migration de meetings

Campos:

id
id_organization
title
description
meeting_date
location
status
created_by
created_at
updated_at
deleted_at
c) Demais tabelas dependentes
7. Fechar o mapa de relacionamentos

Antes de gerar código, deixe isso explícito.

Organization
hasMany User
hasMany Meeting
Meeting
belongsTo Organization
hasMany MeetingParticipant
hasMany MeetingAgenda
hasOne MeetingMinute
hasMany MeetingAction
MeetingParticipant
belongsTo Meeting
belongsTo User
MeetingAgenda
belongsTo Meeting
MeetingMinute
belongsTo Meeting
belongsTo User
MeetingAction
belongsTo Meeting
belongsTo User
8. Definir os status e enums do domínio

Você precisa congelar isso agora para evitar retrabalho.

meeting.status
scheduled
in_progress
finished
cancelled
meeting_participants.role
organizer
participant
guest
meeting_participants.attendance
present
absent
meeting_actions.status
pending
in_progress
completed

Se quiser manter tudo em PT-BR no banco, também pode.
Mas defina uma vez e mantenha consistência.

9. Definir o primeiro fluxo funcional

Seu primeiro fluxo operacional deve ser:

criar organização
criar reunião
adicionar participantes
adicionar pauta
registrar ata
criar ações

Esse é o fluxo mínimo que prova o produto.

10. Próximo passo real no projeto

O próximo passo prático é este:

preencher o product_contract.md
preencher o feature_contract.md da entidade Organization
preencher o feature_contract.md da entidade Meeting

Depois disso, a fábrica já terá insumo suficiente para começar a geração da primeira feature.

Resumo executivo

O projeto deve avançar nesta ordem:

1 definir product contract
2 definir feature contracts
3 padronizar campos com id_
4 fechar relacionamentos
5 começar por Organization e Meeting
6 gerar migrations e models primeiro
7 depois controllers, rotas e seeders

O seu próximo passo imediato é criar os contratos de Organization e Meeting.