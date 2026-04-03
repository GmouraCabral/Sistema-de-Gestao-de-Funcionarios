# SGF — Sistema de Gestão de Funcionários

Sistema web MVC em PHP com MySQL.

## Estrutura do Projeto

```
assim-saude/
├── config/
│   └── Database.php              
├── app/
│   ├── controllers/
│   │   ├── CargoController.php
│   │   ├── FuncionarioController.php
│   │   └── RelatorioController.php
│   ├── models/
│   │   ├── Cargo.php
│   │   └── Funcionario.php
│   └── views/
│       ├── layouts/main.php      
│       ├── index.php             
│       ├── cargo/index.php
│       ├── funcionario/index.php
│       └── relatorio/index.php
├── public/
│   ├── index.php                 
│   ├── .htaccess               
│   ├── css/style.css
│   └── js/app.js
└── docker/
    └── init.sql                  # Script SQL para criação do banco e dados iniciais

## Tecnologias

| Camada     | Tecnologia                       |
|------------|----------------------------------|
| Front-end  | HTML5, CSS3, JavaScript (Vanilla)|
| Back-end   | PHP 8.2 (MVC, sem framework)     |
| Banco      | MySQL 8.0                        |
| Infra      | Docker + Docker Compose          |

## Como Executar

### Passos

```bash
# 1. Acesse a pasta do projeto
cd projeto

#2. Abra o XAMPP e execute os seguintes passos
- Copie a pasta assim-saude e cole em C:\xampp\htdocs\.
- Com o XAMPP rodando, selecione a opção "Start" para Apache e MySQL, depois acesse http://localhost/phpmyadmin no navegador
- Clique em SQL no menu superior
- Abra o arquivo docker/init.sql em um editor de texto qualquer, copie todo o conteúdo e cole na caixa de texto do phpMyAdmin
- Clique em Executar
- O banco empresa_db será criado automaticamente com as tabelas e dados

# 3. Selecione o seguinte comando
php -S localhost:8000 -t public

# 4. Acesse no navegador
# http://localhost:8080
```

## Páginas

### 1. Tela Principal
- Menu com links para Cadastro (Cargo / Funcionário) e Relatório
- Cards de acesso rápido

### 2. Cadastro de Cargos
- Pesquisa por nome do cargo
- Tabela clicável: ao selecionar, preenche o formulário para edição
- Inserir, alterar e excluir cargos
- Não permite excluir cargo com funcionários vinculados

### 3. Cadastro de Funcionários
- Pesquisa por nome e/ou CPF
- Inserir, alterar e excluir funcionários

### 4. Relatório
- Tabela com Nome, Telefone, Cargo e Salário
- Filtro por nome e/ou cargo
- Total de salários no final da tabela

## Regras de Negócio Implementadas

| Regra                                          | Validação          |
|------------------------------------------------|--------------------|
| CPF válido (algoritmo dos dígitos verificadores)| Client + Server   |
| CPF único (não duplicar)                       | Server (MySQL)     |
| Data de nascimento válida                      | Client + Server    |
| Data de nascimento não pode ser futura         | Client + Server    |
| Idade mínima de 14 anos                        | Client + Server    |
| Não excluir cargo com funcionários vinculados  | Server             |

## Banco de Dados

### Tabela `cargos`
| Campo        | Tipo          | Descrição          |
|--------------|---------------|--------------------|
| id           | INT (PK, AI)  | Identificador      |
| nome         | VARCHAR(100)  | Nome do cargo      |
| descricao    | TEXT          | Descrição          |
| salario_base | DECIMAL(10,2) | Salário base       |

### Tabela `funcionarios`
| Campo           | Tipo          | Descrição              |
|-----------------|---------------|------------------------|
| id              | INT (PK, AI)  | Identificador          |
| nome            | VARCHAR(150)  | Nome completo          |
| cpf             | VARCHAR(14)   | CPF (único)            |
| data_nascimento | DATE          | Data de nascimento     |
| telefone        | VARCHAR(20)   | Telefone               |
| email           | VARCHAR(150)  | E-mail                 |
| endereco        | VARCHAR(255)  | Endereço               |
| cargo_id        | INT (FK)      | Referência ao cargo    |
| salario         | DECIMAL(10,2) | Salário                |
| data_admissao   | DATE          | Data de admissão       |

---

Desenvolvido com PHP + MySQL + MVC.