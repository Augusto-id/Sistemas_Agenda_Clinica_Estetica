# Sistema Clinica Estetica Debora Alves

Sistema web de agendamento para uma clinica estetica, desenvolvido com Laravel 12 no back-end e React/Inertia no front-end.

O projeto possui area publica, cadastro e login de clientes, area administrativa, calendario de agenda, reservas, cancelamentos e geracao automatica de horarios disponiveis.

## Tecnologias

| Tecnologia | Uso |
|---|---|
| PHP 8.2+ | Linguagem do back-end |
| Laravel 12 | Framework principal |
| MySQL | Banco de dados |
| React | Interface do usuario |
| Inertia.js | Integracao Laravel + React |
| Vite | Build e servidor de assets |
| Tailwind CSS | Estilizacao |
| FullCalendar | Calendario de agendamentos |

## Pre-requisitos

Antes de rodar o projeto, instale:

- PHP 8.2 ou superior
- Composer
- Node.js e npm
- MySQL, por exemplo via XAMPP

No Windows/PowerShell, se o comando `npm` estiver bloqueado pela politica de execucao, use `npm.cmd`.

## Como Rodar

Entre na pasta do projeto:

```powershell
cd C:\Users\Augusto\Documents\Sistema_Clinica_Estetica_Debora_Agenda
```

Instale as dependencias PHP:

```powershell
composer install
```

Instale as dependencias JavaScript:

```powershell
npm.cmd install
```

Crie/configure o arquivo `.env`:

```powershell
copy .env.example .env
php artisan key:generate
```

Se o arquivo `.env` ja existir, apenas confira a configuracao do banco.

## Configuracao do Banco

O projeto esta configurado para MySQL. No `.env`, ajuste estes campos de acordo com o seu ambiente:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinica_estetica
DB_USERNAME=root
DB_PASSWORD=root
```

Se estiver usando XAMPP e o usuario `root` nao tiver senha, deixe:

```env
DB_PASSWORD=
```

Crie o banco `clinica_estetica` no MySQL/phpMyAdmin e rode as migrations com seeders:

```powershell
php artisan migrate --seed
```

## Iniciar o Projeto

Use dois terminais.

Terminal 1, servidor Laravel:

```powershell
php artisan serve
```

Terminal 2, Vite:

```powershell
npm.cmd run dev
```

Acesse:

```text
http://localhost:8000
```

Tambem existe o script:

```powershell
composer dev
```

Ele tenta iniciar Laravel, fila, logs e Vite ao mesmo tempo. Para diagnosticar problemas, os dois terminais separados costumam ser mais simples.

## Acessos Padrao

Depois de rodar `php artisan migrate --seed`, os seeders criam:

| Perfil | URL | Usuario | Senha |
|---|---|---|---|
| Cliente | `/login` | `cliente@teste.com` | `senha123` |
| Admin | `/admin/login` | `admin@teste.com` | `admin123` |

## Rotas Principais

| Rota | Descricao |
|---|---|
| `/` | Pagina inicial publica |
| `/sobre` | Pagina sobre |
| `/procedimentos` | Lista publica de procedimentos |
| `/contato` | Contato |
| `/login` | Login do cliente |
| `/register` | Cadastro do cliente |
| `/agenda` | Agenda do cliente |
| `/meus-agendamentos` | Agendamentos do cliente |
| `/admin/login` | Login administrativo |
| `/admin/agenda` | Gestao da agenda |
| `/admin/clientes` | Listagem de clientes |

## Estrutura Principal

```text
app/
  Console/Commands/AgendaGerarCommand.php
  Http/Controllers/
  Http/Middleware/
  Models/
  Services/DisponibilidadeService.php

database/
  migrations/
  seeders/

resources/
  css/
  js/
    Layouts/
    Pages/
      Admin/
      Cliente/
      Public/
  views/

routes/
  web.php
  console.php
```

## Pastas Geradas ou Dispensaveis

Estas pastas nao fazem parte do codigo-fonte principal e podem ser recriadas:

| Pasta | Observacao |
|---|---|
| `vendor/` | Dependencias PHP. Recria com `composer install`. |
| `node_modules/` | Dependencias JS. Recria com `npm.cmd install`. |
| `public/build/` | Build do Vite. Recria com `npm.cmd run build`. |
| `storage/framework/views/` | Cache de views. Limpa com `php artisan view:clear`. |
| `storage/logs/` | Logs da aplicacao. Pode limpar se nao precisar investigar erros. |
| `Site/` | Parece ser uma versao estatica antiga do site. O sistema atual usa Laravel + React em `resources/js`. |

## Comandos Uteis

Listar rotas:

```powershell
php artisan route:list
```

Rodar testes:

```powershell
php artisan test
```

Gerar slots de agenda manualmente:

```powershell
php artisan agenda:gerar --dias=90
```

Limpar caches:

```powershell
php artisan optimize:clear
```

Build de producao:

```powershell
npm.cmd run build
```

## Observacoes

- O sistema usa sessoes customizadas para cliente e admin.
- O calendario usa horarios salvos na tabela `agenda`.
- A disponibilidade automatica e controlada por `app/Services/DisponibilidadeService.php`.
- A pasta `Site/` nao parece ser usada pela aplicacao Laravel atual.
