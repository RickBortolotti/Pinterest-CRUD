# Pinterest DB — Sistema de Descoberta Visual

Projeto da disciplina de **Banco de Dados** — Parte 2 (CRUD).
Implementação de um sistema web com **PHP + MySQL** rodando no **XAMPP**,
com interface em **HTML/CSS**.

**Autor:** Rick Bortolotti Souza
**Curso:** Sistemas para Internet — UNIVALI / Politécnica / NEI
**Professor:** Maurício Pasetto de Freitas, MSc.

---

## O que foi implementado

Dois CRUDs completos sobre as duas tabelas centrais e relacionadas do modelo
(`usuario` e `pin`, ligadas pela chave estrangeira `pin.id_usuario`):

| Operação | Usuário | Pin |
|----------|---------|-----|
| **C**reate (inserir) | `usuarios/criar.php` | `pins/criar.php` |
| **R**ead (consultar) | `usuarios/listar.php` | `pins/listar.php` |
| **U**pdate (atualizar) | `usuarios/editar.php` | `pins/editar.php` |
| **D**elete (remover) | `usuarios/excluir.php` | `pins/excluir.php` |

O cadastro de um pin usa um `<select>` que carrega os usuários do banco,
e a listagem de pins faz um `INNER JOIN` para exibir o autor — evidenciando
o relacionamento entre as duas tabelas.

> **Observação sobre o acesso ao banco:** o projeto **não usa ORM**. Todo o
> acesso é feito com **PDO** e *prepared statements*, com o SQL escrito de forma
> explícita no código. Mesmo assim, cada método possui um comentário com a
> sintaxe SQL da operação correspondente (CREATE/READ/UPDATE/DELETE).

---

## Requisitos

- XAMPP (Apache + MySQL) com PHP 7.4 ou superior.

---

## Como executar no XAMPP

1. **Copie o projeto** para a pasta `htdocs` do XAMPP. Exemplo:
   ```
   C:\xampp\htdocs\pinterest-app
   ```

2. **Inicie o Apache e o MySQL** no Painel de Controle do XAMPP.

3. **Crie o banco de dados.** Abra o phpMyAdmin em
   <http://localhost/phpmyadmin>, vá na aba **Importar**, selecione o arquivo
   `pinterest.sql` deste projeto e clique em **Executar**.
   (O script já cria o banco `pinterest`, todas as tabelas e dados de exemplo.)

   *Alternativa pelo terminal:*
   ```bash
   mysql -u root -p < pinterest.sql
   ```

4. **Abra o sistema** no navegador:
   ```
   http://localhost/pinterest-app/
   ```

> Se o seu MySQL tiver usuário/senha diferentes do padrão do XAMPP
> (`root` / sem senha), ajuste em `config/conexao.php`.

---

## Estrutura de pastas

```
pinterest-app/
├── index.php              # Painel inicial (contagens e atalhos)
├── pinterest.sql          # Criação do banco, tabelas e dados de exemplo
├── config/
│   └── conexao.php        # Conexão PDO + funções auxiliares
├── assets/
│   └── style.css          # Estilo da interface
├── includes/
│   ├── topo.php           # Cabeçalho/menu compartilhado
│   └── rodape.php         # Rodapé compartilhado
├── usuarios/              # CRUD de usuário
│   ├── listar.php
│   ├── criar.php
│   ├── editar.php
│   └── excluir.php
└── pins/                  # CRUD de pin
    ├── listar.php
    ├── criar.php
    ├── editar.php
    └── excluir.php
```

---

## Publicando no GitHub (Item 2 — repositório público)

No terminal, dentro da pasta do projeto:

```bash
git init
git add .
git commit -m "Projeto Banco de Dados - CRUD Pinterest (PHP + MySQL)"
git branch -M main
```

Crie um repositório **público** em <https://github.com/new> (ex.: `pinterest-bd`)
e depois conecte e envie:

```bash
git remote add origin https://github.com/SEU_USUARIO/pinterest-bd.git
git push -u origin main
```

Pronto — o link do repositório é o que deve ser entregue no Item 2.
