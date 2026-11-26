# Agenda para Clínica de Estética

Sistema web desenvolvido como trabalho de extensão da UNIFOR-MG. Clientes consultam a disponibilidade, reservam procedimentos e acompanham seus agendamentos. A equipe da clínica usa um painel separado para organizar horários e reservas.

## O que o sistema faz

- **Área pública:** apresenta a clínica, os procedimentos ativos e os canais de contato.
- **Área do cliente:** cadastro, login, calendário de horários disponíveis, reserva e cancelamento.
- **Área administrativa:** calendário, listagem de clientes, criação e bloqueio de horários e gestão de reservas.

A agenda gera horários de uma hora de terça a sábado, respeitando o expediente e os feriados definidos no [serviço de disponibilidade](app/Services/DisponibilidadeService.php). Ao reservar, o back-end bloqueia o registro do horário durante a transação e verifica se ele continua disponível e comporta a duração do procedimento. Um cancelamento preserva o registro da reserva e libera o horário para outra pessoa.

**Stack:** PHP 8.2+, Laravel 12, MySQL, React 19, Inertia.js, FullCalendar, Tailwind CSS e Vite.

## Rodar localmente

Você vai precisar de PHP 8.2+ com as extensões `pdo_mysql` e `fileinfo`, Composer 2, MySQL e Node.js 20.19+ na linha 20 ou 22.12+.

```bash
git clone https://github.com/Augusto-id/Sistemas_Agenda_Clinica_Estetica.git
cd Sistemas_Agenda_Clinica_Estetica
composer install
npm ci
```

Crie o arquivo de configuração a partir de `.env.example`. Se já tiver um `.env`, use o arquivo existente.

```bash
cp .env.example .env
php artisan key:generate
```

No PowerShell, use `Copy-Item .env.example .env`. Caso o PowerShell bloqueie o script do npm, execute `npm.cmd` no lugar de `npm`.

Crie um banco local vazio chamado `clinica_estetica` e ajuste os campos abaixo no `.env` com as credenciais do seu MySQL.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinica_estetica
DB_USERNAME=root
DB_PASSWORD=
```

No banco local, crie as tabelas, carregue os dados de demonstração e inicie o servidor:

```bash
php artisan migrate --seed
php artisan serve
```

Em outro terminal, na raiz do projeto, rode `npm run dev`. Abra [localhost:8000](http://localhost:8000).

### Experimente o fluxo

| Perfil | Página de login | E-mail | Senha |
| --- | --- | --- | --- |
| Cliente | `/login` | `cliente@teste.com` | `senha123` |
| Administrador | `/admin/login` | `admin@teste.com` | `admin123` |

As contas são para demonstração local. Para experimentar, entre como cliente, selecione um procedimento e reserve um horário futuro em **Agenda**. A reserva aparece em **Meus agendamentos** e na agenda administrativa. Cancele a reserva com mais de 30 minutos de antecedência e confira se o horário volta a aparecer como disponível.

## Onde está o código

| Caminho | Responsabilidade |
| --- | --- |
| [`routes/web.php`](routes/web.php) | Rotas públicas, do cliente e da administração |
| [`app/Http/Controllers`](app/Http/Controllers) | Validação e fluxos de agendamento por perfil |
| [`app/Services/DisponibilidadeService.php`](app/Services/DisponibilidadeService.php) | Geração de horários conforme expediente e feriados |
| [`app/Models/Agenda`](app/Models/Agenda) | Modelos de horário, reserva e procedimento |
| [`resources/js/Pages`](resources/js/Pages) | Telas React para cada área |
| [`database`](database) | Migrations e dados de demonstração |

## Comandos úteis

```bash
npm run build                    # Gera os assets que o Laravel serve sem o Vite em execução
php artisan test                 # Executa a suíte existente
php artisan agenda:gerar --dias=90  # Gera os horários manualmente
```

Rode `npm run build` antes de executar os testes em um checkout novo.
