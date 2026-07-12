# Sistema de Controle de Chamados Internos

Aplicação web para registrar e acompanhar solicitações internas de uma empresa: cadastro de usuário (com validação de CEP via ViaCEP), login, e CRUD de chamados (criar, listar, concluir, excluir). Cada usuário só enxerga e manipula os próprios registros.

Stack: PHP 8.2+ puro (sem framework), PostgreSQL via PDO, Bootstrap 5.3 + jQuery no front, arquitetura em camadas (Domain / Application / Infrastructure / Presentation).

## Funcionalidades

- Cadastro de usuário: nome, CEP (validado contra a API do ViaCEP), login único, senha com confirmação;
- Login/logout com sessão segura;
- Cadastro de solicitação (título + descrição), sempre vinculada ao usuário logado;
- Listagem das solicitações do usuário abertas primeiro, concluídas depois, cada grupo da mais recente pra mais antiga;
- Concluir solicitação (com confirmação em modal depois de concluída não dá pra reabrir);
- Excluir solicitação (com confirmação em modal);
- Isolamento entre usuários: ninguém vê ou altera chamado de outra conta.

## Stack

| Camada     | Tecnologia                                      |
|------------|-------------------------------------------------|
| Linguagem  | PHP 8.2+ (`strict_types`)                       |
| Banco      | PostgreSQL, PDO + prepared statements (sem ORM) |
| Frontend   | Bootstrap 5.3, Bootstrap Icons                  |
| JS         | jQuery                                          |
| Testes     | PHPUnit                                         |
| Deps       | Composer (PSR-4)                                |

## Arquitetura

```text
Presentation → Application → Domain ← Infrastructure
```

- `Domain` (`app/Domain`): entidades, Value Objects, exceções e as interfaces (`Ports`) que descrevem o que o sistema precisa do mundo externo. Não depende de nada nem PDO, nem HTTP.
- `Application` (`app/Application`): os Use Cases, que orquestram o Domain para realizar cada ação (cadastrar usuário, criar chamado, etc.).
- `Infrastructure` (`app/Infrastructure`): implementações concretas PostgreSQL (`Persistence`), ViaCEP (`Cep`), sessão/senha (`Security`), log (`Logging`).
- `Presentation` (`app/Presentation`): HTTP rotas, middlewares, controllers, views.

## Estrutura de diretórios

```text
sistema-chamados/
├── app/
│   ├── Application/{Auth,User,Request}/{DTOs,UseCases}/
│   ├── Domain/{Auth,User,Request,Shared}/...
│   ├── Infrastructure/{Database,Persistence,Cep,Security,Logging}/
│   ├── Presentation/{Http,Views}/
│   └── Support/
├── bootstrap/            # app.php (bootstrap) e container.php (composition root)
├── config/               # app.php, database.php
├── database/
│   ├── migrations/       # 001_create_tables.sql
│   └── seeds/            # development.sql
├── deploy/
│   └── nginx.conf.example
├── public/               # index.php (front controller) + assets/css/js
├── routes/web.php
├── storage/logs/
├── tests/{Unit,Integration,Fakes}/
├── .env.example
├── composer.json
└── phpunit.xml
```

## Requisitos

- PHP 8.2+ com extensões `pdo_pgsql`, `curl`, `mbstring`;
- PostgreSQL 13+;
- Composer 2.x.

Instalação por sistema operacional:

| Sistema | PHP | PostgreSQL | Composer |
|---|---|---|---|
| Windows | [windows.php.net](https://windows.php.net/download/) habilite `pdo_pgsql`, `curl`, `mbstring` no `php.ini` | [postgresql.org/download/windows](https://www.postgresql.org/download/windows/) (mantenha "Command Line Tools" marcado no instalador) | [getcomposer.org](https://getcomposer.org/download/) |
| macOS | `brew install php` | `brew install postgresql@16` | `brew install composer` |
| Linux (Debian/Ubuntu) | `apt install php-cli php-pgsql php-curl php-mbstring` | `apt install postgresql` | `apt install composer` |

## Instalação

```bash
composer install
cp .env.example .env
```

Edite o `.env` com host, porta, usuário e senha do seu PostgreSQL.

## Banco de dados

```bash
psql -U postgres -c "CREATE DATABASE sistema_chamados;"
psql -U postgres -d sistema_chamados -f database/migrations/001_create_tables.sql

# opcional dados de exemplo (login admin / senha Senha123)
psql -U postgres -d sistema_chamados -f database/seeds/development.sql
```

## Rodando o projeto

**Servidor embutido do PHP** (desenvolvimento):

```bash
composer serve
```

Acesse `http://localhost:8000`.

**Nginx + PHP-FPM** (produção): há uma configuração pronta em [`deploy/nginx.conf.example`](./deploy/nginx.conf.example), que serve apenas a pasta `public/` e bloqueia acesso direto a `.env`, `storage/`, `vendor/` e ao restante do código-fonte.

```bash
sudo cp deploy/nginx.conf.example /etc/nginx/sites-available/sistema-chamados
# ajuste "root" para o caminho absoluto de public/ e "fastcgi_pass" para o socket do PHP-FPM
sudo ln -s /etc/nginx/sites-available/sistema-chamados /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```

## Testes

```bash
psql -U postgres -c "CREATE DATABASE sistema_chamados_test;"
psql -U postgres -d sistema_chamados_test -f database/migrations/001_create_tables.sql
composer test
```

Os testes de integração conectam ao banco de teste usando `postgres`/`postgres` por padrão. Para usar outra senha, defina a variável `DB_TEST_PASSWORD` antes de rodar `composer test`.

30 testes no total: unitários (`tests/Unit`, com fakes em memória) e de integração (`tests/Integration`, contra PostgreSQL real).

## Segurança

- Senha com `password_hash`/`password_verify`;
- Todas as queries via PDO com prepared statements;
- Token CSRF em todo formulário POST;
- Saída HTML sempre escapada (`htmlspecialchars`);
- Sessão com `HttpOnly`/`SameSite`, regenerada após login;
- Toda consulta/alteração de solicitação filtra por `user_id`;
- Mensagem de login sempre genérica, sem revelar se o usuário existe;
- Erros técnicos vão só para o log (`storage/logs/app.log`), nunca para a tela;
- Nenhuma alteração/exclusão via GET.
