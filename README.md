# StockControl

Sistema web de controle de estoque desenvolvido por Caio e Edrey em **Projeto e Implementação de Sistemas para Web II** e evoluído em **Web III**. Ajuda pequenos e médios comércios a organizar produtos, acompanhar entradas e saídas e identificar quando é preciso repor itens.

## Entrega 1 · Planejamento e Interface Responsiva

A evolução incluiu telas responsivas, componentes compartilhados para listagens e formulários, busca e filtros, validação de campos em JavaScript e mensagens de retorno das operações. A interface tem indicadores de foco e um atalho de teclado para acessar o conteúdo principal.

- [Checklist de acessibilidade e testes integrados](ACESSIBILIDADE.md)
- [Quadro Kanban e tarefas do projeto](https://github.com/users/CaioDevPro/projects/4/views/1). O acesso depende da permissão no GitHub Projects.
- [Protótipo navegável no Figma](https://www.figma.com/proto/A6bklKQCs51jcSCxkjPB7S/StockControl)
- Planejamento da evolução e relatório de avaliação heurística. Documentos da Entrega 1.

## Funcionalidades

| Seção | O que é possível fazer |
|---|---|
| Painel | Consultar indicadores, alertas de estoque e movimentações recentes |
| Produtos, categorias e fornecedores | Cadastrar, pesquisar, editar e gerenciar os registros |
| Movimentações | Registrar entradas e saídas, prever o saldo e consultar o histórico |
| Alertas | Identificar itens no mínimo, abaixo do mínimo ou esgotados entre os produtos com estoque mínimo configurado |
| Relatórios | Filtrar por período, consultar entradas e saídas por produto e imprimir ou salvar em PDF pelo navegador |
| Usuários | Administrar perfis e contas com as permissões do sistema |

## Instalação local com XAMPP

O projeto usa PHP orientado a objetos com arquitetura MVC, PDO, MySQL ou MariaDB, HTML, CSS e JavaScript. A aplicação foi testada com PHP 8.2 no XAMPP.

1. Coloque a pasta `StockControl` dentro de `htdocs` do XAMPP.
2. Inicie o Apache e o MySQL no painel do XAMPP.
3. Abra o [instalador local](http://localhost/StockControl/public/instalar.php). Ele cria o banco `stockcontrol`, as tabelas e a conta de demonstração. Se a conexão local usa configurações diferentes das padrão do XAMPP, confira os parâmetros do instalador e de [Database.php](src/config/Database.php).
4. Abra o [StockControl](http://localhost/StockControl/public/) e clique em **Entrar**.

O instalador foi previsto para uso local. Após concluir a instalação, retire `public/instalar.php` da cópia em execução se o ambiente for disponibilizado para outras pessoas.

### Instalação alternativa pelo phpMyAdmin

Abra o [phpMyAdmin local](http://localhost/phpmyadmin/), selecione a aba **SQL** e execute o conteúdo de [database.sql](database.sql). Em seguida, abra a aplicação pelo endereço indicado acima.

### Conta de demonstração

| Campo | Valor |
|---|---|
| E-mail | `admin@administrativo.com` |
| Senha | `Adm1n%26` |

Use essa conta para avaliação local. Para experimentar o perfil comum, abra **Criar conta** na página inicial.

## Estrutura do projeto

| Caminho | Conteúdo |
|---|---|
| `public/` | Entrada da aplicação e arquivos de CSS e JavaScript |
| `src/controllers/` | Fluxos da aplicação e validações no servidor |
| `src/models/` | Consultas ao banco e operações de estoque |
| `src/views/` | Páginas e componentes reutilizáveis |
| `src/config/` | Conexão com o banco, sessão e permissões |

As operações que alteram dados usam requisições POST com validação de token CSRF. A sessão é renovada no login e encerrada no logout. As senhas são armazenadas como hashes, e as consultas com valores recebidos do usuário usam parâmetros do PDO. Após o cadastro de um produto, o saldo é atualizado por movimentações. O servidor valida o saldo antes de concluir uma saída.

## Equipe

Caio e Edrey
