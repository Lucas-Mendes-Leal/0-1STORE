# 0&1 Store — Loja de Jogos com Sistema de Caixas (Lootbox)

Aplicação web desenvolvida originalmente durante o curso técnico na **ETEC** em **PHP 8, MySQL 8, HTML5, CSS3, JavaScript, jQuery e Slick Carousel**.

O projeto combina uma loja tradicional de jogos digitais com uma mecânica de **caixas misteriosas (lootboxes)** temáticas por gênero e publicadora, nas quais o usuário utiliza saldo fictício para tentar obter títulos de diferentes faixas de valor e raridade.

---

## Como Funciona a Mecânica de Lootbox

Cada caixa possui um preço fixo e um conjunto de jogos cadastrados por nível de raridade (`tb_caixagame`). Ao abrir uma caixa em `abrirCaixa.php`, uma roleta animada com **Slick Carousel** exibe itens gerados com distribuição ponderada e dispara o sorteio no servidor via AJAX (`sortearJogo.php`):

| Raridade | Probabilidade |
| :--- | :--- |
| **Comum** | 65% |
| **Incomum** | 25% |
| **Rara** | 9% |
| **Único** | 1% |

- **Proteção parcial em duplicatas:** caso o jogador sorteie um jogo que já possui na sua biblioteca (`tb_clientegame`), o sistema reembolsa automaticamente **50% do valor da caixa** no saldo do usuário.
- **Compra tradicional:** além das caixas, os títulos também podem ser adquiridos diretamente na loja (`loja.php`).

---

## Principais Funcionalidades

### Área do Jogador
- **Página Inicial (`home.php`):** vitrine com destaques aleatórios do catálogo, prévia interativa de caixa e explicação das chances por raridade.
- **Loja Tradicional (`loja.php`):** listagem dos **160 jogos** catalogados com pesquisa (`pesquisarJogos.php`) e compra direta com saldo.
- **Loja e Abertura de Caixas (`lojaCaixa.php` / `abrirCaixa.php`):** **17 caixas temáticas** (por gênero e estúdio/publicadora) com inspeção dos jogos possíveis, raridades e roleta animada.
- **Biblioteca (`meusJogos.php`):** visualização dos jogos já adquiridos pela conta.
- **Perfil e Saldo (`perfilUser.php` / `saldo.php`):** atualização de dados cadastrais, foto de perfil e adição de saldo fictício.

### Painel Administrativo
Contas com perfil administrador (`tipoUsuario = 3`, verificado em `testeAdm.php`) têm acesso pelo menu às rotas de gestão:
- **Usuários:** listar, editar dados/permissões, gerenciar jogos vinculados e excluir (`listarUsuario.php`, `alterarUsuario.php`, `alterarJogosUser.php`, `excluir.php`).
- **Jogos:** cadastrar, listar, editar e remover títulos (`cadastrarJogo.php`, `listarJogos.php`, `alterarJogo.php`, `excluirJogo.php`).
- **Caixas:** cadastrar, listar, editar jogos/raridades da caixa e excluir (`cadastrarCaixa.php`, `listarCaixa.php`, `alterarCaixa.php`, `excluirCaixa.php`).

---

## Capturas de Tela

### Página Inicial
![Página Inicial](docs/screenshots/01-home.png)

### Loja Tradicional
![Loja Tradicional](docs/screenshots/02-loja.png)

### Vitrine de Caixas
![Vitrine de Caixas](docs/screenshots/03-caixas.png)

### Abertura de Caixa e Itens
![Abertura de Caixa e Itens](docs/screenshots/04-abrir-caixa.png)

### Biblioteca Meus Jogos
![Biblioteca Meus Jogos](docs/screenshots/05-meus-jogos.png)

### Painel Administrativo de Caixas
![Painel Administrativo de Caixas](docs/screenshots/06-admin-caixas.png)

---

## Estrutura do Projeto

```text
0-1STORE/
├── index.php               # Redireciona diretamente para home.php
├── home.php                # Página inicial da loja
├── loja.php                # Catálogo de compra direta de jogos
├── lojaCaixa.php           # Vitrine de caixas (lootboxes)
├── abrirCaixa.php          # Interface da roleta e itens da caixa selecionada
├── sortearJogo.php         # Endpoint AJAX de sorteio, débito e reembolso
├── meusJogos.php           # Biblioteca de jogos do usuário logado
├── saldo.php / saldo.act.php
├── perfilUser.php
├── connect.php             # Conexão mysqli com o banco bd_01store
├── BancoDadosSite.sql      # Dump completo (estrutura + 17 caixas + 160 jogos + contas demo)
├── libs/                   # jQuery e Slick Carousel 1.8.1
├── fonts/                  # Fontes locais
├── fts/                    # Capas dos jogos e imagens das caixas
├── ftsSite/                # Logotipos, ícones e elementos visuais do site
└── *.css / *.js            # Estilos por página e scripts de interface
```

---

## Como Executar Localmente (WampServer / XAMPP)

### Pré-requisitos
- Servidor web local com **PHP 8.0+** (extensão `mysqli` habilitada) e **MySQL 8.0+** (ex.: WampServer ou XAMPP).

### Passo a passo
1. Clone o repositório dentro da pasta pública do servidor (`C:\wamp64\www\` no WampServer ou `htdocs\` no XAMPP):
   ```bash
   git clone https://github.com/Lucas-Mendes-Leal/0-1STORE.git
   ```
2. Garanta que o **Apache** e o **MySQL** estejam em execução na porta padrão (`3306`).
   - O arquivo `connect.php` conecta em `localhost`, usuário `root`, senha vazia (`''`) e banco `bd_01store`. Caso seu MySQL utilize senha ou outra porta, ajuste `connect.php`.
3. Importe o arquivo `BancoDadosSite.sql` pelo **phpMyAdmin** ou via terminal:
   ```bash
   mysql -u root < BancoDadosSite.sql
   ```
   O script cria automaticamente o banco `bd_01store` com todas as tabelas, caixas, jogos e usuários de demonstração.
4. Acesse no navegador:
   ```text
   http://localhost/0-1STORE/
   ```

---

## Contas de Demonstração

| Perfil | E-mail | Senha | Observação |
| :--- | :--- | :--- | :--- |
| **Administrador** | `admin@01store.com` | `admin123` | Acesso completo às telas de gerenciamento (jogos, caixas e usuários) |
| **Jogador Demo** | `jogador@01store.com` | `123456` | Conta padrão com saldo inicial fictício e jogo na biblioteca |

---

## Limitações Conhecidas (Contexto Histórico)

Por ser um projeto desenvolvido no início da formação técnica (ETEC), o código é preservado como registro real de aprendizado e apresenta práticas que hoje seriam refatoradas em ambiente profissional:

- Armazenamento de senhas com `md5` em vez de `password_hash()` / `password_verify()`.
- Consultas SQL montadas com `mysqli` procedural sem prepared statements e sem tokens CSRF em parte dos formulários.
- Interface projetada principalmente para visualização em desktop.
- Operações financeiras e saldo inteiramente fictícios para simulação acadêmica.

---

## Licença

Distribuído sob a licença MIT. Consulte [LICENSE](LICENSE) para mais detalhes.

---

## Autor

**Lucas Mendes Leal**  
[GitHub](https://github.com/Lucas-Mendes-Leal)
