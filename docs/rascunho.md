# Roteiro de teste manual — Fase 6 (Exportação consolidada)

## Objetivo
Validar a exportação consolidada de reunião com:
- dados da reunião
- participantes
- pauta
- ata
- ações

---

## Pré-requisitos

1. Estar autenticado no sistema.
2. Ter pelo menos uma reunião cadastrada.
3. Ter dados vinculados à reunião:
   - participantes
   - pautas
   - ata(s)
   - ações

---

## Cenário 1 — Acesso ao fluxo de exportação

1. Acesse `/meeting`.
2. Abra os detalhes de uma reunião.
3. Verifique se existe o link **Exportar** na navegação do módulo.
4. Clique em **Exportar**.

### Resultado esperado
- A página abre sem erro.
- Título exibido: **Exportacao da Reuniao**.
- Existe botão **Imprimir / Exportar**.
- Existe link **Voltar para detalhes**.

---

## Cenário 2 — Validação dos dados da reunião

Na tela de exportação, valide os campos:
- ID
- Organização
- Título
- Descrição
- Data
- Local
- Status

### Resultado esperado
- Todos os dados exibidos correspondem exatamente aos dados da reunião no banco.

---

## Cenário 3 — Validação da seção Participantes

1. Verifique a seção **Participantes**.
2. Conferir colunas:
   - Nome
   - Papel
   - Presença

### Resultado esperado
- Lista completa dos participantes da reunião.
- Dados consistentes com o módulo de participantes.

---

## Cenário 4 — Validação da seção Pauta

1. Verifique a seção **Pauta**.
2. Conferir colunas:
   - Ordem
   - Título
   - Descrição

### Resultado esperado
- Lista completa das pautas da reunião.
- Ordenação por `sort_order` ascendente.

---

## Cenário 5 — Validação da seção Ata

1. Verifique a seção **Ata**.
2. Conferir colunas:
   - Autor
   - Conteúdo
   - Data

### Resultado esperado
- Lista de atas da reunião.
- Autor e conteúdo corretos.

---

## Cenário 6 — Validação da seção Ações

1. Verifique a seção **Acoes**.
2. Conferir colunas:
   - Responsável
   - Título
   - Descrição
   - Vencimento
   - Status

### Resultado esperado
- Lista completa das ações da reunião.
- Responsável e status corretos.

---

## Cenário 7 — Reunião sem dados relacionados

1. Escolha uma reunião sem participantes/pauta/ata/ações.
2. Acesse exportação.

### Resultado esperado
- A tela não quebra.
- Exibe mensagens:
  - `Nao existem participantes cadastrados.`
  - `Nao existem pautas cadastradas.`
  - `Nao existem atas cadastradas.`
  - `Nao existem acoes cadastradas.`

---

## Cenário 8 — Botão de impressão/exportação

1. Na tela de exportação, clique em **Imprimir / Exportar**.
2. Confirme abertura da janela nativa de impressão do navegador.

### Resultado esperado
- `window.print()` é acionado.
- Conteúdo da página é preparado para impressão/exportação em PDF.

---

## Cenário 9 — Segurança de ID criptografado

1. Na URL de exportação, altere manualmente o ID criptografado para valor inválido.

### Resultado esperado
- Retorno `404`.

2. Use hash válido de outro registro inexistente.

### Resultado esperado
- Retorno `404`.

---

## Cenário 10 — Navegação de retorno

1. Na tela de exportação, clique em **Voltar para detalhes**.

### Resultado esperado
- Retorna para `/meeting/details/{id_criptografado}` da mesma reunião.

---

## Validação no banco (opcional)

Para confirmar consistência do que foi exibido:

```sql
-- reunião
select * from meetings where id = {ID_REUNIAO};

-- participantes
select * from meeting_participants where id_meeting = {ID_REUNIAO} and deleted_at is null;

-- pauta
select * from meeting_agendas where id_meeting = {ID_REUNIAO} and deleted_at is null order by sort_order asc;

-- atas
select * from meeting_minutes where id_meeting = {ID_REUNIAO} and deleted_at is null order by created_at asc;

-- ações
select * from meeting_actions where id_meeting = {ID_REUNIAO} and deleted_at is null order by due_date asc;
