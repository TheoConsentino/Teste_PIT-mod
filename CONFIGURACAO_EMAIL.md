# Configuração do Gmail para Reset de Senha

## Passos para configurar o Gmail:

### 1. Ativar a verificação em duas etapas no Gmail
- Acesse sua conta Google
- Vá em "Gerenciar sua Conta do Google"
- Clique em "Segurança"
- Ative a "Verificação em duas etapas"

### 2. Gerar senha de app
- Na mesma seção de Segurança
- Clique em "Senhas de app"
- Selecione "Email" como aplicativo
- Copie a senha gerada (16 caracteres)

### 3. Configurar o arquivo .env
Substitua as seguintes linhas no arquivo `.env`:

```
MAIL_USERNAME=seu-email@gmail.com
MAIL_PASSWORD=sua-senha-de-app-de-16-caracteres
MAIL_FROM_ADDRESS="seu-email@gmail.com"
```

### 4. Testar o sistema
- Acesse a tela de login
- Clique em "Esqueceu sua senha?"
- Digite um email válido cadastrado no sistema
- Verifique se o email de reset foi enviado

## Funcionalidades implementadas:
✅ Link "Esqueceu sua senha?" na tela de login
✅ Página para solicitar reset de senha (aceita email ou matrícula)
✅ Envio de email com link de reset
✅ Página para redefinir senha com token
✅ Validação de token e expiração
✅ Interface em português

## Quem pode redefinir senha:

### ✅ Professores
- Podem redefinir usando email
- Sistema funciona normalmente

### ⚠️ Alunos
- **COM email cadastrado**: Podem redefinir usando email ou matrícula
- **SEM email cadastrado**: NÃO podem redefinir (precisam contatar administrador)

### 📋 Status atual dos usuários:
- Professor: ✅ Tem email cadastrado
- Alunos: ❌ Não têm email cadastrado

### 🔧 Para permitir que todos os alunos redefinam senha:
1. Cadastre emails para os alunos no banco de dados
2. Ou implemente um sistema alternativo (SMS, etc.)