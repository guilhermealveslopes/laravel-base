# Base Laravel — Painel Administrativo

Base reutilizável Laravel 9 com painel administrativo (TailAdmin), autenticação web (`laravel/ui`) e gerenciamento de usuários.

## Requisitos

- PHP ^8.0
- Composer
- Node.js + npm
- MySQL (ou outro banco suportado pelo Laravel)

## Instalação

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure as credenciais do banco em `.env` e rode:

```bash
php artisan migrate --seed
npm install
npm run dev
php artisan serve
```

Acesse `http://localhost:8000` e faça login com:

- **E-mail:** `admin@admin.com`
- **Senha:** `admin123`

## Estrutura

- Login/registro/reset de senha em `/login`, `/register`, `/password/reset`
- Painel administrativo em `/admin`
- CRUD de usuários em `/admin/users`
