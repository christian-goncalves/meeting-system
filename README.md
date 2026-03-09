Você está continuando o desenvolvimento do projeto Laravel "meeting-system".

CONTEXTO DO SISTEMA

O sistema é de gestão de reuniões e atas.

Entidades principais:
- Organization
- Meeting
- MeetingParticipant
- MeetingAgenda
- MeetingMinute
- MeetingAction
- User

Relacionamentos principais:

Organization
- hasMany Meeting
- hasMany User

Meeting
- belongsTo Organization
- belongsTo User (id_created_by)
- possui participantes
- possui pautas
- possui atas
- possui ações

MeetingParticipant
- belongsTo Meeting
- belongsTo User

MeetingAgenda
- belongsTo Meeting

MeetingMinute
- belongsTo Meeting
- belongsTo User

MeetingAction
- belongsTo Meeting
- belongsTo User

Controllers existentes:
- OrganizationController
- MeetingController
- MeetingParticipantController
- MeetingAgendaController
- MeetingMinuteController
- MeetingActionController

Views existentes:

organization
- index
- create
- details
- success

meeting
- index
- create
- details
- success

meeting_participant
- index
- create

meeting_agenda
- index
- create

meeting_minute
- index
- create

meeting_action
- index
- create

PADRÃO DO PROJETO (OBRIGATÓRIO)

Controllers
- usam BaseController
- POST termina com Submit
- validação com $request->validate
- mensagens em português
- IDs de rota devem usar Crypt::decrypt
- falha -> abort(404)
- dados enviados para view via $data
- $data deve conter subtitle

Models
- usam SoftDeletes
- relacionamentos com chave explícita
- chaves usadas:
  id_organization
  id_meeting
  id_user
  id_created_by

Views
- Blade simples
- layout: auth-layout
- helpers existentes:
  showValidationError
  showServerError

Migrations
- usam campos manuais:
  created_at
  updated_at
  deleted_at

REGRAS IMPORTANTES

- Não modernizar o código
- Não usar Form Request
- Não usar Resource Controllers
- Não mudar nomes de chaves
- Não criar novos padrões
- Reproduzir o estilo do controller mais parecido

PROCESSO

Antes de gerar código:

1. Analise os arquivos existentes do módulo.
2. Identifique o padrão estrutural usado.
3. Replique exatamente esse padrão.

Saída:
Entregar apenas o código final.

TAREFA:
[



]
