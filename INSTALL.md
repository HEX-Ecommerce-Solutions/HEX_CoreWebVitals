# Guia de Instalação - HEX Core Web Vitals

Este guia detalha a configuração técnica do módulo para ambientes de desenvolvimento e produção.

## 📋 Pré-requisitos

* **Magento:** 2.3.x, 2.4.x ou **Mage-OS**.
* **PHP:** 7.4, 8.1, 8.2 ou 8.3.
* **MySQL:** 5.7 / 8.0 ou MariaDB 10.4+.
* **Temas:** Compatível com Luma, Hyvä e Breeze.

---

## 🚀 Instalação Manual (Git Clone)

Como o módulo é distribuído via repositório, siga os passos abaixo:

1. **Criar o diretório:**

```bash
mkdir -p app/code/HEX/CoreWebVitals

```

2. **Clonar o código:**

```bash
git clone https://github.com/HEX-Ecommerce-Solutions/magento2-core-web-vitals.git app/code/HEX/CoreWebVitals

```

3. **Habilitar e Instalar:**

```bash
bin/magento module:enable HEX_CoreWebVitals
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento cache:flush

```

---

## ⚙️ Configuração Sugerida

Acesse: **Stores > Configuration > HEX > Core Web Vitals**

### Cenário: Desenvolvimento

* **Ambiente:** `Developer`
* **Modo Debug:** `Sim` (As métricas aparecerão no `console.log` do navegador).
* **Filas:** `Não`.

### Cenário: Produção (Alta Performance)

* **Ambiente:** `Production`
* **Modo Debug:** `Não`.
* **Filas (Message Queue):** `Sim`.
* **Retenção de Dados:** 30 a 90 dias (para não sobrecarregar o banco).

---

## 🔧 Configuração de Filas (Obrigatório em Produção)

Para garantir que a coleta não afete o tempo de resposta da loja, utilize o processamento via **Consumers**.

### Opção 1: Systemd (Recomendado para Cloud/VPS)

Crie o arquivo `/etc/systemd/system/magento-cwv-consumer.service`:

```ini
[Unit]
Description=Magento Core Web Vitals Consumer
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/html
ExecStart=/usr/bin/php bin/magento queue:consumers:start hex.corewebvitals.consumer --max-messages=1000
Restart=always
RestartSec=10

[Install]
WantedBy=multi-user.target

```

### Opção 2: Supervisor

```ini
[program:magento-cwv-consumer]
command=/usr/bin/php /var/www/html/bin/magento queue:consumers:start hex.corewebvitals.consumer --max-messages=1000
user=www-data
autostart=true
autorestart=true

```

---

## ✅ Verificação Técnica

### 1. Teste de Endpoint (API)

Você pode testar se o servidor está recebendo as métricas via terminal:

```bash
curl -X POST https://sualoja.com.br/hex_corewebvitals/vitals/collect \
  -H "Content-Type: application/json" \
  -d '{
    "name": "LCP",
    "value": 1200,
    "rating": "good",
    "page_url": "https://sualoja.com.br/",
    "session_id": "test_123",
    "user_agent": "Curl Test"
  }'

```

**Resposta esperada:** `{"success":true}`

### 2. Verificação de Frontend

1. Abra sua loja no navegador.
2. Com o **Modo Debug** ativo, abra o **Console (F12)**.
3. Você deverá ver mensagens como: `[HEX] LCP: 1200.00ms (good)`.

---

## 🐛 Troubleshooting

* **Erro 403 no envio das métricas:** Verifique se o seu controller implementa corretamente a `CsrfAwareActionInterface`.
* **Métricas não aparecem no Grid:** Certifique-se de que o **Cron** do Magento está rodando ou se você habilitou as filas mas não iniciou o **Consumer**.
* **Cache:** Se estiver usando Varnish, limpe o cache após a instalação para garantir que o script JS seja injetado no `before.body.end`.

---

## 📞 Suporte

Desenvolvido por **HEX Ecommerce Solutions**.
Dúvidas ou bugs? Abra uma issue no GitHub ou envie um e-mail para `contato@hexcommerce.com.br`.

 