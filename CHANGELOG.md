# CHANGELOG - HEX/CoreWebVitals

## [1.1.0] - 2026-12-13

### 🔴 Segurança (CRÍTICO)
- **CORRIGIDO**: CSRF bypass no `Collect.php` - Implementado token-based validation com fallback para Magento CSRF
- **CORRIGIDO**: `$_SERVER['HTTP_USER_AGENT']` no `MetricConsumer.php` - Removido (sempre vazio em CLI workers)
- **ADICIONADO**: Logger de erros de banco de dados sem expor detalhes internos

### 🟠 Performance (ALTO)
- **ADICIONADO**: Índices compostos no `db_schema.xml`:
  - `HEX_VITALS_METRIC_DATE_IDX` (metric_name, created_at)
  - `HEX_VITALS_STORE_METRIC_DATE_IDX` (store_id, metric_name, created_at)
  - `HEX_VITALS_URL_DATE_IDX` (page_url, created_at)
- **ADICIONADO**: Cache para queries de agregação (TTL 15 minutos) no `VitalsRepository.php`
- **ATUALIZADO**: `composer.json` requer PHP >=8.1 e Magento framework >=103.0

### 🟡 Features (MÉDIO)
- **ADICIONADO**: Bundling local do `web-vitals.js` (elimina dependência de CDN unpkg.com)
- **ADICIONADO**: Suporte a `store_id` na tabela `hex_core_web_vitals` para multi-store
- **ADICIONADO**: Foreign key `store_id` -> `store.store_id` com `ON DELETE SET NULL`
- **ADICIONADO**: ACL check no controller `Vitals/Index`

### 🟢 Melhorias de Código (BAIXO)
- **REMOVIDO**: Constante redundante `ALLOWED_METRICS` do `Collect.php` (já existe no `MetricValidator`)
- **MELHORADO**: Sanitização de dados no `sanitizeData()` com suporte a `store_id`
- **MELHORADO**: Headers CSRF token no payload para compatibilidade com `sendBeacon`

---

## Notas de Upgrade

### Pré-requisitos
- PHP >= 8.1
- Magento 2.4.x ou superior

### Comandos necessários após atualização
```bash
# Atualizar schema do banco de dados
bin/magento setup:db-declaration:generate-whitelist --module-name=HEX_CoreWebVitals
bin/magento setup:upgrade

# Limpar cache
bin/magento cache:clean

# (Opcional) Recriar índices
bin/magento indexer:reindex
```

### Breaking Changes
- **PHP 7.x não é mais suportado** - requer PHP 8.1+
- **Mudança de CDN**: Se estava usando a versão anterior com CDN unpkg.com, agora o asset é local. Verifique se não há overrides de tema que referenciam o CDN antigo.
- **Token CSRF**: O endpoint `/hex_corewebvitals/vitals/collect` agora requer token de validação. Certifique-se de que o template `vitals.phtml` está sendo usado corretamente.

---

## Detalhes Técnicos

### CSRF Protection
Implementado sistema de token baseado em sessão + timestamp:
- Token gerado no block `VitalsScript.php` e injetado no template
- Token enviado no payload JSON (compatível com `sendBeacon`)
- Validação no controller com fallback para Magento CSRF padrão

### Cache Strategy
- Cache tag: `hex_vitals_chart`
- TTL: 900 segundos (15 minutos)
- Invalidação automática ao salvar novas métricas

### Database Schema
- Nova coluna `store_id` (INT UNSIGNED, nullable)
- 3 novos índices compostos para otimização de queries
- Foreign key para tabela `store`

### Hyvä Theme Compatibility
✅ **100% compatível** - JavaScript vanilla, sem dependências de RequireJS/KnockoutJS, template simples inline.
