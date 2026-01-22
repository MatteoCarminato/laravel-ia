# Módulo Product

## Propósito

Gerenciar o ciclo de vida completo de produtos no sistema, incluindo criação, leitura, atualização e exclusão de dados de produtos com persistência em banco de dados.

## Rotas

O módulo expõe as seguintes rotas RESTful através do resource `products`:

| Método | Rota | Ação | Descrição |
|--------|------|------|-----------|
| GET | `/products` | index | Lista todos os produtos |
| POST | `/products` | store | Cria um novo produto |
| GET | `/products/{id}` | show | Exibe um produto específico |
| PUT/PATCH | `/products/{id}` | update | Atualiza um produto existente |
| DELETE | `/products/{id}` | destroy | Deleta um produto |

## Responsabilidades do Controller

`App\Http\Controllers\ProductController`

**Thin Controller Pattern:**
- Valida dados de entrada (request)
- Injeta dependências das Services
- Delega lógica de negócio para Services
- Retorna respostas HTTP

**Métodos:**
- `index()` - Retorna todos os produtos sem filtros
- `store()` - Valida entrada e chama StoreProductService
- `show()` - Retorna um produto pelo ID (Model Binding)
- `update()` - Valida entrada e chama UpdateProductService
- `destroy()` - Chama DeleteProductService e retorna 204 No Content

## Services por Ação

### StoreProductService
- **Responsabilidade**: Criar novo produto
- **Entrada**: Array com dados do produto
- **Saída**: Instância de Product criada
- **Lógica**: Delega criação ao Eloquent via `Product::create()`

### UpdateProductService
- **Responsabilidade**: Atualizar produto existente
- **Entrada**: Instância de Product + Array com dados atualizados
- **Saída**: Instância de Product atualizada
- **Lógica**: Aplica `update()` no modelo e retorna instância atualizada

### DeleteProductService
- **Responsabilidade**: Deletar produto
- **Entrada**: Instância de Product
- **Saída**: Void
- **Lógica**: Chama `delete()` no modelo

## Responsabilidade do Model

`App\Models\Product`

- Define relacionamentos (se aplicável)
- Define casting de atributos (se aplicável)
- Define fillable/guarded para atribuição em massa
- **Não contém**: lógica de negócio, validações complexas

## Fluxo de Dados

```
Request HTTP
    ↓
ProductController (valida)
    ↓
Service (executa lógica de negócio)
    ↓
Product Model (persiste no BD)
    ↓
Response HTTP
```

### Exemplo: Criar Produto

```
POST /products
{
  "name": "Notebook",
  "description": "Notebook Dell",
  "price": 3500.00,
  "sku": "DELL-001",
  "quantity": 5
}
    ↓
ProductController::store() valida os dados
    ↓
StoreProductService::execute() recebe dados validados
    ↓
Product::create($data) persiste no banco
    ↓
Retorna instância de Product criada (201 Created)
```

## Validações

**Store:**
- `name`: obrigatório, string
- `description`: opcional, string
- `price`: obrigatório, numérico, mínimo 0
- `sku`: obrigatório, string, único na tabela
- `quantity`: obrigatório, inteiro, mínimo 0

**Update:**
- Todos os campos são opcionais (some)
- `sku`: valida unicidade excluindo o próprio registro

## Estrutura de Arquivos

```
app/
├── Http/
│   └── Controllers/
│       └── ProductController.php
├── Models/
│   └── Product.php
└── Services/
    └── Product/
        ├── StoreProductService.php
        ├── UpdateProductService.php
        └── DeleteProductService.php

database/
├── factories/
│   └── ProductFactory.php
├── migrations/
│   └── 2026_01_22_000000_create_products_table.php
└── seeders/
    └── ProductSeeder.php

routes/
└── web.php (contém Route::resource('products', ...))
```
