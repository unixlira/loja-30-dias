<div align="center">

# 🛒 Loja Laravel em 30 dias

**Uma loja virtual completa, construída do zero com Laravel, uma aula por dia.**

Websérie gratuita do [José Lira](https://devlira.com.br) no YouTube: em 30 aulas a gente sai de uma pasta vazia
e chega a um e-commerce com vitrine, carrinho, checkout, área do cliente, painel administrativo, testes e deploy.

[![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![MySQL 8.4](https://img.shields.io/badge/MySQL-8.4-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com)
[![Redis 7](https://img.shields.io/badge/Redis-7-DC382D?logo=redis&logoColor=white)](https://redis.io)
[![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)](https://docs.docker.com/compose/)
[![Aulas](https://img.shields.io/badge/aulas-4%20de%2030-FF8A00)](#-as-30-aulas)

[▶️ Assistir no YouTube](https://www.youtube.com/@joserobertolira7285) ·
[📘 Material de apoio grátis](https://devlira.com.br/curso-laravel/) ·
[🚀 Rodar o projeto](#-rodando-o-projeto)

</div>

---

## 🎯 Onde a gente vai chegar

A referência da série é a **[FerraKora](https://ferrakora.com)**, uma loja de verdade, no ar e vendendo todos os dias.
A loja do curso segue a mesma ideia (vitrine, departamentos, página de produto, carrinho e checkout),
escrita de um jeito que quem está começando consegue entender linha por linha.

<table>
  <tr>
    <td width="72%"><img src="docs/img/home-desktop.jpg" alt="Página inicial da FerraKora no computador"></td>
    <td width="28%"><img src="docs/img/home-celular.jpg" alt="Página inicial da FerraKora no celular"></td>
  </tr>
  <tr>
    <td align="center"><sub>Página inicial com banner e menu de departamentos</sub></td>
    <td align="center"><sub>A mesma loja no celular</sub></td>
  </tr>
  <tr>
    <td><img src="docs/img/vitrine-desktop.jpg" alt="Vitrine de produtos com filtros"></td>
    <td><img src="docs/img/vitrine-celular.jpg" alt="Vitrine no celular"></td>
  </tr>
  <tr>
    <td align="center"><sub>Vitrine com grid, filtros e paginação</sub></td>
    <td align="center"><sub>Vitrine no celular</sub></td>
  </tr>
</table>

<p align="center">
  <img src="docs/img/produto-desktop.jpg" alt="Página de produto com galeria, preço e botão de compra" width="88%"><br>
  <sub>Página do produto: galeria de fotos, avaliações, preço no Pix e no cartão e o botão de compra</sub>
</p>

> As imagens acima são da FerraKora em produção. Elas mostram o destino; o código deste repositório
> cresce aula por aula até chegar lá.

---

## 📦 O que a loja vai ter

| Para o cliente | Para quem administra |
|---|---|
| Home com banner e vitrine | Painel admin protegido por login e middleware |
| Departamentos (categorias) no menu | Cadastro de produtos, categorias e banners |
| Página de produto com fotos redimensionadas | Pedidos e cards de faturamento |
| Vitrine com carregamento infinito | E-mails em fila no Redis (cadastro, compra, cancelamento) |
| Busca de produtos | Testes automatizados |
| Carrinho na sessão (Redis) | GitHub Actions rodando os testes a cada push |
| Cadastro, login e "esqueci minha senha" | Deploy em produção com domínio |
| Checkout: identificação, entrega e resumo | |
| Área do cliente com "meus pedidos" | |

O visual é **Blade + CSS + JavaScript puro**: sem Vite, sem Tailwind, sem Node no projeto.
Tudo o que o aluno vê é um arquivo que ele abre e entende, e mudou, deu F5, apareceu.

---

## 🧱 Arquitetura

```mermaid
flowchart LR
    N[Navegador] -->|localhost:8000| X[Nginx 1.27]
    X -->|PHP-FPM| A[PHP 8.3 + Laravel 13]
    A --> M[(MySQL 8.4)]
    A --> R[(Redis 7<br>sessão, cache e filas)]
```

O Laravel segue o padrão **MVC**:

```
Navegador pede /produtos
  → ROTA        routes/web.php
  → CONTROLLER  app/Http/Controllers/ProductsController.php
  → MODEL       app/Models/Product.php  ↔  MySQL   (chega no Dia 07)
  → VIEW        resources/views/products/index.blade.php
  → o HTML volta para o navegador
```

| Serviço | Container | Porta no seu computador | Porta dentro do Docker |
|---|---|---|---|
| Nginx (a loja) | `loja_nginx` | **8000** | 80 |
| PHP-FPM + Laravel | `loja_app` | – | 9000 |
| MySQL | `loja_mysql` | **3307** | 3306 |
| Redis | `loja_redis` | **6380** | 6379 |

---

## 🚀 Rodando o projeto

### Pré-requisitos

- **Windows:** WSL2 com Ubuntu, Docker Desktop e Git (o guia passo a passo está no
  [material grátis](https://devlira.com.br/curso-laravel/)).
- **Linux ou macOS:** Docker com Compose e Git.

### Passo a passo

```bash
# 1. Baixe o projeto
git clone https://github.com/unixlira/loja-30-dias.git
cd loja-30-dias

# 2. Suba os 4 containers (a primeira vez demora uns minutos)
docker compose up -d --build

# 3. Instale as dependências do PHP e crie o .env
#    (o .env.example já aponta para os containers: mysql, redis, porta 8000)
docker compose exec app composer install
docker compose exec app cp .env.example .env
docker compose exec app php artisan key:generate

# 4. Crie as tabelas e encha a loja de produtos de teste
#    (se der "Connection refused", o MySQL ainda está ligando: espere 20 segundos e rode de novo)
docker compose exec app php artisan migrate --seed

# 5. Libere as fotos dos produtos para o navegador (cria o atalho public/storage)
docker compose exec app php artisan storage:link
```

Pronto: **http://localhost:8000** 🎉

O que já dá para abrir (até a Aula 15):

| Endereço | O que mostra |
|---|---|
| `/` | Home com banner, departamentos e o carrossel "Destaques da semana" |
| `/produtos` | Vitrine com os produtos do banco, em grid e com paginação |
| `/produtos?departamento=cozinha` | Vitrine filtrada por departamento |
| `/produtos?busca=panela` | Busca pelo nome e pela descrição (campo no topo da loja) |
| `/produtos/jogo-de-panelas` | Página do produto pelo slug: galeria com fotos do storage, estoque e "Veja também" |
| `/sobre` | Página Sobre |

> **Dentro x fora do Docker.** O Laravel fala com o banco por `mysql:3306` (rede interna do Docker).
> O seu editor (PhpStorm, DBeaver, VS Code) conecta de fora, por **`127.0.0.1:3306`**, usuário `loja` e senha `secret`.

> **Fotos dos produtos:** `art loja:foto jogo-de-panelas caminho/da/foto.jpg` corta, reduz para 800 x 800 e guarda no storage.

> **Quer o código de uma aula específica?** Cada aula é um commit (`Dia 10: ...`, `Dia 11: ...`).
> Veja a lista com `git log --oneline` e volte para uma aula com `git checkout <código do commit>`.

### Atalho usado nas aulas

```bash
echo "alias art='docker compose exec app php artisan'" >> ~/.bashrc && source ~/.bashrc
art route:list --except-vendor
```

### Comandos do dia a dia

| Comando | Para quê |
|---|---|
| `docker compose up -d` | Liga o ambiente (depois de reiniciar o computador) |
| `docker compose down` | Desliga os containers (os dados do banco ficam guardados) |
| `docker compose logs -f app` | Mostra os erros do PHP ao vivo |
| `docker compose exec app bash` | Entra no container do PHP |
| `art make:controller NomeController` | Cria um controller |
| `art migrate` | Aplica as migrations no banco |
| `docker compose exec app tail -n 50 storage/logs/laravel.log` | Últimos erros da aplicação |

---

## 🗂️ Estrutura do repositório

```
loja-30-dias/
├── docker/
│   ├── nginx/default.conf      ← o Nginx entrega a pasta public do Laravel
│   └── php/Dockerfile          ← PHP 8.3 com as extensões da loja e o Composer
├── docker-compose.yml          ← os 4 containers: app, nginx, mysql e redis
├── docs/img/                   ← imagens deste README
└── src/                        ← o projeto Laravel
    ├── app/Http/Controllers/   ← os "gerentes": HomeController, ProductsController
    ├── app/Models/             ← as tabelas do banco viram classes
    ├── database/migrations/    ← a estrutura das tabelas, versionada
    ├── public/                 ← a única pasta exposta na internet (CSS, JS, imagens)
    ├── resources/views/        ← as telas em Blade
    ├── routes/web.php          ← os endereços da loja
    └── tests/                  ← testes automatizados
```

---

## 📅 As 30 aulas

Cada aula tem até 30 minutos e termina com um commit. Para ver o código de um dia específico,
navegue pelo [histórico de commits](https://github.com/unixlira/loja-30-dias/commits/main).

| | Dia | Aula | |
|---|---|---|---|
| **Módulo 1 · Ambiente** | 01 | Apresentação do projeto | ✅ |
| | 02 | Docker do zero: PHP, Nginx, MySQL, Redis e Laravel 13 | ✅ |
| | 03 | Git e GitHub com SSH, as pastas do Laravel e o artisan | ✅ |
| **Módulo 2 · MVC e o visual** | 04 | Rotas e Controllers | ✅ |
| | 05 | Blade e o primeiro CSS | 🔜 |
| | 06 | Migrations: categorias e produtos | |
| | 07 | Models, Eloquent e relacionamentos | |
| | 08 | Seeders e factories | |
| | 09 | Vitrine com grid de CSS e paginação | |
| **Módulo 3 · A loja funcionando** | 10 | Home: banner e vitrine | |
| | 11 | Departamentos (categorias) no menu | |
| | 12 | Página do produto | |
| | 13 | Upload e redimensionamento de imagens | |
| | 14 | Carregamento infinito da vitrine | |
| | 15 | Carrinho na sessão (Redis) | |
| | 16 | Busca de produtos | |
| | 17 | Cadastro e login do cliente | |
| | 18 | Esqueci minha senha e e-mails (Mailpit) | |
| | 19 | Área do cliente: meus pedidos | |
| | 20 | Checkout: identificação, entrega e resumo | |
| | 21 | Pagamento | |
| **Módulo 4 · Admin e segurança** | 22 | Painel admin e proteção por middleware | |
| | 23 | CRUD de produtos | |
| | 24 | CRUD de categorias e banners | |
| | 25 | Pedidos e cards do financeiro | |
| | 26 | Filas no Redis: e-mails de cadastro, compra e cancelamento | |
| **Módulo 5 · Qualidade e deploy** | 27 | Testes automatizados | |
| | 28 | Segurança: validação, CSRF, limite de tentativas | |
| | 29 | GitHub Actions: testes a cada push | |
| | 30 | Deploy em produção com domínio | |

Aula nova **todo dia às 16h** no [YouTube](https://www.youtube.com/@joserobertolira7285).
O PDF de cada aula, com todo o código e os comandos, fica em **[devlira.com.br/curso-laravel](https://devlira.com.br/curso-laravel/)**.

---

## 🔐 Segurança, desde o primeiro dia

- O **`.env` nunca vai para o Git**: ele guarda senhas e chaves (banco, pagamento, e-mail). O `.gitignore` do Laravel já bloqueia.
- A pasta **`vendor`** também fica de fora: ela é recriada com `composer install`.
- Senhas de usuários são guardadas como **hash**, nunca em texto.

---

## 🙋 Dúvidas

Travou em algum passo? Deixe a pergunta nos comentários da aula no YouTube.
Achou um erro no código? Abra uma [issue](https://github.com/unixlira/loja-30-dias/issues).

---

<div align="center">

Feito com ☕ por **[José Lira](https://devlira.com.br)**, líder técnico e desenvolvedor PHP sênior.

Se este projeto te ajudou, deixa uma ⭐ no repositório e compartilha com quem está começando.

</div>
