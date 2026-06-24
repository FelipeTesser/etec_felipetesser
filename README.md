# Portal Acadêmico ETEC — Neo-Brutalisme Style 🚀

Sistema de controle e consulta acadêmica desenvolvido em **Laravel** com autenticação **Laravel Breeze**. A interface foi totalmente customizada seguindo a identidade visual **Neo-Brutalista** (alta fidelidade em Branco, Preto e Vermelho), trazendo um design cru, moderno e de alto impacto visual, ideal para o ecossistema escolar.

O projeto está totalmente integrado a um banco de dados relacional (MySQL) para gerenciar o fluxo de autenticação e os registros de rendimento e assiduidade dos alunos de forma dinâmica.

---

## 🛠️ Tecnologias Utilizadas

* **Framework PHP:** Laravel (v11.x)
* **Ecossistema de Autenticação:** Laravel Breeze
* **Estilização CSS:** Tailwind CSS (via Vite)
* **Banco de Dados:** MySQL
* **Linguagem de Template:** Blade (Laravel Components)

---

## 📊 Estrutura e Recursos do Sistema

* **Portal Público:** Páginas institucionais de fácil acesso para visitantes e futuros alunos.
  * `Home (Welcome)`: Portal de entrada com links rápidos para a área do aluno.
  * `Cursos`: Listagem dos cursos técnicos oferecidos (Eixo: Gestão e Negócios).
  * `Eventos`: Calendário de palestras, workshops e semanas técnicas.
* **Área Restrita (Dashboard):** Painel protegido por autenticação que consome dados reais do banco:
  * Saudação dinâmica baseada no usuário logado via `Auth::user()`.
  * Card de **Rendimento** exibindo o Curso, Módulo e Menção Geral.
  * Card de **Faltas** com contador de assiduidade integrado.
  * Card de **Matrícula** indicando a situação cadastral na secretaria.
* **Segurança e Rotas:**
  * Tratamento customizado de erros com **Página 404 Brutalista** via `Route::fallback`.
  * Criptografia de senhas nativa utilizando algoritmos robustos de hash.

---

## 🚀 Como Executar o Projeto Localmente

Siga os passos abaixo para clonar, configurar e rodar a aplicação na sua máquina:

### 1. Pré-requisitos
Certifique-se de ter instalado em seu ambiente de desenvolvimento:
* PHP (>= 8.2)
* Composer
* Node.js & NPM
* Servidor MySQL (XAMPP, WampServer ou Docker)

### 2. Instalação das Dependências
No terminal da raiz do projeto, execute os comandos para instalar as bibliotecas do PHP e do ecossistema Node:
```bash
composer install
npm install

```

### 3. Configuração do Banco de Dados (.env)

Crie o seu arquivo de configuração local a partir do exemplo do framework:

```bash
cp .env.example .env

```

Abra o arquivo `.env` gerado e configure as credenciais do seu MySQL local:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=etec_felipe
DB_USERNAME=root
DB_PASSWORD=

```

*Nota: Lembre-se de abrir o phpMyAdmin (ou seu gerenciador de banco) e criar o banco de dados vazio chamado `etec_felipe` antes do próximo passo.*

### 4. Gerar a Chave da Aplicação e Migrations

Gere a chave criptográfica de segurança do Laravel e rode as migrações para estruturar as tabelas e alimentar o banco com os dados fictícios do Felipe (Seeder):

```bash
php artisan key:generate
php artisan migrate --seed

```

### 5. Iniciar os Servidores locais

Abra dois terminais na raiz do projeto e execute os comandos abaixo para manter os servidores do PHP e do compilador de assets (Tailwind/Vite) ativos:

* **Terminal 1 (PHP Server):**

```bash
  php artisan serve

```

* **Terminal 2 (Vite Compiler):**

```bash
  npm run dev

```

Acesse a aplicação pelo navegador através do endereço: `http://localhost:8000`

---

## 🔒 Credenciais de Teste Corporativo (Felipe)

Para testar o fluxo completo do Dashboard com dados preenchidos automaticamente pelo Seeder, utilize as seguintes credenciais na tela de login:

* **E-mail:** `felipe.oliveira@etec.sp.gov.br`
* **Senha:** `senha123`

```
