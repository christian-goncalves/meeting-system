## Checklist manual — Fase 3 (Governança da reunião)

### Pré-requisitos
1. Estar autenticado.
2. Ter no banco:
- 1 reunião `scheduled`
- 1 reunião `in_progress`
- 1 reunião `finished`
- 1 reunião `cancelled`
- participantes vinculados às reuniões
- pelo menos 1 pauta, 1 ata, 1 ação em reunião de teste
3. Saber os IDs no banco para conferência SQL.

---

## 1) Workflow de status da reunião
1. Acesse `/meeting` e abra `Editar` de cada reunião.
2. Teste transições permitidas:
- `scheduled -> in_progress`
- `scheduled -> cancelled`
- `in_progress -> finished`
- `in_progress -> cancelled`
- Esperado: salva, volta para listagem, mensagem de sucesso.
3. Teste transições bloqueadas:
- `finished -> scheduled/in_progress/cancelled`
- `cancelled -> scheduled/in_progress/finished`
- `scheduled -> finished` (direto)
- Esperado: bloqueia com mensagem de erro (`Transicao de status invalida...`).
4. Banco:
```sql
select id,status from meetings where id in (...);
```
- Esperado: status persistido somente para transições válidas.

---

## 2) Início da reunião
1. Abra detalhes de reunião `scheduled` em `/meeting/details/{id_cript}`.
2. Clique `Iniciar Reuniao`.
- Esperado: status vira `in_progress`, redireciona para detalhes, mensagem `Reuniao iniciada com sucesso.`
3. Repetir clique em reunião já `in_progress`.
- Esperado: botão não aparece mais.
4. Tente POST de start em reunião `finished` ou `cancelled` (via DevTools/Postman).
- Esperado: bloqueio com mensagem `Nao foi possivel iniciar...`.

---

## 3) Encerramento da reunião
1. Abra detalhes de reunião `in_progress`.
2. Clique `Encerrar Reuniao`.
- Esperado: status vira `finished`, redireciona para detalhes, mensagem `Reuniao encerrada com sucesso.`
3. Tente encerrar novamente (POST manual).
- Esperado: bloqueio com `Nao foi possivel encerrar...`.
4. Tente encerrar reunião `scheduled` ou `cancelled` (POST manual).
- Esperado: bloqueio com mesma lógica.

---

## 4) Regras para pauta
1. Em reunião `finished`, acesse módulo `Pauta`.
- Esperado: mensagem de bloqueio na tela; sem botão de adicionar/editar/remover.
2. Tente acessar URLs diretas:
- `/meeting/{id}/agendas/create`
- `/meeting/{meetingId}/agendas/{agendaId}/edit`
- POST delete
- Esperado: redireciona para índice de pauta com `Nao e permitido alterar pautas...`.
3. Em reunião não finalizada (`scheduled`/`in_progress`), repetir create/edit/delete.
- Esperado: operações permitidas e persistidas.

---

## 5) Regras para atas
Regra implementada: **1 ata ativa por reunião**.

1. Em reunião sem ata, acesse módulo `Ata`.
- Esperado: botão `Adicionar ata` disponível.
2. Crie 1 ata.
- Esperado: sucesso.
3. Tente criar segunda ata:
- via botão (não deve aparecer)
- via URL `/meeting/{id}/minutes/create`
- Esperado: bloqueio com `Esta reuniao ja possui ata registrada.`
4. Banco:
```sql
select id,id_meeting,deleted_at from meeting_minutes where id_meeting = {ID_REUNIAO};
```
- Esperado: apenas 1 ata ativa por reunião.

---

## 6) Ações pendentes e vencidas
1. Crie ação com `due_date` no passado e status `pending`/`in_progress`.
- Esperado: no índice de ações aparece `status (Vencida)`.
2. Crie ação com `due_date` futura.
- Esperado: não aparece `(Vencida)`.
3. Edite ação vencida e marque `completed`.
- Esperado: deixa de exibir `(Vencida)`.
4. Validar visualmente no `/meeting/{id}/actions`.

---

## 7) Presença oficial
1. Em reunião **não finalizada**, vá em `Participantes`.
- Esperado: link `Presença` não disponível; mensagem informando que presença oficial só após encerramento.
2. Em reunião `finished`, vá em `Participantes` e clique `Presença`.
- Esperado: abre tela de atualização de presença.
3. Salve com valores válidos (`present`, `absent`).
- Esperado: sucesso e persistência.
4. Envie valor inválido via DevTools.
- Esperado: erro de validação (`status de presença inválido`).
5. Banco:
```sql
select id,id_meeting,id_user,attendance from meeting_participants where id = {ID_PARTICIPANTE};
```
- Esperado: `attendance` atualizado corretamente.

---

## 8) Responsável real da ação
1. Em reunião com participantes, acesse `Ações > Adicionar ação`.
- Esperado: campo `Responsável` com usuários participantes da reunião.
2. Crie ação escolhendo participante válido.
- Esperado: sucesso; `id_user` da ação = usuário selecionado.
3. Edite ação e troque responsável para outro participante da mesma reunião.
- Esperado: sucesso e atualização de `id_user`.
4. Tente enviar `id_user` de usuário que não participa da reunião (DevTools).
- Esperado: bloqueio com `O responsável deve ser um participante da reuniao.`
5. Banco:
```sql
select id,id_meeting,id_user,title,status from meeting_actions where id = {ID_ACAO};
```
- Esperado: `id_user` persistido conforme seleção válida.

---

## 9) Segurança de IDs criptografados
1. Em URLs de detalhes/edição/ações operacionais, altere manualmente o ID criptografado para texto inválido.
- Esperado: `404`.
2. Use ID criptografado válido que não corresponde ao registro (ex.: outro contexto).
- Esperado: `404` quando registro não encontrado.

---

## 10) Consistência de navegação e feedback
1. Fluxo reunião:
- `/meeting` -> `Detalhes` -> `Iniciar/Encerrar` -> retorno em detalhes
- Esperado: retorno correto + mensagem visual.
2. Fluxo módulos:
- detalhes -> participantes/pauta/ata/ações -> executar regra/bloqueio -> retorno
- Esperado: sempre volta para a listagem do módulo com feedback.
3. Validar links `Voltar` e `Cancelar` em formulários.
- Esperado: navegação consistente, sem rota quebrada.
4. Validar mensagens de sucesso/erro nos cenários principais acima.
- Esperado: texto coerente com a operação executada.
