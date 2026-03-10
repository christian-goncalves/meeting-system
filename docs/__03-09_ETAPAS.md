# Roadmap completo de evolução do meeting-system

A leitura do estado atual mostra que o sistema já cobre o núcleo operacional de organizações, reuniões, participantes, pautas, atas e ações, com controllers, models, migrations, rotas e views básicas já implementadas. O middleware de autenticação ainda está comentado e parte do fluxo ainda depende de fallback de usuário, então o backlog ideal começa por segurança e consolidação operacional.   

## Ordem estratégica

```text
Fase 1  -> Segurança e base de acesso
Fase 2  -> Consolidação do CRUD real
Fase 3  -> Governança da reunião
Fase 4  -> Produtividade e usabilidade
Fase 5  -> Colaboração e histórico
Fase 6  -> Relatórios e escala
```

---

## Fase 1 — Segurança e base de acesso

    ### 1. Login de usuários

    Implementar autenticação para acabar com o uso operacional de fallback temporário `id = 1` em criação de reunião, ata e ação. 

    ### 2. Logout

    Adicionar encerramento de sessão para fechar o ciclo mínimo de acesso autenticado.

    ### 3. Proteger rotas com middleware `auth`

    Hoje o agrupamento de auth está comentado em `web.php`; isso deve virar proteção real das rotas de negócio. 

    ### 4. Remover fallback de usuário autenticado

    Substituir:

    ```php
    $user ? $user->id : 1
    ```

    por uso obrigatório do usuário logado nos fluxos que criam registros.  

    ### 5. Associar usuário à organização

    O model `Organization` já prevê `hasMany(User::class, 'id_organization')`, mas isso ainda não está refletido no fluxo real do sistema. 

---

## Fase 2 — Consolidação do CRUD real

    ### 6. Editar organização

    Hoje organization tem listagem, criação e detalhes; falta edição. 

    ### 7. Editar reunião

    Meeting já possui create/index/details; falta edição operacional da reunião.

    ### 8. Editar participante

    Hoje há create e remove; falta edição de papel e presença. 

    ### 9. Editar pauta

    Hoje há create e remove; falta edição de título, descrição e ordem.

    ### 10. Editar ata

    Hoje há create e remove; falta edição do conteúdo da ata. 

    ### 11. Editar ação

    Hoje há create e remove; falta editar título, descrição, vencimento e status.

    ### 12. Exclusão lógica mais explícita

    Padronizar a experiência de delete com confirmação consistente e feedback visual em todos os módulos.

---

## Fase 3 — Governança da reunião

### 13. Workflow de status da reunião

Hoje os status são `scheduled`, `in_progress`, `finished`, `cancelled`; o próximo salto é formalizar transições válidas entre estados. 

### 14. Marcar início da reunião

Ação operacional para iniciar reunião sem editar manualmente o status.

### 15. Marcar encerramento da reunião

Ação operacional para finalizar a reunião formalmente.

### 16. Regras para pauta

Bloquear ou controlar mudanças de pauta depois que a reunião estiver finalizada.

### 17. Regras para atas

Definir se pode haver uma ou várias atas por reunião e impor a regra no fluxo.

### 18. Regras para ações pendentes

Destacar automaticamente ações vencidas e pendentes.

### 19. Presença oficial

Transformar `attendance` em controle formal de presença, com atualização após a reunião. 

### 20. Responsável real da ação

Permitir que a ação seja atribuída a um participante específico da reunião, não apenas ao usuário logado criador.

---

## Fase 4 — Produtividade e usabilidade

### 21. Paginação nas listagens

Hoje as listagens usam `get()` simples; em produção isso precisa evoluir para paginação.  

### 22. Busca por organização e reunião

Adicionar filtros por nome, slug, título, status e data.

### 23. Filtros nas ações

Filtrar por status, vencimento e responsável.

### 24. Ordenação melhor nas listagens

Ordenar reuniões por data, ações por vencimento, pautas por ordem e atas por criação com controles mais claros.

### 25. Dashboard da reunião

Na tela de detalhes da reunião, mostrar contadores:

* total de participantes
* total de pautas
* total de atas
* total de ações
* ações pendentes
* ações concluídas

A tela de detalhes já é o hub natural desse módulo. 

---

## Fase 5 — Colaboração e histórico

    ### 26. Comentários em atas

    Permitir revisão ou observações sobre a ata.

    ### 27. Histórico de alterações

    Registrar quem alterou status, presença, pautas, atas e ações.

    ### 28. Anexos

    Permitir anexar documentos da reunião, como PDFs, imagens e arquivos de apoio.

    ### 29. Notificações internas

    Notificar usuários sobre:

    * reunião criada
    * ação atribuída
    * ação vencendo
    * reunião finalizada

---

## Fase 6 — Relatórios e escala

    ### 30. Exportação e relatórios

    Gerar exportação consolidada de reunião com:

    * dados da reunião
    * participantes
    * pauta
    * ata
    * ações

    ---

    # Priorização prática

    ## Prioridade P1

    Essas são as features de maior ROI imediato:

    1. Login
    2. Logout
    3. Middleware auth
    4. Remover fallback de usuário
    5. Associar usuário à organização
    6. Editar reunião
    7. Editar ação
    8. Editar ata

    ## Prioridade P2

    Depois disso:

    9. Editar pauta
    10. Editar participante
    11. Workflow de status da reunião
    12. Presença oficial
    13. Paginação
    14. Busca
    15. Dashboard da reunião

    ## Prioridade P3

    Por fim:

    16. Comentários
    17. Histórico
    18. Anexos
    19. Notificações
    20. Exportação

    ---

    # Próximo passo recomendado agora

    O próximo passo mais lógico continua sendo:

    ```text
    Implementar autenticação de usuários e proteger as rotas do sistema.
    ```

    Porque o projeto já tem domínio funcional, mas ainda não tem camada de acesso consolidada. As rotas existem, os módulos existem, e a operação real depende de identificar corretamente o usuário responsável por reunião, ata e ação.  

    # Como transformar isso em execução

    A melhor mecânica é trabalhar assim:

    * escolher 1 feature do roadmap
    * transformar em prompt de implementação para o CODEX
    * validar se o CODEX preservou o padrão do projeto
    * só então avançar para a próxima feature

    No seu caso, a sequência executiva ideal é:

    ```text
    1. Autenticação
    2. Proteção de rotas
    3. Remoção do fallback de user
    4. Associação User -> Organization
    5. Edição de Meeting
    6. Edição de MeetingAction
    7. Edição de MeetingMinute
```

Posso converter esse roadmap em um **backlog priorizado em formato de sprint**, já pronto para você executar no CODEX.
