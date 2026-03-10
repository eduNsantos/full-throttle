## 🚀 Configuração do Ambiente

Siga os passos abaixo para executar o projeto localmente.

### 1. Copiar o arquivo de ambiente

Copie o arquivo de exemplo `.env.example` para `.env`:

```bash
cp .env.example .env
```

Caso necessário, edite o arquivo `.env` com as configurações do seu ambiente.

---

### 2. Subir os containers Docker

Execute o comando abaixo para iniciar os serviços do projeto:

```bash
docker compose up -d
```

Esse comando irá:

* Construir os containers necessários
* Iniciar os serviços em segundo plano
* Configurar o ambiente de desenvolvimento automaticamente

---

### 3. Instalar dependências do Composer

Após subir os containers, instale as dependências do projeto:

```bash
docker compose exec php composer install
```

---

### 4. Executar os testes

Para rodar os testes automatizados com PHPUnit:

```bash
docker compose exec php composer test
```

---

### 5. Verificar containers em execução

Para confirmar que os containers estão rodando:

```bash
docker compose ps
```

---

### 6. Parar o ambiente

Para parar os containers:

```bash
docker compose down
```
