# StockControl · Checklist de acessibilidade

**Entrega 1 · Projeto e Implementação de Sistemas para Web III**

Foram avaliadas 19 telas em duas larguras, 320 e 1366 pixels, com altura de 800 pixels. Os testes usaram o Microsoft Edge, Playwright e axe-core 4.10.3, com regras automatizáveis de níveis A e AA até WCAG 2.2. As páginas PHP foram renderizadas com dados fictícios. Os testes não alteraram registros no banco.

## Resultado por grupo

| Telas | Quantidade | Verificações finais nas duas larguras |
|---|---:|---|
| Início, Sobre, Login e Criar conta | 4 | Sem violações automáticas detectadas |
| Painel, Relatórios e Alertas | 3 | Sem violações automáticas detectadas |
| Produtos, Novo produto e Editar produto | 3 | Sem violações automáticas detectadas |
| Categorias, Nova categoria e Editar categoria | 3 | Sem violações automáticas detectadas |
| Fornecedores, Novo fornecedor e Editar fornecedor | 3 | Sem violações automáticas detectadas |
| Movimentações e Nova movimentação | 2 | Sem violações automáticas detectadas |
| Usuários | 1 | Sem violações automáticas detectadas |

## Verificações concluídas

- [x] Em 38 combinações de página e largura, o conteúdo não ultrapassou a largura da janela.
- [x] O primeiro Tab alcançou o atalho “Pular para o conteúdo” nas 17 telas com navegação. Enter transferiu o foco para o elemento principal, com contorno de 2 px.
- [x] Em Login e Criar conta, o primeiro Tab alcançou um campo com contorno de 3 px.
- [x] As regras automáticas de rótulos, nomes acessíveis, idioma e estrutura não apontaram violações nas telas testadas.
- [x] O contraste do texto do login foi corrigido. A auditoria inicial detectou quatro elementos abaixo do limite de 4,5 para 1.
- [x] Os elementos que exigiram conferência adicional de contraste foram verificados pelas cores CSS. O ponto separador do rodapé público tem contraste aproximado de 5,57 para 1 quando visível. As setas decorativas do painel têm contraste de 6,53 para 1.
- [x] O link para movimentação em Editar produto foi sublinhado para distingui-lo do texto ao redor.
- [x] O CSS respeita a preferência por redução de movimento.

## Testes integrados

- [x] Cadastro de conta, confirmação de senha, mensagens de login, encerramento da sessão e restrição da listagem de usuários por perfil.
- [x] Cadastro e edição de categoria, fornecedor e produto, com conferência dos dados gravados no banco.
- [x] Registro de entrada e saída, aviso de estoque insuficiente, atualização do painel e dos alertas, totais e filtro de período no relatório.
- [x] Bloqueio de exclusão de produto com movimentações e alteração de perfil com confirmação.
- [x] Uso de Tab, Shift+Tab e Enter para chegar ao conteúdo, buscar, limpar filtros e abrir o cadastro de produto a 320 e 1440 pixels.

Os testes integrados usaram uma cópia da instalação do XAMPP com um banco MariaDB temporário, removido ao final.

## Validação interna

- [x] Percorrer cada fluxo com Tab e Shift+Tab, ativar os controles pelo teclado e confirmar a ordem e a visibilidade do foco.
- [x] Testar com NVDA ou Narrador a leitura dos campos, tabelas, mensagens de erro, contagem de resultados e previsão de estoque.
- [x] Verificar ampliação de texto e zoom de 200% e 400%, inclusive com nomes longos e mensagens de erro.


