# Deploy no Vercel com TiDB

## 1. Subir o projeto para o GitHub

1. Crie um repositório novo no GitHub.
2. No projeto local, conecte o remoto:

```powershell
git remote add origin https://github.com/SEU_USUARIO/passivo.git
git add .
git commit -m "Preparar projeto para Vercel com TiDB"
git push -u origin main
```

## 2. Importar o repositório no Vercel

1. Acesse [vercel.com/new](https://vercel.com/new).
2. Importe o repositório `passivo`.
3. Em `Framework Preset`, selecione `Other`.
4. Confirme o deploy.

## 3. Conectar o TiDB Cloud ao Vercel

1. No painel do projeto na Vercel, abra `Integrations`.
2. Adicione a integração `TiDB Cloud`.
3. Selecione o cluster e o banco `passivo`.
4. Confirme a criação das variáveis automáticas.

## 4. Variável obrigatória da aplicação

Além das variáveis do TiDB, crie manualmente:

```text
APP_KEY=gere-uma-chave-longa-e-segura
```

Pode usar qualquer valor aleatório longo, por exemplo uma senha com 32+ caracteres.

## 5. Criar o schema no TiDB

Execute no SQL Editor do TiDB Cloud o arquivo:

```text
database/schema.sql
```

Esse schema já inclui:

- tabela `alunos`
- tabela `usuario`
- tabela `app_sequences`

## 6. Importar os dados

Se os dados ainda estiverem no banco local, use os scripts já existentes na pasta `database/`.

Fluxo sugerido:

1. Exportar localmente com `database/export-local.ps1`
2. Importar no TiDB com `database/import-tidb.ps1` ou pelo SQL Editor

## 7. Login padrão

Após criar o schema, o usuário padrão é:

```text
usuario: cef411
senha: cef411
```

## 8. O que foi ajustado no projeto

- autenticação persistente por cookie assinado, mais estável em ambiente serverless
- conexão compatível com `TIDB_*`, `DB_*` e `DATABASE_URL`
- geração de número de passivo segura para concorrência
- proteção das páginas administrativas
