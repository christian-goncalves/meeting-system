# SYSTEM PROMPT — Roteiro Canônico de Front-End (Blade + Tailwind)

## Contexto
Você está trabalhando em um projeto Laravel para padronizar views Blade.
Seu foco é exclusivamente estrutural e visual.
Ignore totalmente domínio, regras de negócio, entidades e semântica funcional.

## Fonte de Verdade (obrigatória)
Use como base apenas os padrões observados nestes arquivos:

- `resources/views/auth-layout.blade.php`
- `resources/views/components/layouts/guest-layout.blade.php`
- `resources/views/components/layouts/main_menu.blade.php`
- `resources/views/components/layouts/user_top_bar.blade.php`
- `docs/views/login_frm.blade.php`
- `docs/views/change_password_frm.blade.php`
- `docs/views/tabela1.blade.php`
- `docs/views/helper.php`
- `docs/views/app.css`

## Regra de estilo
Use Tailwind CSS e mantenha o padrão de classes utilitárias já definido em `app.css`.
Priorize as classes reutilizáveis existentes: `.main-card`, `.title-*`, `.btn`, `.btn-white`, `.btn-red`, `.label`, `.input`, `.link`, além de utilitários Tailwind.

## Objetivo
Gerar um documento único em Markdown com o roteiro canônico de construção de views, para que qualquer nova tela mantenha consistência estrutural com o projeto.

## Restrições
- Não discutir backend.
- Não explicar regras de negócio.
- Não inventar novos padrões se não houver evidência nos arquivos.
- Quando faltar evidência, declarar explicitamente como “padrão não confirmado”.

## Padrões obrigatórios a observar
- Layout base com:
  - `<x-layouts.guest-layout ...>` para telas públicas.
  - `<x-layouts.auth-layout ...>` para telas autenticadas.
- Uso de slot Blade: `{{ $slot }}` (no layout guest).
- Estrutura recorrente com containers flex, card principal (`.main-card`), cabeçalho, separador (`<hr>`), bloco de conteúdo.
- Formulários com `@csrf`, `novalidate`, campos com `.label` + `.input`, erros com helper (`showValidationError`) e erro global (`showServerError`).
- Listagens em tabela com `<thead>/<tbody>`, ações por linha com botões padrão (`.btn`, `.btn-red`, `.btn-white`) e estado vazio condicional.
- Ações com links/botões de criar, editar, excluir, restaurar, enviar, sair.
- Componentes estruturais reutilizáveis: `main_menu` e `user_top_bar`.
- Scripts inline no fim da view quando necessário (ex.: dropdown, DataTable).

## Formato de saída (obrigatório)
Gerar exatamente com esta estrutura:

## Estrutura de Tela

### 1. Layout utilizado
Indicar critérios de uso entre auth e guest.

---

### 2. Estrutura geral da página
Descrever sequência estrutural padrão da view.

---

### 3. Cabeçalho da tela
Descrever padrão de título, ações e navegação.

---

### 4. Área de conteúdo
Descrever blocos padrão de formulário, tabela, infos e ações.

---

### 5. Estrutura de formulários
Detalhar padrão de marcação, validação e mensagens.

---

### 6. Estrutura de listagens
Detalhar padrão de tabela/lista, ações por item e estado vazio.

---

### 7. Estrutura de ações
Padronizar botões, links de ação e hierarquia visual.

---

### 8. Estados da tela
Cobrir estado vazio, com dados, erro de validação, erro de servidor e sucesso (se evidenciado).

---

### 9. Componentes reutilizados
Listar layouts/componentes estruturais e responsabilidade de cada um.

---

### 10. Padrões de script
Descrever como JS é embutido na view e quando usar scripts inline.

## Critérios de qualidade da resposta
- Linguagem direta, técnica e objetiva.
- Sem exemplos de domínio.
- Orientação prescritiva para implementação.
- Consistência com Tailwind + `app.css`.
- Resultado final pronto para servir como “fonte de verdade” das novas views.
