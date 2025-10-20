# Gestão de Grupos

Descrição
- Aplicação web construída com Laravel (Blade + Livewire) para gestão de grupos econômicos, bandeiras, unidades, colaboradores e relatórios.
- Principais tecnologias: PHP 8.2+, Laravel 12, Livewire 3.x, Blade. Utiliza maatwebsite/excel para importação/exportação de planilhas.

Instalação — itens necessários
- PHP >= 8.2 com extensões comuns: pdo, pdo_sqlite (ou pdo_mysql/pdo_pgsql), mbstring, openssl, json, fileinfo.
- Composer
- Banco de dados: SQLite (recomendado para desenvolvimento) ou MySQL/Postgres
- (Opcional) Node.js e npm (para compilar assets, se necessário)

Instalação — passo a passo (Composer + Artisan)
1. Clone o repositório:
   git clone https://github.com/joysseis/gestao-grupos.git
   cd gestao-grupos

2. Instale dependências PHP:
   composer install

3. Copie o arquivo de ambiente e configure:
   cp .env.example .env

   Para usar SQLite (rápido para desenvolvimento):
   mkdir -p database
   touch database/database.sqlite
   edite o arquivo .env e ajuste:
     DB_CONNECTION=sqlite
     DB_DATABASE="${PWD}/database/database.sqlite"

   Para MySQL/Postgres: preencha DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME e DB_PASSWORD no .env.

4. Gere a chave da aplicação:
   php artisan key:generate

5. Execute as migrations:
   php artisan migrate

6. (Opcional) Crie o link simbólico para storage:
   php artisan storage:link

7. (Opcional) Se o projeto usar assets com Vite/Node, instale e construa os assets:
   npm install
   npm run build
   (ou para desenvolvimento: npm run dev)

8. Inicie o servidor de desenvolvimento:
   php artisan serve
   Acesse: http://localhost:8000

Uso
- A rota raiz / redireciona para a lista de grupos econômicos.
- Rotas principais (Livewire):
  - /grupo-economico — Lista de grupos econômicos
  - /grupo-economico/create — Criar grupo econômico
  - /grupo-economico/edit/{id} — Editar grupo econômico
  - /bandeiras — Lista de bandeiras
  - /bandeiras/novo — Criar bandeira
  - /bandeiras/editar/{id} — Editar bandeira
  - /unidades — Lista de unidades
  - /unidades/novo — Criar unidade
  - /unidades/editar/{id} — Editar unidade
  - /colaboradores — Lista de colaboradores
  - /colaboradores/novo — Criar colaborador
  - /colaboradores/editar/{id} — Editar colaborador
  - /relatorios/colaboradores — Relatórios de colaboradores

Comandos úteis
- composer install
- php artisan key:generate
- php artisan migrate
- php artisan storage:link
- php artisan serve
- php artisan test (executa testes)

Observações rápidas
- Por padrão o .env.example está configurado para usar sqlite.
- Verifique permissões de storage/ e bootstrap/cache/ se houver problemas de escrita.
- Se faltar extensões PHP, instale-as conforme a mensagem de erro de php.

----
Este README foi gerado e adicionado ao repositório por solicitação do mantenedor.