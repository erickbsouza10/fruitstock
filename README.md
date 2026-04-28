# 🍎 Estoque Frutas

Sistema web de gestão de estoque para frutarias, mercados e pequenos comércios, desenvolvido com Laravel e PostgreSQL. O projeto permite controlar produtos, quantidades, promoções, autenticação de usuários e painel administrativo moderno integrado com API própria.

---

## 📌 Descrição

O Estoque Frutas foi criado para facilitar o gerenciamento diário de frutas e produtos perecíveis, oferecendo controle rápido de estoque, cadastro de itens, edição de preços e visualização de produtos com baixo estoque.

Ideal para:

- Frutarias
- Hortifrútis
- Mercados locais
- Distribuidoras
- Pequenos comércios

---

## 🚀 Funcionalidades

✅ Login com autenticação via token  
✅ Dashboard administrativo  
✅ Cadastro de frutas  
✅ Edição de produtos  
✅ Exclusão de produtos  
✅ Controle de estoque  
✅ Produtos ativos/inativos  
✅ Promoções  
✅ Alertas de estoque baixo  
✅ API REST Laravel

---

## 🛠 Tecnologias Utilizadas

- Laravel 13
- PHP 8.4
- PostgreSQL
- HTML5
- CSS3
- JavaScript
- Laravel Sanctum

---

## 📂 Estrutura

```bash
app/
 ├── Models
 ├── Services
 ├── Http/Controllers

resources/views/
 ├── login.blade.php
 ├── dashboard.blade.php

 🔐 Autenticação

O sistema utiliza Laravel Sanctum com token Bearer.

Authorization: Bearer TOKEN

⚙️ Instalação
git clone URL_DO_REPOSITORIO
cd estoque-frutas
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve

🗄 Banco de Dados

Configurar no .env

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=estoque_frutas
DB_USERNAME=postgres
DB_PASSWORD=sua_senha

📈 Futuras Melhorias
Upload de imagens
Relatórios PDF
Gráficos
Controle financeiro
Multiusuário
Backup automático

👨‍💻 Autor

Desenvolvido por Erick Souza.
