# DU.HYPE Laravel — Projeto Integrador Faculdade

Versão aprimorada em Laravel do projeto acadêmico de loja de tênis DU.HYPE.

## O que foi melhorado

- Projeto reorganizado em padrão MVC do Laravel.
- Banco migrado para migrations e seeders.
- Credenciais removidas do código e centralizadas no `.env`.
- Layout claro/branco, inspirado na página original do projeto.
- Imagens reais dos tênis cadastradas nos produtos de exemplo.
- Catálogo com busca, filtro por marca e categoria.
- Página individual do produto com tamanhos, preço e estoque.
- Carrinho em sessão com atualização e remoção de itens.
- Checkout simulado com criação de pedido e baixa automática no estoque.
- Login, cadastro e logout.
- Área administrativa protegida por sessão.
- CRUD de produtos.
- Upload de imagem pelo painel admin.
- Controle de estoque por tamanho.
- Dashboard financeiro com faturamento, ticket médio, pedidos e produtos mais vendidos.
- Páginas de marcas, novidades, feed e Libras.

## Como rodar

> Requisitos: PHP 8.2+, Composer e extensão SQLite habilitada.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Acesse: `http://127.0.0.1:8000`

## Login de teste

Admin:

- E-mail: `admin@duhype.com`
- Senha: `admin123`

Cliente:

- E-mail: `cliente@duhype.com`
- Senha: `cliente123`

## Como trocar imagem de um tênis

1. Entre com o admin.
2. Clique em `Admin`.
3. Vá em `Produtos`.
4. Clique em `Editar` no produto desejado.
5. Em `Enviar imagem do computador`, escolha uma imagem `.jpg`, `.png`, `.webp`, `.gif` ou `.svg`.
6. Clique em `Salvar`.

O arquivo enviado fica salvo em:

```txt
public/images/products/custom
```

Também dá para usar uma imagem por link, preenchendo o campo `Imagem por link ou caminho` com uma URL completa ou um caminho local, por exemplo:

```txt
images/products/meu-tenis.jpg
```

## Estrutura principal

- `app/Models`: modelos Eloquent.
- `app/Http/Controllers`: regras das telas públicas, carrinho, checkout e conta.
- `app/Http/Controllers/Admin`: área administrativa.
- `database/migrations`: criação das tabelas.
- `database/seeders`: dados iniciais.
- `resources/views`: telas Blade.
- `public/css/app.css`: estilo visual.
- `public/images/products/custom`: imagens enviadas pelo painel admin.

## Observação sobre o repositório original

O projeto original tinha PHP puro, páginas soltas e conexão PDO manual. Esta versão mantém o tema da loja de tênis, recupera a cara clara da página principal e mantém as novas funcionalidades em Laravel.
