# MecSystem

Sistema web de gestão para oficina mecânica, desenvolvido com Laravel.

## O que já funciona

- Painel inicial com totais e atalhos.
- Cadastro de clientes, veículos, funcionários, categorias, produtos e serviços.
- Agenda de atendimentos e abertura de ordens de serviço.
- Inclusão de produtos e serviços na ordem, início e conclusão do serviço.
- Baixa automática do estoque ao iniciar a ordem.
- Registro de pagamentos como entrada no caixa e registro de despesas.
- Histórico de movimentações de estoque e resumo de entradas/saídas do caixa.
- A área de gestão exige login e e-mail verificado.

## Requisitos e instalação

Requer PHP e Composer compatíveis com as dependências do projeto, Node.js/npm e um banco de dados configurado.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure no `.env` a conexão do banco de dados e as opções de e-mail. Em seguida:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Acesse o endereço informado pelo Artisan. No primeiro acesso, crie a conta inicial pela tela de cadastro e verifique o e-mail antes de usar as telas de gestão. O cadastro público de novas contas é bloqueado depois que a primeira conta existe.

Para desenvolvimento sem SMTP, `MAIL_MAILER=log` grava as mensagens em `storage/logs/laravel.log`; confira o link de verificação nesse arquivo. Para envio real, configure um provedor SMTP no `.env`.

## Verificação local

```bash
php artisan test
```

## Limites atuais

A aplicação ainda precisa de configuração de produção, como provedor de e-mail, backup e operação do servidor. O acesso é de uma conta inicial; não há tela de administração de usuários e permissões por função. Emissão fiscal (NFS-e/NF-e), impressão de documentos e integrações externas não estão implementadas.
