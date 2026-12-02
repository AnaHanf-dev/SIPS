<p align="center">
  <img src="public/IMAGENS/LOGOS/Logo_nome.png" alt="SIPS" width="260">
</p>
<h1 align="center">Sistema Integrado de Patrimônio SESI</h1>
<p align="center">Gestão patrimonial, organização e rastreabilidade em um único sistema.</p>
<p align="center">
  <img src="https://img.shields.io/badge/Status-Em%20desenvolvimento-B91C1C?style=flat-square" alt="Status">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.4-777BB4?style=flat-square" alt="PHP 8.4">
  <img src="https://img.shields.io/badge/MySQL-Banco%20de%20dados-4479A1?style=flat-square" alt="MySQL">
  <img src="https://img.shields.io/badge/Vite-8-646CFF?style=flat-square" alt="Vite 8">
</p>
<p align="center">
<a href="#sobre-o-projeto">Sobre</a> • <a href="#funcionalidades">Funcionalidades</a> • <a href="#tecnologias">Tecnologias</a> • <a href="#arquitetura">Arquitetura</a> • <a href="#instalação">Instalação</a> • <a href="#documentação-da-api">API</a>
</p>

---

## Sobre o projeto

O **SIPS (Sistema Integrado de Patrimônio SESI)** é uma aplicação web desenvolvida no contexto do curso técnico em Desenvolvimento de Sistemas, com o objetivo de centralizar e otimizar a gestão dos bens patrimoniais da unidade escolar. A proposta consiste em facilitar a identificação, a localização e a movimentação dos bens, reduzindo a dependência de controles manuais e proporcionando maior organização e rastreabilidade.

### Objetivos

- Centralizar os registros de patrimônios e seus responsáveis.
- Organizar a localização dos bens por áreas, blocos e salas.
- Facilitar o controle de empréstimos e movimentações.
- Diferenciar as permissões de funcionários e administradores.
- Oferecer uma interface web responsiva, com foco no acesso móvel.

## Funcionalidades

| Módulo | Situação identificada no código |
| --- | --- |
| Autenticação | Login e logout implementados |
| Funcionários | Cadastro, consulta, edição e exclusão na API |
| Áreas, blocos e salas | Operações de gerenciamento na API |
| Patrimônios | Gerenciamento e busca por código na API |
| Empréstimos | Operações de gerenciamento na API |
| Painel administrativo | Interface, rotas e middlewares presentes |
| Perfil | Interface e rotas de consulta e alteração de foto |
| Histórico de movimentações | Estrutura de banco presente; fluxo completo a validar |
| Mapa interativo | Planejado |
| Leitura de QR Code e código de barras | Planejada |
| Alertas e notificações | Planejados |

A presença de código não implica que todos os fluxos estejam integralmente testados ou prontos para produção.

## Tecnologias

| Camada | Tecnologias |
| --- | --- |
| Back-end | PHP, Laravel 13, Eloquent ORM |
| Front-end | Blade, HTML, CSS, JavaScript, Bootstrap 5.3, jQuery |
| Interface | Montserrat, Bootstrap Icons, SweetAlert2 |
| Banco de dados | MySQL (ambiente proposto), migrations |
| Build | Composer, npm, Vite 8, Tailwind CSS 4 (dependência configurada) |
| Testes de API | Postman |
| Prototipação e gestão | Figma, Trello, ScrumBan |
| Versionamento | Git e GitHub |

## Arquitetura

O sistema utiliza a estrutura MVC do Laravel, separando a apresentação, a lógica da aplicação e o acesso aos dados.

```mermaid
flowchart LR
 A[Interface Blade / JavaScript] --> B[Rotas Web e API]
 B --> C[Middleware quando aplicável]
 C --> D[Controllers]
 D --> E[Models / Eloquent]
 E --> F[(Banco de dados)]
```

### Organização do repositório

```text
SIPS/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── postman/collections/
├── public/IMAGENS/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   ├── api.php
│   └── web.php
├── tests/
├── .env.example
├── composer.json
├── package.json
└── README.md
```

### Banco de dados

| Entidade | Responsabilidade |
| --- | --- |
| `funcionarios` | Cadastro de funcionários |
| `area_escola` | Áreas da unidade escolar |
| `bloco` | Blocos vinculados às áreas |
| `salas` | Ambientes vinculados aos blocos |
| `patrimonio` | Registro dos bens patrimoniais |
| `emprestimo` | Registro de empréstimos e devoluções |
| `log_movimentacao` | Origem, destino, responsável, data e motivo da movimentação |
| `funci_token` | Tokens de autenticação |
| `admin` | Identificação dos administradores |

Consulte as [migrations](database/migrations) para as definições completas.

## Instalação

### Pré-requisitos

- PHP 8.4 recomendado, compatível com as dependências (restrição declarada no composer.json: `^8.3`).
- Composer 2.
- Node.js 22.12+ ou 24 LTS compatível com Vite 8 e npm.
- MySQL e Git.

### 1. Clonar o repositório

```bash
git clone https://github.com/AnaHanf-dev/SIPS.git
cd SIPS
```

### 2. Instalar as dependências

```bash
composer install
npm ci
```

### 3. Configurar o ambiente

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Linux ou macOS:

```bash
cp .env.example .env
```

```bash
php artisan key:generate
```

### 4. Configurar o banco

Crie um banco vazio chamado `sips_laravel`. O `.env.example` utiliza SQLite; para o ambiente MySQL, ajuste as seguintes variáveis no `.env`:

```dotenv
APP_NAME=SIPS
APP_ENV=local
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sips_laravel
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

```bash
php artisan migrate
```

**Importante:** o seeder padrão não cria um funcionário administrador do SIPS. A conta inicial deve ser provisionada por procedimento autorizado, com senha armazenada por hash.

### 5. Executar o sistema

```bash
npm run build
php artisan serve
```

Acesse [http://127.0.0.1:8000](http://127.0.0.1:8000). Durante o desenvolvimento, utilize `npm run dev` em um terminal separado para atualizar os recursos do front-end. O Laravel Herd também pode ser utilizado.

As instruções foram elaboradas a partir dos arquivos do repositório, mas ainda precisam ser validadas em uma instalação limpa.

## Documentação da API

Principais rotas existentes em [routes/api.php](routes/api.php):

| Método | Endpoint | Finalidade |
| --- | --- | --- |
| POST | `/api/login` | Autenticar funcionário |
| POST | `/api/logout` | Encerrar sessão |
| POST | `/api/salvar_funcionario` | Cadastrar funcionário |
| GET | `/api/listar_funcionarios` | Listar funcionários |
| PUT | `/api/alterar_funcionario` | Alterar funcionário |
| DELETE | `/api/deletar_funcionario` | Excluir funcionário |
| GET | `/api/listar_areas` | Listar áreas |
| GET | `/api/listar_blocos` | Listar blocos |
| GET | `/api/listar_salas` | Listar salas |
| GET | `/api/listar_patrimonios` | Listar patrimônios |
| GET | `/api/buscar_por_codigo` | Buscar patrimônio |
| POST | `/api/salvar_patrimonio` | Cadastrar patrimônio |
| PUT | `/api/alterar_patrimonio` | Alterar patrimônio |
| DELETE | `/api/deletar_patrimonio` | Excluir patrimônio |
| GET | `/api/listar_emprestimos` | Listar empréstimos |
| POST | `/api/salvar_emprestimo` | Cadastrar empréstimo |
| PUT | `/api/alterar_emprestimo` | Alterar empréstimo |
| DELETE | `/api/deletar_emprestimo` | Excluir empréstimo |

Para consultar todas as rotas:

```bash
php artisan route:list --path=api
```

A coleção de requisições encontra-se em [postman/collections](postman/collections).

### Autenticação e autorização

O login utiliza tokens próprios, armazenados em `funci_token`, com validade de sete dias. As rotas protegidas pelo `AdminMiddleware` aceitam os cabeçalhos:

```http
Authorization: Bearer <token>
X-Funcionario-Id: <id_do_funcionario>
```

O logout invalida o token correspondente. Laravel Sanctum também está presente nas dependências, mas o login de funcionários utiliza a implementação própria do SIPS.

Antes da implantação, revise a cobertura dos middlewares, as permissões e o tratamento de dados pessoais. Nunca publique senhas, tokens, dados reais de funcionários ou arquivos `.env`, inclusive em coleções de teste.

## Interface

Aplicação web com foco em dispositivos móveis, identidade visual vermelha e branca, tipografia Montserrat e componentes reutilizáveis.

| Rota web | Tela |
| --- | --- |
| `/` | Apresentação |
| `/entrar` | Login |
| `/home` | Página inicial |
| `/painel` | Painel administrativo |
| `/perfil` | Perfil do funcionário |

Consulte as interfaces em [resources/views](resources/views).

## Metodologia de desenvolvimento

O projeto adota **ScrumBan**, combinando planejamento incremental e gerenciamento visual das tarefas. O processo envolve levantamento de requisitos, modelagem, prototipação, desenvolvimento, integração e testes.

## Testes e próximos passos

```bash
php artisan test
```

- [ ] Consolidar os fluxos de movimentação e histórico.
- [ ] Integrar a leitura de códigos e o mapa patrimonial.
- [ ] Implementar alertas e notificações.
- [ ] Revisar segurança e permissões.
- [ ] Ampliar testes automatizados e validar a instalação em ambiente limpo.

## Equipe e documentação complementar

Projeto acadêmico desenvolvido no contexto do SESI/SENAI — Desenvolvimento de Sistemas, 2026.

- [Contribuidores](https://github.com/AnaHanf-dev/SIPS/graphs/contributors)
- [Issues](https://github.com/AnaHanf-dev/SIPS/issues)
- [Rotas web](routes/web.php)
- [Rotas da API](routes/api.php)
- [Migrations](database/migrations)

Os documentos de escopo, protótipos e demais artefatos poderão ser vinculados quando seus endereços oficiais estiverem disponíveis.

## Licença

As condições específicas de distribuição do SIPS ainda precisam ser formalizadas. A licença MIT do framework Laravel não determina, por si só, a licença do projeto SIPS.

---
<p align="center"><strong>SIPS — Sistema Integrado de Patrimônio SESI</strong><br>2026</p>
