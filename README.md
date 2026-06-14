# DevCard Laravel

Aplicação Laravel do projeto DevCard, baseada nos padrões do `web3-cc-laravel` e no protótipo `devcard-main`.

## Requisitos

- PHP 8.2+
- Composer
- Extensões PHP: openssl, pdo, mbstring, tokenizer, xml, ctype, json, fileinfo

## Instalação

```bash
cd devcard-laravel
composer install
cp .env.example .env   # se necessário
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Acesse: http://localhost:8000

## Login

- E-mail: `arthur@devcard.com`
- Senha: `devcard123`

## Entidades (banco de dados)

Conforme `devcard-main/devCard_db_sql.sql`:

| Tabela | Campos |
|--------|--------|
| `funcionarios` | id, nome, cargo |
| `crachas` | id, numero, data_validade, funcionario_id (1:1) |

Relacionamento: cada funcionário possui um crachá (unique em `funcionario_id`).

## Páginas

| Rota | Descrição |
|------|-----------|
| `/login` | Login (mock visual do protótipo) |
| `/devnote` | DevNote (mock) |
| `/dashboard` | Dashboard (mock) |
| `/perfil` | Perfil (mock) |
| `/meudevcard` | DevCard visual (mock) |
| `/admin` | Painel ADM (contadores reais) |
| `/funcionarios` | CRUD Funcionários |
| `/crachas` | CRUD Crachás |

Páginas mockadas mantêm o conteúdo estático do protótipo HTML. Funcionários e Crachás usam banco de dados com CRUD completo.

## Estrutura (padrão web3-cc-laravel)

- Controllers em `app/Http/Controllers`
- Models Eloquent em `app/Models`
- Views Blade em `resources/views`
- Rotas protegidas com middleware `auth` em `routes/web.php`
- CSS do protótipo em `public/css`
