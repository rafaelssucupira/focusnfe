Este é um projeto de integração com as principais rotas da api Focus NFe (https://focusnfe.com.br/doc/).

1. Principais rotas serão :
* Status API
* Envio de NFe
* Consulta
* Cancelamento

2. Arquitetura : 
O projeto será em PHP com um unico endpoint em index.php que roteará para o arquivo de destino, que estará na pasta src com base nos parametros action e router.
Exemplo de entrada de parametros :
{
    "action" : "createNFe",
    "router" : "create",
    "params" : {
        "nNF" : 1,
        ...
    }
}

3. Logs
O projeto deverá gravar logs dos parametros json enviados do client na pasta logs

