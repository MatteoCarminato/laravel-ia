# 🚀 Laravel IA - Projeto de Automação de Módulos com IA

<p align="center">
  <strong>Framework Laravel com Sistema de Agentes IA para Geração e Validação Automática de Módulos</strong>
</p>

---

## 📌 O Que é Este Projeto?

**Laravel IA** é um sistema inteligente de geração, documentação e validação de módulos Laravel usando arquitetura **Service-per-Action**. O projeto utiliza **agentes IA** (Antigravity) para automatizar tarefas repetitivas de desenvolvimento, garantindo qualidade, consistência e conformidade arquitetural.

### Objetivo Principal
Acelerar o desenvolvimento de aplicações Laravel mantendo altos padrões de qualidade, arquitetura limpa e documentação atualizada automaticamente.

---

## 🎯 Recursos Principais

- ✅ **Geração Automática de Módulos** - Crie módulos completos com um comando
- ✅ **Validação Arquitetural** - Garanta conformidade com padrões do projeto
- ✅ **Documentação Auto-Gerada** - Documentação técnica em tempo real
- ✅ **Diagramas Mermaid** - Visualize fluxos e arquitetura
- ✅ **Code Review Automático** - Análise de qualidade do código
- ✅ **Auditoria Completa** - Valide o projeto inteiro
- ✅ **API RESTful** - Service-per-Action architecture

---

## 🤖 Agentes Disponíveis

### 1. **Generate Module Agent** 
**Comando**: `@generate-module`

Cria um módulo completo (Model, Controller, Services, Routes) seguindo o padrão do projeto.

**O que faz:**
- Gera Model + Migration + Factory + Seeder
- Cria Controller Resource com padrão thin
- Implementa 3 Services (Store, Update, Delete)
- Registra rotas RESTful
- Respeita padrão Service-per-Action

**Exemplo de uso:**
```bash
@generate-module Product
```

**Resultado:**
```
✅ Model: app/Models/Product.php
✅ Controller: app/Http/Controllers/ProductController.php
✅ Services: app/Services/Product/{Store|Update|Delete}ProductService.php
✅ Routes: Route::resource('products', ProductController::class)
✅ Database: migration + factory + seeder
```

---

### 2. **Architecture Guardian** 
**Comando**: `@architecture-guardian`

Valida se o código respeita as regras arquiteturais do projeto.

**O que faz:**
- Verifica Controllers finos (sem lógica de negócio)
- Valida Services com método execute()
- Confirma uma Service por ação
- Detecta violações de padrão
- Relata inconsistências

**Regras Validadas:**
- ✅ Controllers: sem DB direto, sem instanciação de Models
- ✅ Services: método execute(), sem Request/Auth
- ✅ Models: apenas domínio, sem lógica de fluxo
- ✅ Routes: sem closures com lógica
- ✅ Injeção de dependência correta

**Exemplo de uso:**
```bash
@architecture-guardian
```

**Resultado:**
```
✅ Arquitetura Respeitada
├─ Controllers: 100% conforme
├─ Services: 100% conforme
├─ Models: 100% conforme
├─ Routes: 100% conforme
└─ 0 violações encontradas
```

---

### 3. **Module Documenter** 
**Comando**: `@module-documenter`

Cria documentação técnica completa para um módulo.

**O que faz:**
- Documenta propósito do módulo
- Lista todas as rotas
- Descreve responsabilidades do Controller
- Detalha cada Service
- Explica fluxo de dados
- Documenta validações

**Resultado:**
```
docs/modules/{Module}.md
├─ Propósito
├─ Rotas RESTful
├─ Responsabilidades
├─ Services por Ação
├─ Fluxo de Dados
├─ Validações
└─ Estrutura de Arquivos
```

**Exemplo de uso:**
```bash
@module-documenter Product
```

---

### 4. **Module Diagrammer** 
**Comando**: `@module-diagrammer`

Gera diagramas Mermaid que visualizam a arquitetura e fluxos.

**O que faz:**
- Flow diagram (Request → Controller → Service → Model)
- Service interaction diagram
- Sequence diagrams (Store, Update, Destroy)
- Class architecture diagram
- Routes mapping diagram

**Resultado:**
```
docs/modules/{Module}.diagram.md
├─ 7 diagramas Mermaid
├─ Fluxo completo visualizado
├─ Ciclo de vida de cada ação
└─ Arquitetura de classes
```

**Exemplo de uso:**
```bash
@module-diagrammer Product
```

---

### 5. **Module Doc Validator** 
**Comando**: `@module-doc-validator`

Valida se a documentação está sincronizada com o código.

**O que faz:**
- Verifica se Services documentadas existem
- Confirma rotas na documentação
- Valida responsabilidades do Controller
- Detecta documentação desatualizada
- Relata inconsistências

**Resultado:**
```
docs/modules/{Module}.validation.md
├─ Services: OK (3/3)
├─ Rotas: OK (5/5)
├─ Controller: OK (5/5)
├─ Validações: OK
└─ 100% sincronizado
```

**Exemplo de uso:**
```bash
@module-doc-validator Product
```

---

### 6. **PR Reviewer** 
**Comando**: `@pr-reviewer`

Faz code review automático do PR/módulo implementado.

**O que faz:**
- Analisa qualidade do código
- Verifica conformidade arquitetural
- Detecta code smells
- Valida nomes e legibilidade
- Faz sugestões de melhoria
- Aprova ou bloqueia

**Resultado:**
```
docs/modules/{Module}.code-review.md
├─ Análise de Controllers
├─ Análise de Services
├─ Análise de Models
├─ Code Smells: 0
├─ Violations: 0
└─ Status: ✅ APROVADO
```

**Exemplo de uso:**
```bash
@pr-reviewer
```

---

### 7. **Meta-Agent** 
**Comando**: `@meta-agent {workflow}`

Coordena múltiplos agentes para executar workflows completos.

**Workflows Disponíveis:**

#### `generate-module` - Cria módulo completo
```bash
@meta-agent generate-module
```
Executa:
1. Generate Module Agent
2. Architecture Guardian
3. Module Documenter
4. Mermaid Diagram Agent

#### `review-module` - Revisa módulo existente
```bash
@meta-agent review-module
```
Executa:
1. Architecture Guardian
2. PR Reviewer
3. Module Documenter

#### `sync-docs` - Sincroniza documentação
```bash
@meta-agent sync-docs
```
Executa:
1. Doc Sync Agent
2. Mermaid Diagram Agent

#### `audit-project` - Auditoria completa do projeto
```bash
@meta-agent audit-project
```
Executa:
1. Architecture Guardian
2. Doc Sync Agent
3. Mermaid Diagram Agent
4. Module Documenter

**Resultado:**
```
docs/AUDIT-REPORT.md
├─ Health Check
├─ Métricas
├─ Conformidade
├─ Recomendações
└─ Score Geral
```

**Exemplo de uso:**
```bash
@meta-agent audit-project
```

---

## 📐 Arquitetura do Projeto

### Padrão Service-per-Action

```
HTTP Request
    ↓
ProductController (valida)
    ↓
StoreProductService (executa)
    ↓
Product Model (persiste)
    ↓
HTTP Response
```

### Estrutura de Diretórios

```
app/
├─ Http/
│  └─ Controllers/
│     └─ ProductController.php (thin)
├─ Models/
│  └─ Product.php (clean)
└─ Services/
   └─ Product/
      ├─ StoreProductService.php
      ├─ UpdateProductService.php
      └─ DeleteProductService.php

database/
├─ migrations/
├─ factories/
└─ seeders/

routes/
└─ web.php (resource routing)

docs/
└─ modules/
   ├─ Product.md
   ├─ Product.diagram.md
   ├─ Product.validation.md
   ├─ Product.architecture-analysis.md
   └─ Product.code-review.md

antigravity/
├─ rules.yaml (regras arquiteturais)
├─ commands/ (templates de geração)
└─ agents/ (agentes IA)
```

---

## 🚀 Quick Start

### 1. Gerar um Novo Módulo

```bash
@generate-module User
```

Isso cria:
- Model, Migration, Factory, Seeder
- Controller Resource
- 3 Services (Store, Update, Delete)
- Rotas RESTful
- Documentação completa

### 2. Validar Arquitetura

```bash
@architecture-guardian
```

Garante conformidade com padrões.

### 3. Fazer Auditoria Completa

```bash
@meta-agent audit-project
```

Valida projeto inteiro e gera relatório.

---

## 📊 Exemplos de Módulos

### Módulo Product
```
✅ Model: app/Models/Product.php
✅ Controller: app/Http/Controllers/ProductController.php
✅ Services: 3 (Store, Update, Delete)
✅ Routes: GET/POST/PUT/DELETE /products
✅ Documentação: 5 arquivos
✅ Status: Pronto para Produção
```

---

## 🎓 Padrões Implementados

- ✅ **Service-per-Action**: Uma Service por ação
- ✅ **Thin Controller**: Controllers finos e limpos
- ✅ **Dependency Injection**: Injeção de dependências
- ✅ **Model Binding**: Resolução automática de Models
- ✅ **RESTful Routing**: Rotas padrão REST
- ✅ **Form Validation**: Validação no Controller
- ✅ **Eloquent ORM**: Sem queries SQL raw

---

## 📋 Regras Arquiteturais

### Controllers
- ❌ NÃO acessar DB diretamente
- ❌ NÃO ter lógica de negócio
- ❌ NÃO instanciar Models manualmente
- ✅ DEVEM validar requests
- ✅ DEVEM chamar apenas Services
- ✅ DEVEM retornar Responses

### Services
- ✅ DEVEM ter método `execute()`
- ✅ DEVEM conter lógica de negócio
- ❌ NÃO podem usar Request
- ❌ NÃO podem usar Auth diretamente
- ❌ NÃO podem retornar Response

### Models
- ✅ DEVEM conter apenas regras de domínio
- ❌ NÃO DEVEM conter lógica de fluxo
- ❌ NÃO DEVEM chamar Services

---

## 📈 Métricas Atuais

| Métrica | Valor |
|---------|-------|
| Módulos | 1 (Product) |
| Controllers | 1 (71 linhas) |
| Services | 3 (45 linhas) |
| Models | 1 (10 linhas) |
| Code Smells | 0 |
| Violações | 0 |
| Documentação | 1.050+ linhas |
| Diagramas | 7 |

---

## 🔧 Configuração

### Arquivo de Regras: `antigravity/rules.yaml`
Define padrões arquiteturais do projeto.

### Arquivo de Comandos: `antigravity/commands/generate-module.yaml`
Template para geração de módulos.

### Agentes: `antigravity/agents/`
Implementação dos agentes IA.

---

## 📚 Documentação Gerada

Cada módulo possui:
- `{Module}.md` - Documentação técnica
- `{Module}.diagram.md` - Diagramas Mermaid
- `{Module}.validation.md` - Validação de código
- `{Module}.architecture-analysis.md` - Análise arquitetural
- `{Module}.code-review.md` - Code review automático

---

## 🎯 Próximos Passos

- [ ] Implementar testes unitários
- [ ] Considerar Form Request classes
- [ ] Implementar Policy classes
- [ ] Adicionar Resource classes
- [ ] Gerar novos módulos (User, Category, Order, etc.)
- [ ] Integração contínua de auditorias

---

## 📝 Notas Importantes

1. **Sempre rode a auditoria** antes de fazer merge de novo código
2. **Mantenha os agentes atualizados** com suas regras
3. **Use o padrão Service-per-Action** em todos os módulos
4. **Documentação é código** - mantém automático

---

## 📞 Suporte

Para dúvidas sobre arquitetura ou uso dos agentes, consulte:
- `docs/modules/` - Documentação de módulos
- `antigravity/rules.yaml` - Regras do projeto
- `antigravity/agents/` - Definição dos agentes

---

**Última Atualização**: 22 de janeiro de 2026  
**Status**: 🟢 Produção - Saudável  
**Autor**: Meta-Agent & Development Team

