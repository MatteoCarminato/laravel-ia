# Laravel Architecture Rules

## Controllers
- NÃO podem:
  - Acessar DB diretamente
  - Ter lógica de negócio
  - Instanciar Models manualmente
- DEVEM:
  - Validar request
  - Chamar apenas Services
  - Retornar Response

## Services
- DEVEM:
  - Ter método público execute()
  - Conter lógica de negócio
- NÃO podem:
  - Usar Request
  - Usar Auth diretamente
  - Retornar Response

## Models
- DEVEM:
  - Conter apenas regras de domínio simples
- NÃO DEVEM:
  - Conter lógica de fluxo
  - Chamar Services

## Geral
- Sem Helpers globais
- Sem lógica em Routes
