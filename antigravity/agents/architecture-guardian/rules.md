# Laravel Architecture Rules (Web)

## Controllers
- DEVEM:
  - Usar FormRequest para validação
  - Chamar apenas Services
  - Retornar view() ou redirect()
- NÃO podem:
  - Acessar DB diretamente
  - Ter lógica de negócio
  - Retornar JSON em routes/web.php
  - Usar Request diretamente

## Services
- DEVEM:
  - Ter método público execute()
  - Conter toda a lógica de negócio
- NÃO podem:
  - Usar Request ou FormRequest
  - Retornar Response ou View
  - Usar Auth diretamente

## Models
- DEVEM:
  - Conter apenas fillable, casts e relationships
- NÃO DEVEM:
  - Conter lógica de fluxo
  - Chamar Services

## Views
- Blade apenas
- Sem chamadas de Service ou Model direto

## Routes
- Apenas definição de rotas
- Sem closures com lógica

## Geral
- Sem DTO
- Sem Repository
- Sem Helpers globais
