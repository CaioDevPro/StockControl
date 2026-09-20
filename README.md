# StockControl

Sistema de Controle de Estoque - Projeto Web 2

## Como fazer o primeiro acesso

1. Mova a pasta "StockControl" para sua pasta "htdocs" do XAMPP;
2. Ative o Apache e o MySQL;
3. Acesse `http://localhost/StockControl/public/instalar.php` no navegador.

Isso vai criar o banco de dados, as tabelas e o usuário administrador padrão automaticamente.

**Obs.:** o `instalar.php` pode ser executado mais de uma vez sem problema — ele não duplica dados existentes. Ele só aceita requisições vindas da própria máquina (localhost). Mesmo assim, **apague esse arquivo** depois de confirmar que tudo funcionou.

## Forma alternativa de instalação (via phpMyAdmin)

Se preferir não usar o instalador automático, você pode montar o banco manualmente:

1. Abra o phpMyAdmin (`http://localhost/phpmyadmin`);
2. Clique em "SQL" no menu superior (sem selecionar nenhum banco antes);
3. Abra o arquivo `database.sql` (na raiz do projeto), copie todo o conteúdo e cole no campo SQL;
4. Clique em "Executar".

Esse script cria a mesma estrutura que o instalador automático: as 5 tabelas (`categorias`, `fornecedores`, `produtos`, `usuarios`, `movimentacoes`) e o usuário administrador padrão, com o mesmo algoritmo de hash de senha (bcrypt).

## Como acessar o sistema

Depois de instalar o banco de dados (por qualquer uma das duas formas acima), acesse:

```
http://localhost/StockControl/public/
```

Você será direcionado à página inicial. Clique em "Login" e entre com as credenciais de administrador (veja abaixo) para acessar o Painel e as demais funcionalidades do sistema.

## Acesso como administrador

- **E-mail:** admin@administrativo.com
- **Senha:** Adm1n%26

> Essas credenciais existem apenas para a avaliação do trabalho em ambiente local.
> Em um sistema real elas não ficariam versionadas no repositório: o correto é gerar
> a senha do primeiro administrador durante a instalação e trocá-la no primeiro acesso.

## Observações sobre segurança implementadas

- Todas as operações que alteram dados (criar, editar, excluir, login, logout) acontecem por **POST** e exigem um **token CSRF**.
- O ID da sessão é regenerado no login (proteção contra *session fixation*) e a sessão é limpa por completo no logout.
- O perfil do usuário (`admin` / `user`) é relido do banco a cada requisição, então rebaixar ou excluir uma conta tem efeito imediato.
- Senhas são armazenadas com `password_hash()` (bcrypt) e verificadas com `password_verify()`.
- Todas as consultas usam *prepared statements* do PDO.
- A quantidade em estoque só muda por movimentação registrada, nunca pela edição do produto.

## Equipe

Caio e Edrey
