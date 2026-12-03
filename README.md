
# SCVM — Sistema de Controle de Validade de Mercadorias

O SCVM é um sistema web desenvolvido em PHP para auxiliar no gerenciamento de mercadorias e no controle de datas de validade em estabelecimentos comerciais.

O sistema permite que um administrador cadastre funcionários responsáveis por diferentes corredores e que esses funcionários realizem o cadastro e a consulta das mercadorias sob sua responsabilidade.

## Funcionalidades

### Administrador
- Login e autenticação.
- Cadastro de funcionários (repositores).
- Definição do corredor de responsabilidade de cada funcionário.
- Visualização dos funcionários cadastrados.
- Gerenciamento do acesso ao sistema.

### Repositor
- Login individual.
- Acesso restrito ao próprio corredor.
- Cadastro de mercadorias.
- Registro de nome, código interno, código de barras, data de validade e quantidade.
- Consulta das mercadorias cadastradas.

### Recursos técnicos
- Autenticação com sessões PHP.
- Controle de acesso conforme o tipo de usuário.
- Cookies para lembrar o e-mail de acesso.
- Armazenamento de dados em arquivos JSON.
- Validação dos dados enviados pelos formulários.
- Senhas armazenadas utilizando `password_hash()` e verificadas com `password_verify()`.

## Tecnologias utilizadas

- PHP
- HTML5
- CSS3
- JSON
- Apache (XAMPP)

O projeto utiliza PHP puro, sem frameworks ou bibliotecas externas.

## Requisitos

Para executar o sistema, é necessário:

- PHP 8.0 ou superior.
- Apache.
- XAMPP ou ambiente equivalente.
- Navegador web.
- Git (opcional, para clonar o repositório).

## Instalação

### 1. Instalar o XAMPP

Baixe e instale o XAMPP:

https://www.apachefriends.org/pt_br/index.html

O XAMPP disponibiliza o servidor Apache e o PHP necessários para executar o projeto.

### 2. Baixar o projeto

É possível clonar o repositório utilizando o Git:

```bash
git clone https://github.com/LCVitor/SCVM.git
```

Ou baixar o projeto diretamente pelo GitHub, utilizando a opção **Code → Download ZIP**.

### 3. Colocar o projeto no diretório do servidor

No Linux, utilizando o XAMPP, coloque a pasta do projeto em:

```text
/opt/lampp/htdocs/
```

No Windows, normalmente o diretório é:

```text
C:\xampp\htdocs\
```

A estrutura deverá ficar semelhante a:

```text
htdocs/
└── SCVM/
    ├── config/
    ├── functions/
    ├── public/
    │   ├── index.php
    │   ├── dashboard.php
    │   ├── cadastro.php
    │   ├── logout.php
    │   ├── new_emp.php
    │   ├── app/
    │   └── assets/
    └── storage/
        ├── users.json
        └── products.json
```

### 4. Verificar os arquivos JSON

A pasta `storage` deve conter os arquivos:

- `users.json`: armazena os dados dos usuários.
- `products.json`: armazena os dados das mercadorias.

Caso estejam vazios, utilize um array JSON vazio:

```json
[]
```

Os arquivos precisam ter permissão de leitura e escrita para o servidor Apache.

No Linux, caso seja necessário ajustar as permissões:

```bash
sudo chown usuario:daemon /opt/lampp/htdocs/SCVM/storage
sudo chown usuario:daemon /opt/lampp/htdocs/SCVM/storage/users.json
sudo chown usuario:daemon /opt/lampp/htdocs/SCVM/storage/products.json

sudo chmod 775 /opt/lampp/htdocs/SCVM/storage
sudo chmod 664 /opt/lampp/htdocs/SCVM/storage/users.json
sudo chmod 664 /opt/lampp/htdocs/SCVM/storage/products.json
```

**Observação:** os comandos acima consideram uma instalação Linux do XAMPP em que o Apache utiliza o usuário/grupo `daemon` e o usuário do sistema é `usuario`. Caso o ambiente seja diferente, ajuste os nomes conforme a configuração local.

### 5. Iniciar o servidor

Abra o painel do XAMPP e inicie o serviço Apache.

No Linux, também é possível iniciar pelo terminal:

```bash
sudo /opt/lampp/lampp start
```

### 6. Acessar o sistema

Abra o navegador e acesse:

```text
http://localhost/SCVM/public/
```

A página inicial do sistema será exibida, permitindo realizar o login.

## Estrutura de pastas

| Diretório | Descrição |
|---|---|
| `config/` | Arquivos de configuração do sistema. |
| `functions/` | Funções auxiliares utilizadas pelo projeto. |
| `public/` | Arquivos públicos e páginas acessíveis pelo navegador. |
| `public/app/` | Páginas destinadas aos repositores. |
| `public/assets/` | Arquivos CSS, JavaScript e imagens. |
| `storage/` | Arquivos JSON utilizados para persistência dos dados. |

## Fluxo de utilização

1. O administrador realiza o login no sistema.
2. O administrador cadastra os funcionários e define seus corredores.
3. Cada repositor realiza o login com suas próprias credenciais.
4. O repositor acessa seu painel e cadastra as mercadorias.
5. Os produtos são armazenados no arquivo `products.json`.
6. O repositor consulta as mercadorias relacionadas ao seu corredor.

## Armazenamento dos dados

O SCVM utiliza arquivos JSON para armazenar as informações, dispensando a necessidade de um banco de dados.

Os dados dos usuários são armazenados em `users.json`, enquanto os dados das mercadorias são armazenados em `products.json`.

As senhas são armazenadas em formato de hash, utilizando os recursos nativos do PHP.

## Observações

- O sistema deve ser executado através de um servidor Apache com PHP habilitado.
- Não é recomendado acessar os arquivos PHP diretamente pelo sistema de arquivos.
- Os arquivos da pasta `storage` devem possuir permissões adequadas para que o Apache consiga realizar alterações.
- Para utilização inicial, é necessário possuir uma conta de administrador cadastrada no arquivo `users.json`.
- Recomenda-se realizar cópias de segurança dos arquivos JSON periodicamente.

## Autor

Desenvolvido como projeto acadêmico para a disciplina de Back-end I.
