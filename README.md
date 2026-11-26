# Sistema de Feira Livre

HTML5, CSS3, JavaScript, Bootstrap 5, PHP (PDO) e MySQL.

## Como executar (XAMPP)
1. Copie a pasta `feira_livre` para `C:\xampp\htdocs\`.
2. No painel do XAMPP, ligue **Apache** e **MySQL**.
3. Abra http://localhost/phpmyadmin, aba **Importar**, e envie `database/feira_livre.sql`.
   Atenção: o script apaga e recria as tabelas.
4. Acesse http://localhost/feira_livre/

Requer PHP 8.1 ou superior. Se o MySQL tiver senha, ajuste `config/conexao.php`.
O Bootstrap vem de CDN, então é preciso estar com internet.

## Estrutura
| Arquivo | Função |
|---|---|
| index.php | Listagem, filtro, status de validade e galeria |
| produto_form.php / produto_salvar.php | Cadastro e edição, com várias fotos |
| produto_excluir.php | Exclusão do produto e das fotos |
| foto_excluir.php | Exclusão individual de foto |
| tipos.php / tipo_excluir.php | CRUD de tipos de produto |
| includes/ | Funções, cabeçalho e rodapé |
| assets/ | CSS e JavaScript |
| database/ | Script SQL |

## Onde está cada requisito
- **Integridade:** chaves estrangeiras no SQL; `fotos` com `ON DELETE CASCADE`.
- **Status de validade:** `statusValidade()`: Vencido, Vence em até 7 dias, No prazo.
- **Máscaras e validação:** `assets/js/app.js`, repetidas no servidor em `produto_salvar.php`.
  A data usa o seletor nativo `type="date"`.
- **Segurança:** consultas preparadas, escape de HTML, token CSRF e conferência do tipo das imagens.
