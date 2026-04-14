## Plan: Integracao Focus NFe Base

Implementar uma API PHP com endpoint unico que receba JSON bruto, roteie por action/router para 4 operacoes (status, envio NFe, consulta e cancelamento), execute chamadas HTTP com cURL nativo para a Focus NFe e registre logs completos em logs/. A abordagem prioriza simplicidade inicial, padrao consistente de resposta e validacoes minimas para reduzir erros de integracao.

**Steps**
1. Fase 1 - Fundacao do endpoint e contrato de entrada
2. Criar o endpoint unico na raiz (index.php) para ler php://input, validar JSON e extrair action, router e params. Retornar erro 400 quando o contrato minimo estiver invalido.
3. Definir um fluxo padrao de resposta JSON (sucesso/erro) com status HTTP coerente para toda a aplicacao. Depende do passo 2.
4. Fase 2 - Roteamento e estrutura de handlers
5. Implementar um roteador em src que mapeie combinacoes action/router para handlers das 4 operacoes previstas (status, createNFe, consulta, cancelamento). Depende do passo 2.
6. Criar handlers dedicados em src para cada operacao, mantendo responsabilidade unica por validacao de parametros e chamada de cliente HTTP. Depende do passo 5.
7. Fase 3 - Cliente Focus NFe e observabilidade
8. Implementar cliente HTTP com cURL nativo para chamadas a Focus NFe (metodo, URL, headers, autenticacao e parsing de resposta). Depende do passo 6.
9. Definir a autenticacao usando credencial recebida no proprio payload e repassar ao cliente HTTP de forma padronizada. Parallel with passo 8.
10. Implementar logger em src para persistir o payload completo recebido em logs/ com timestamp e identificador unico por requisicao. Parallel with passo 8.
11. Fase 4 - Integracao ponta a ponta das 4 rotas
12. Integrar handler de status API no cliente Focus NFe e mapear erros externos para respostas internas previsiveis. Depende do passo 8.
13. Integrar handler de envio NFe (createNFe), incluindo validacoes minimas do params antes de chamar a API externa. Depende do passo 8.
14. Integrar handler de consulta com identificadores de documento e tratamento de nao encontrado/erro remoto. Depende do passo 8.
15. Integrar handler de cancelamento com validacao dos campos obrigatorios e retorno normalizado. Depende do passo 8.
16. Fase 5 - Validacao e endurecimento
17. Executar testes manuais por payload JSON para cada rota e para cenarios de erro (JSON invalido, action/router inexistentes, credencial ausente, falha de rede). Depende dos passos 12-15.
18. Revisar logs gerados para confirmar rastreabilidade (entrada, timestamp, correlacao) e ausencia de falhas de escrita em logs/. Depende do passo 10.
19. Ajustar mensagens de erro e codigos HTTP para manter consistencia do contrato da API. Depende do passo 17.

**Relevant files**
- c:/Users/rafae/Desktop/rastza11/apis.elohimsystems.com.br/focusnfe/AGENTS.md - requisitos funcionais e arquitetura base
- c:/Users/rafae/Desktop/rastza11/apis.elohimsystems.com.br/focusnfe/composer.json - autoload PSR-4 existente para namespace FocusNfe
- c:/Users/rafae/Desktop/rastza11/apis.elohimsystems.com.br/focusnfe/logs/ - destino dos logs de payload recebidos
- c:/Users/rafae/Desktop/rastza11/apis.elohimsystems.com.br/focusnfe/index.php (novo) - endpoint unico de entrada e despacho
- c:/Users/rafae/Desktop/rastza11/apis.elohimsystems.com.br/focusnfe/src/Router.php (novo) - resolucao de action/router para handlers
- c:/Users/rafae/Desktop/rastza11/apis.elohimsystems.com.br/focusnfe/src/FocusNfeClient.php (novo) - cliente HTTP cURL
- c:/Users/rafae/Desktop/rastza11/apis.elohimsystems.com.br/focusnfe/src/Logger.php (novo) - persistencia de logs
- c:/Users/rafae/Desktop/rastza11/apis.elohimsystems.com.br/focusnfe/src/Handlers/StatusHandler.php (novo) - rota status
- c:/Users/rafae/Desktop/rastza11/apis.elohimsystems.com.br/focusnfe/src/Handlers/CreateNfeHandler.php (novo) - rota envio NFe
- c:/Users/rafae/Desktop/rastza11/apis.elohimsystems.com.br/focusnfe/src/Handlers/ConsultaHandler.php (novo) - rota consulta
- c:/Users/rafae/Desktop/rastza11/apis.elohimsystems.com.br/focusnfe/src/Handlers/CancelamentoHandler.php (novo) - rota cancelamento

**Verification**
1. Validar JSON invalido no endpoint e confirmar retorno HTTP 400 com mensagem padronizada.
2. Validar rota inexistente (action/router nao mapeados) e confirmar erro controlado (404 ou 422 conforme definicao do projeto).
3. Executar chamadas manuais para status, createNFe, consulta e cancelamento com payload valido e verificar resposta normalizada.
4. Simular erro remoto da Focus NFe (timeout/erro HTTP) e confirmar mapeamento para erro interno sem quebra do endpoint.
5. Confirmar geracao de arquivo de log por requisicao em logs/ contendo payload completo e timestamp.

**Decisions**
- Cliente HTTP: cURL nativo (sem dependencia adicional).
- Origem da credencial: enviada no proprio payload.
- Transporte de entrada: apenas JSON bruto no corpo (php://input).
- Politica de log: payload completo, sem mascaramento nesta fase.
- Escopo incluido: endpoint unico, roteamento, 4 operacoes principais, integracao Focus NFe e logging de entrada.
- Escopo excluido: autenticacao interna da API local, mascaramento de dados sensiveis, suite automatizada de testes e observabilidade avancada.

**Further Considerations**
1. Recomendado definir um campo de correlacao no payload (ex.: request_id) para facilitar suporte e rastreamento entre logs e respostas.
2. Recomendado padronizar timeout e retries de cURL para evitar comportamento inconsistente em indisponibilidade da Focus NFe.
3. Recomendado documentar exemplos de payload por rota para reduzir erros de consumo do endpoint unico.
