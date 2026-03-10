Perfeito. Vamos executar em sprints curtos, cobrindo **100% das views**.

## Roteiro de Execução (tarefas curtas)

1. **Baseline e checklist canônico**
- Objetivo: criar checklist único de conformidade (layout, header, card, botões, formulários, tabela, estados, scripts).
- Views alvo: todas.
- Prompt que você me envia:  
`Tarefa 1: Gere um checklist de conformidade front-end para as views, baseado no prompt master e no app.css.`

2. **Padronização dos layouts base**
- Objetivo: alinhar `components/layouts/auth-layout.blade.php` e `guest-layout.blade.php` ao padrão final (estrutura, spacing, slot, assets).
- Prompt:  
`Tarefa 2: Reestruture os layouts auth/guest para serem a base canônica do front-end sem quebrar o padrão atual.`

3. **Padronização dos componentes estruturais globais**
- Objetivo: padronizar `main_menu` e `user_top_bar` (hierarquia visual, classes utilitárias, consistência de botões/links).
- Prompt:  
`Tarefa 3: Reestruture main_menu e user_top_bar seguindo o padrão visual definido.`

4. **Tela pública (auth)**
- Objetivo: padronizar `resources/views/auth/login.blade.php`.
- Prompt:  
`Tarefa 4: Reestruture a view auth/login com o padrão canônico de formulário e estados de erro.`

5. **Módulo Organization**
- Objetivo: padronizar `index/create/edit/details/success`.
- Prompt:  
`Tarefa 5: Reestruture todas as views de organization (index, create, edit, details, success) no padrão canônico.`

6. **Módulo Meeting (núcleo)**
- Objetivo: padronizar `meeting/index/create/edit/details/export/success`.
- Prompt:  
`Tarefa 6: Reestruture todas as views de meeting (index, create, edit, details, export, success) no padrão canônico.`

7. **Módulo Meeting Agenda**
- Objetivo: padronizar `meeting_agenda/index/create/edit`.
- Prompt:  
`Tarefa 7: Reestruture as views de meeting_agenda (index, create, edit) no padrão canônico.`

8. **Módulo Meeting Action**
- Objetivo: padronizar `meeting_action/index/create/edit`.
- Prompt:  
`Tarefa 8: Reestruture as views de meeting_action (index, create, edit) no padrão canônico.`

9. **Módulo Meeting Minute**
- Objetivo: padronizar `meeting_minute/index/create/edit`.
- Prompt:  
`Tarefa 9: Reestruture as views de meeting_minute (index, create, edit) no padrão canônico.`

10. **Módulo Meeting Participant**
- Objetivo: padronizar `meeting_participant/index/create/edit/attendance`.
- Prompt:  
`Tarefa 10: Reestruture as views de meeting_participant (index, create, edit, attendance) no padrão canônico.`

11. **Módulo Meeting Attachment**
- Objetivo: padronizar `meeting_attachment/index/create`.
- Prompt:  
`Tarefa 11: Reestruture as views de meeting_attachment (index, create) no padrão canônico.`

12. **Módulos restantes de listagem**
- Objetivo: padronizar `meeting_minute_comment/index` e `notification/index`.
- Prompt:  
`Tarefa 12: Reestruture as views de meeting_minute_comment/index e notification/index no padrão canônico.`

13. **Limpeza de legado e consistência final**
- Objetivo: revisar `resources/views/auth-layout.blade.php` (legado), remover divergências e consolidar uso dos layouts de `components/layouts`.
- Prompt:  
`Tarefa 13: Faça a revisão final de consistência entre layouts e views, removendo padrões legados divergentes.`

14. **QA visual e relatório final**
- Objetivo: auditoria final por checklist, apontando pendências por arquivo.
- Prompt:  
`Tarefa 14: Rode auditoria final de conformidade front-end em todas as views e gere relatório objetivo por arquivo.`

## Ordem recomendada
Siga exatamente 1 → 14.  
Quando quiser, me manda: **“Executar Tarefa X”**.

## Critério de aprovação por view
1. **Aprovada**: sem itens críticos em “AJUSTAR”.
