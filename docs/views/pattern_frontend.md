## Checklist Canônico de Conformidade Front-End (Blade + Tailwind)

Use este checklist **por view** e marque `OK / AJUSTAR / N/A`.

### 1. Layout e Estrutura Base
1. Usa `<x-layouts.guest-layout>` (tela pública) ou `<x-layouts.auth-layout>` (tela autenticada).
2. Mantém estrutura principal com container + card (`.main-card`) quando aplicável.
3. Respeita espaçamentos padrão (`p-8`, `mt-*`, `mb-*`, `gap-*`) sem estilos inline.
4. Não cria layout paralelo fora dos componentes base.

### 2. Header da Tela
1. Título usa padrão `.title-1`, `.title-2` ou `.title-3`.
2. Ações principais do header ficam alinhadas (`flex justify-between items-center`).
3. Quando necessário, separador visual com `<hr class="my-4">`.

### 3. Blocos de Conteúdo
1. Organização em blocos claros: header, ações, conteúdo principal.
2. Cards e blocos seguem padrão visual do `app.css`.
3. Links textuais usam classe `.link`.

### 4. Formulários
1. Form usa `method` correto + `@csrf`.
2. Campos seguem padrão `label.label` + `input.input`.
3. Inputs ocupam largura adequada (`w-full` quando padrão).
4. Exibe erro de campo com `showValidationError('campo', $errors)`.
5. Exibe erro global com `showServerError()` quando aplicável.
6. Botão de submit usa `.btn` (ou variante justificada).

### 5. Listagens e Tabelas
1. Estado vazio tratado com `@if($collection->isEmpty())`.
2. Tabela com `thead` e `tbody` bem definidos.
3. Ações por linha consistentes (`.btn`, `.btn-red`, `.btn-white`).
4. Cabeçalho e colunas com alinhamento/largura coerentes.
5. Se DataTable for usado, script está no final da view.

### 6. Botões e Ações
1. Hierarquia visual correta:
- primária: `.btn`
- secundária: `.btn-white`
- destrutiva: `.btn-red`
2. Ícones (Font Awesome) são consistentes e não substituem texto crítico.
3. Ações de navegação e confirmação estão visualmente distintas.

### 7. Estados da Tela
1. Estado com dados: conteúdo principal renderizado corretamente.
2. Estado vazio: mensagem neutra e clara.
3. Estado de erro de validação: exibido próximo ao campo.
4. Estado de erro de servidor: exibido em bloco do formulário.
5. Estado de sucesso: **padrão não confirmado** (usar bloco simples consistente até consolidar componente).

### 8. Scripts e Comportamento
1. Scripts inline apenas quando necessário.
2. Scripts posicionados ao final da view.
3. Seletores JS com IDs/classes estáveis.
4. Sem lógica de negócio no JS da view.

### 9. Consistência com `app.css`
1. Reutiliza classes existentes antes de criar novas.
2. Evita classes utilitárias redundantes que conflitam com classes padrão.
3. Mantém paleta/zinc/cyan e estilo de borda/sombra conforme base atual.

---

## Critério de aprovação por view
1. **Aprovada**: sem itens críticos em “AJUSTAR”.

Se quiser, na **Tarefa 2** eu já aplico esse checklist nos layouts base e te devolvo um relatório `antes/depois` por arquivo.
