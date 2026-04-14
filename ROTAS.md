# Documentacao de Rotas - Focus NFe Integrador

## Visao Geral
Este projeto expoe um endpoint unico em `index.php`.

- Metodo de entrada: `POST`
- URL local (exemplo): `https://seu-dominio/focusnfe/index.php`
- Content-Type esperado: JSON

A partir do JSON enviado, o sistema roteia por `action` + `router` para uma das rotas suportadas.

## Cabecalhos da Requisicao para este Endpoint
Envie os cabecalhos abaixo ao chamar o `index.php`:

- `Content-Type: application/json`
- `Accept: application/json`

Observacao: a autenticacao da Focus NFe nao vai em header do request de entrada. Ela vai dentro do corpo em `credentials.token`.

## Estrutura Padrao do Payload
```json
{
  "action": "nomeDaAcao",
  "router": "nomeDoRouter",
  "params": {},
  "credentials": {
    "token": "SEU_TOKEN_FOCUS_NFE",
    "base_url": "https://api.focusnfe.com.br/v2"
  }
}
```

### Campos obrigatorios (validacao de entrada)
- `action` (string, obrigatorio)
- `router` (string, obrigatorio)
- `params` (objeto JSON, opcional; se ausente vira `{}`)
- `credentials` (objeto JSON, obrigatorio)
- `credentials.token` (string, obrigatorio)
- `credentials.base_url` (string, opcional; padrao: `https://api.focusnfe.com.br/v2`)

## Rotas Suportadas

### 1) Status da API
Combos aceitos:
- `action: status` e `router: status`
- `action: statusApi` e `router: status`

Parametros em `params`:
- `path` (string, opcional)
  - padrao: `/status`

Exemplo:
```json
{
  "action": "status",
  "router": "status",
  "params": {
    "path": "/status"
  },
  "credentials": {
    "token": "SEU_TOKEN_FOCUS_NFE"
  }
}
```

### 2) Envio de NFe
Combos aceitos:
- `action: createNFe` e `router: create`
- `action: envioNFe` e `router: create`

Parametros em `params`:
- `reference` (string, obrigatorio)
- `data` (objeto JSON, obrigatorio)
  - conteudo completo da NFe conforme documentacao da Focus NFe

Exemplo:
```json
{
  "action": "createNFe",
  "router": "create",
  "params": {
    "reference": "NFE-000001",
    "data": {
      "natureza_operacao": "Venda",
      "data_emissao": "2026-04-14T10:00:00-03:00"
    }
  },
  "credentials": {
    "token": "SEU_TOKEN_FOCUS_NFE"
  }
}
```

### 3) Consulta de NFe
Combos aceitos:
- `action: consulta` e `router: query`
- `action: consultaNFe` e `router: query`

Parametros em `params`:
- `reference` (string, obrigatorio)

Exemplo:
```json
{
  "action": "consulta",
  "router": "query",
  "params": {
    "reference": "NFE-000001"
  },
  "credentials": {
    "token": "SEU_TOKEN_FOCUS_NFE"
  }
}
```

### 4) Cancelamento de NFe
Combos aceitos:
- `action: cancelamento` e `router: cancel`
- `action: cancelNFe` e `router: cancel`

Parametros em `params`:
- `reference` (string, obrigatorio)
- `justificativa` (string, obrigatorio)

Exemplo:
```json
{
  "action": "cancelamento",
  "router": "cancel",
  "params": {
    "reference": "NFE-000001",
    "justificativa": "Erro na emissao"
  },
  "credentials": {
    "token": "SEU_TOKEN_FOCUS_NFE"
  }
}
```

## Cabecalhos enviados para a Focus NFe (internamente)
O integrador monta internamente estas chamadas HTTP para a Focus NFe:

- `Accept: application/json`
- `Content-Type: application/json`
- Autenticacao Basic via `CURLOPT_USERPWD` no formato: `TOKEN:`

## Endpoints da Focus NFe usados internamente
- Status: `GET {base_url}/{path}`
- Envio NFe: `POST {base_url}/nfe/{reference}`
- Consulta NFe: `GET {base_url}/nfe/{reference}`
- Cancelamento NFe: `DELETE {base_url}/nfe/{reference}` com body `{ "justificativa": "..." }`

## Formato de Resposta deste Endpoint
Sucesso (2xx):
```json
{
  "ok": true,
  "request_id": "abcd1234efgh5678",
  "data": {}
}
```

Erro:
```json
{
  "ok": false,
  "error": "mensagem",
  "details": "detalhe opcional",
  "request_id": "abcd1234efgh5678"
}
```

Codigos de erro comuns:
- `400` payload invalido (body vazio, JSON invalido, campos obrigatorios faltando)
- `404` combinacao `action/router` nao mapeada
- `422` validacao de parametros da rota falhou
- `502` falha na comunicacao com Focus NFe
- `500` erro interno nao tratado
