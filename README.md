# Magento 2 — Core Web Vitals

| | |
| --- | --- |
| Pacote | `hex-ecommerce/module-core-web-vitals` |
| Módulo | `HEX_CoreWebVitals` |
| Versão | 1.1.0 |
| Compatibilidade | Magento Open Source / Adobe Commerce 2.4.x |
| PHP | 8.1 ou superior |
| Licença | OSL-3.0 ou AFL-3.0 (dupla, à sua escolha) |

## O problema

O Core Web Vitals do Search Console chega com dias de atraso, só na visão agregada do domínio e sem separar loja, ambiente ou URL. Quem precisa decidir sobre performance de página do Magento fica sem saber qual página está lenta, qual métrica derrubou o resultado e se a correção publicada hoje mudou alguma coisa.

## O que o módulo faz

- Injeta `web-vitals.js` no frontend e envia as métricas medidas por navegador de visitante real, com `sendBeacon`.
- O script é servido do próprio módulo (`view/frontend/web/js/web-vitals.iife.js`), sem dependência de CDN externa.
- Recebe os dados no endpoint `hex_corewebvitals/vitals/collect`, validado por token e pelo CSRF do Magento.
- Grava em tabela própria, `hex_core_web_vitals`, com `store_id` para instalações multi-loja e índices compostos por métrica e data.
- Mantém os registros pelo período configurado e remove os antigos por cron.
- Processa por fila de mensagens quando habilitado (consumer `MetricConsumer`), o que tira o custo de escrita do request do visitante.
- Exibe os dados em painel administrativo com gráficos, com cache de agregação de 15 minutos.

## Requisitos

- Magento Open Source ou Adobe Commerce 2.4.x
- PHP 8.1, 8.2 ou 8.3
- Cron do Magento rodando (limpeza de dados e tarefas do módulo)
- Consumers da fila ativos, quando a fila estiver habilitada

## Instalação

```
composer require hex-ecommerce/module-core-web-vitals
php bin/magento module:enable HEX_CoreWebVitals
php bin/magento setup:upgrade
php bin/magento setup:di:compile
php bin/magento cache:flush
```

### Instalação manual

Copie o conteúdo do pacote para `app/code/HEX/CoreWebVitals/` e rode os mesmos comandos, sem a linha do `composer require`.

### Atualização a partir da 1.0.5

A 1.1.0 muda o schema (coluna `store_id`, três índices compostos e chave estrangeira para `store`). Depois do `setup:upgrade`, rode `php bin/magento indexer:reindex` se a instalação usar índices próprios sobre a tabela.

## Depois de instalar

1. Habilite a coleta em escopo de loja.
2. Escolha o ambiente permitido. Coleta em produção só é recomendada com a fila configurada.
3. Navegue pela loja e abra o painel do módulo no admin para conferir os primeiros registros.

## Configuração

Admin → Lojas → Configuração → HEX Ecommerce Solutions → Core Web Vitals.

- **Configurações Gerais** — Habilitar coleta; Ambiente permitido; Modo debug (exibe as métricas no console do navegador).
- **Armazenamento** — Dias para manter os dados. `0` mantém indefinidamente.
- **Filas (Message Queue)** — Usar filas para processamento. Requer consumers configurados.

## Desinstalação

```
php bin/magento module:disable HEX_CoreWebVitals
composer remove hex-ecommerce/module-core-web-vitals
```

A tabela `hex_core_web_vitals` e o histórico coletado permanecem no banco. Remova manualmente se quiser descartar os dados.

## Licença

Licença dupla OSL-3.0 ou AFL-3.0, à sua escolha. Veja `LICENSE.txt`.

## Suporte

Issues: https://github.com/HEX-Ecommerce-Solutions/HEX_CoreWebVitals/issues
E-mail: contato@hexcommerce.com.br
