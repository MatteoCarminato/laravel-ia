# Diagramas do Módulo Product

## Fluxo de Requisição (Flow Diagram)

```mermaid
graph TD
    A["HTTP Request<br/>(GET/POST/PUT/DELETE)"] --> B["ProductController"]
    
    B -->|index| C["Product::all()"]
    B -->|store| D["Validação de Dados"]
    B -->|show| E["Product Binding<br/>(Model Binding)"]
    B -->|update| F["Validação de Dados"]
    B -->|destroy| G["Delete Service"]
    
    D --> H["StoreProductService::execute()"]
    F --> I["UpdateProductService::execute()"]
    G --> J["DeleteProductService::execute()"]
    
    C --> K["Database: products table"]
    H --> K
    E --> K
    I --> K
    J --> K
    
    K --> L["HTTP Response"]
    
    style A fill:#e1f5ff
    style B fill:#fff3e0
    style H fill:#f3e5f5
    style I fill:#f3e5f5
    style J fill:#f3e5f5
    style K fill:#e8f5e9
    style L fill:#e1f5ff
```

## Interação entre Services

```mermaid
graph LR
    PC["ProductController"]
    
    PC -->|store| SPS["StoreProductService"]
    PC -->|update| UPS["UpdateProductService"]
    PC -->|destroy| DPS["DeleteProductService"]
    
    SPS --> PM1["Product Model"]
    UPS --> PM2["Product Model"]
    DPS --> PM3["Product Model"]
    
    PM1 --> DB["Database"]
    PM2 --> DB
    PM3 --> DB
    
    style PC fill:#fff3e0
    style SPS fill:#f3e5f5
    style UPS fill:#f3e5f5
    style DPS fill:#f3e5f5
    style PM1 fill:#e8f5e9
    style PM2 fill:#e8f5e9
    style PM3 fill:#e8f5e9
    style DB fill:#e0e0e0
```

## Ciclo de Vida - Criar Produto (Store)

```mermaid
sequenceDiagram
    participant Client as Client/API
    participant Controller as ProductController
    participant Service as StoreProductService
    participant Model as Product Model
    participant DB as Database
    
    Client->>Controller: POST /products {data}
    Controller->>Controller: $request->validate()
    Controller->>Service: execute($validated)
    Service->>Model: Product::create($data)
    Model->>DB: INSERT INTO products
    DB-->>Model: Return Product Instance
    Model-->>Service: Product (created)
    Service-->>Controller: Product (created)
    Controller-->>Client: 201 Created + Product JSON
```

## Ciclo de Vida - Atualizar Produto (Update)

```mermaid
sequenceDiagram
    participant Client as Client/API
    participant Controller as ProductController
    participant Service as UpdateProductService
    participant Model as Product Model
    participant DB as Database
    
    Client->>Controller: PUT /products/{id} {data}
    Controller->>Controller: Model Binding (resolve {id})
    Controller->>Controller: $request->validate()
    Controller->>Service: execute($product, $validated)
    Service->>Model: $product->update($data)
    Model->>DB: UPDATE products SET ...
    DB-->>Model: Return Updated Product
    Model-->>Service: Product (updated)
    Service-->>Controller: Product (updated)
    Controller-->>Client: 200 OK + Product JSON
```

## Ciclo de Vida - Deletar Produto (Destroy)

```mermaid
sequenceDiagram
    participant Client as Client/API
    participant Controller as ProductController
    participant Service as DeleteProductService
    participant Model as Product Model
    participant DB as Database
    
    Client->>Controller: DELETE /products/{id}
    Controller->>Controller: Model Binding (resolve {id})
    Controller->>Service: execute($product)
    Service->>Model: $product->delete()
    Model->>DB: DELETE FROM products
    DB-->>Model: Deletion Complete
    Model-->>Service: void
    Service-->>Controller: void
    Controller-->>Client: 204 No Content
```

## Arquitetura de Classes

```mermaid
classDiagram
    class ProductController {
        +index() Product[]
        +store(Request, StoreProductService) Product
        +show(Product) Product
        +update(Request, Product, UpdateProductService) Product
        +destroy(Product, DeleteProductService) Response
    }
    
    class Product {
        -id: int
        -name: string
        -description: string
        -price: float
        -sku: string
        -quantity: int
        -created_at: timestamp
        -updated_at: timestamp
    }
    
    class StoreProductService {
        +execute(array) Product
    }
    
    class UpdateProductService {
        +execute(Product, array) Product
    }
    
    class DeleteProductService {
        +execute(Product) void
    }
    
    ProductController --> StoreProductService: injects
    ProductController --> UpdateProductService: injects
    ProductController --> DeleteProductService: injects
    
    StoreProductService --> Product: creates
    UpdateProductService --> Product: updates
    DeleteProductService --> Product: deletes
```

## Rotas e Endpoints

```mermaid
graph TD
    A["Route::resource<br/>products"] --> B["GET /products"]
    A --> C["POST /products"]
    A --> D["GET /products/{id}"]
    A --> E["PUT/PATCH /products/{id}"]
    A --> F["DELETE /products/{id}"]
    
    B --> G["index"]
    C --> H["store"]
    D --> I["show"]
    E --> J["update"]
    F --> K["destroy"]
    
    style A fill:#fff3e0
    style G fill:#e8f5e9
    style H fill:#e8f5e9
    style I fill:#e8f5e9
    style J fill:#e8f5e9
    style K fill:#e8f5e9
```
