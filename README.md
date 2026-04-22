# Mural de Vagas

Sistema web de divulgação e gerenciamento de vagas de emprego, desenvolvido em PHP com banco de dados MySQL.

---

## Sobre o Projeto

O **Mural de Vagas** permite que candidatos visualizem e pesquisem vagas de emprego disponíveis, enquanto administradores gerenciam o cadastro, edição e exclusão dessas vagas por meio de um painel restrito.

---

## Funcionalidades

- **Autenticação de usuários** com controle de sessão
- **Cadastro de novos usuários** com validação de CPF
- **Listagem de vagas** com busca por cargo, escolaridade, curso, entre outros
- **Painel administrativo** para cadastrar, editar e excluir vagas
- **Controle de permissões** — usuários comuns apenas visualizam; admins gerenciam

---

## Tecnologias Utilizadas

- **PHP** — lógica de back-end e geração de HTML dinâmico
- **MySQL** — armazenamento de usuários e vagas
- **MySQLi** — conexão e consultas ao banco de dados
- **HTML/CSS** — estrutura e estilo das páginas
- **JavaScript** — confirmação de exclusão de vagas via modal

---

## Estrutura de Arquivos

```
mural-vagas/
├── index.php                     # Tela de login
├── cadastro_usuario.php          # Cadastro de novos usuários
├── logout.php                    # Encerramento de sessão
├── validar.php                   # Verificação de sessão ativa
├── style.css                     # Estilos globais
└── restrito/
    ├── conexao.php               # Conexão com o banco + funções auxiliares
    ├── index.php                 # Listagem e pesquisa de vagas (área logada)
    ├── cadastro_vagas.php        # Formulário de cadastro de vaga (admin)
    ├── cadastro_vagas_script.php # Script de inserção de vaga no banco
    ├── cadastro_vagas_edit.php   # Formulário de edição de vaga (admin)
    ├── edit_vagas_script.php     # Script de atualização de vaga
    └── excluir_vagas_script.php  # Script de exclusão de vaga
```

---

## Banco de Dados

O sistema utiliza o banco de dados `vamostrabalhar_bd`. Abaixo a estrutura esperada das tabelas:

**Tabela `usuarios`**
| Campo            | Tipo         | Descrição                     |
|------------------|--------------|-------------------------------|
| usuario_cpf      | VARCHAR(14)  | CPF do usuário                |
| usuario_nome     | VARCHAR(100) | Nome completo                 |
| usuario_email    | VARCHAR(100) | E-mail (usado como login)     |
| usuario_telefone | VARCHAR(20)  | Telefone de contato           |
| usuario_senha    | VARCHAR(32)  | Senha criptografada em MD5    |
| usuario_admin    | TINYINT(1)   | 1 = admin, 0 = usuário comum  |

**Tabela `vagas`**
| Campo              | Tipo         | Descrição              |
|--------------------|--------------|------------------------|
| vaga_id            | INT          | ID da vaga             |
| vaga_abertura      | DATE         | Data de abertura       |
| vaga_fechamento    | DATE         | Data de encerramento   |
| vaga_cargo         | VARCHAR(100) | Nome do cargo          |
| vaga_qt            | INT          | Quantidade de vagas    |
| vaga_escolaridade  | VARCHAR(50)  | Escolaridade exigida   |
| vaga_experiencia   | VARCHAR(100) | Experiência necessária |
| vaga_curso         | VARCHAR(100) | Curso relacionado      |
| vaga_habilitacao   | VARCHAR(50)  | CNH ou habilitação     |
| vaga_outros        | TEXT         | Outros requisitos      |
| vaga_sexo          | VARCHAR(20)  | Sexo (se aplicável)    |

---

## Como Rodar Localmente

**Pré-requisitos:** PHP 7.4+, MySQL e um servidor local como [XAMPP](https://www.apachefriends.org/) ou [Laragon](https://laragon.org/).

1. **Clone o repositório:**
   ```bash
   git clone https://github.com/seu-usuario/mural-vagas.git
   ```

2. **Mova a pasta para o diretório do servidor:**
   ```
   # XAMPP
   C:/xampp/htdocs/mural-vagas
   ```

3. **Crie o banco de dados** no phpMyAdmin ou via terminal:
   ```sql
   CREATE DATABASE vamostrabalhar_bd;
   ```

4. **Importe as tabelas** com a estrutura acima ou com o arquivo `.sql` (se disponível).

5. **Configure a conexão** em `restrito/conexao.php` se necessário:
   ```php
   $user   = "root";
   $pass   = "";
   $db     = "vamostrabalhar_bd";
   $server = "localhost";
   ```

6. **Acesse no navegador:**
   ```
   http://localhost/mural-vagas
   ```

---

## Autor

Desenvolvido por **[Seu Nome](https://github.com/seu-usuario)**.

---

## Licença

Este projeto está sob a licença MIT. Sinta-se à vontade para usar e modificar.
