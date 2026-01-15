# 📝 Sistema de Cadastro com Validação em PHP

Este projeto é um formulário de registro funcional que demonstra o tratamento de dados e validações de segurança no Back-end utilizando PHP, aliado a uma interface moderna e responsiva.

## 🚀 Tecnologias Utilizadas
- PHP: Processamento de dados e validação no lado do servidor.
- HTML5: Estrutura semântica.
- CSS3: Layout moderno utilizando Flexbox e feedback visual de erros/sucesso.

## ⚙️ Funcionalidades e Validações
O sistema garante a integridade dos dados através das seguintes regras:
- Nome: Campo obrigatório com validação de tamanho mínimo (5 caracteres).
- Idade: Validação de número inteiro dentro da faixa permitida (18 a 110 anos).
- E-mail: Verificação de formato oficial através do filtro FILTER_VALIDATE_EMAIL.
- URL: Campo opcional com validação de estrutura de link caso preenchido.
- Feedback: Sistema de alertas estilizados que informam o usuário sobre o status do cadastro.

## 📂 Como Executar
1. Clone este repositório.
2. Certifique-se de ter o PHP instalado.
3. No terminal, dentro da pasta do projeto, execute o comando: php -S localhost:8000
4. Acesse http://localhost:8000 em seu navegador.

---
Projeto desenvolvido para fins de estudo.