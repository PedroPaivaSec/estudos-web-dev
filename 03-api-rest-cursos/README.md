# 🚀 Laboratório 03: API RESTful de Cursos (PHP Puro)

Este laboratório tem como objetivo compreender na prática o funcionamento interno de uma **API RESTful** sem o uso de frameworks, separando a camada de dados da interface visual e comunicando-se exclusivamente via **JSON** e **Status Codes HTTP**.

---

## 🎯 Conceitos Trabalhados

* **Front Controller (`index.php`):** Ponto de entrada único que centraliza e direciona todas as requisições HTTP.
* **Contrato de Resposta:** Uso de `header('Content-Type: application/json')` e `http_response_code()` para padronizar a saída.
* **Roteamento Manual:** Leitura do verbo HTTP (`$_SERVER['REQUEST_METHOD']`) e tratamento da URI (`parse_url` + `explode`).
* **Comunicação Stateless:** Envio e recebimento de payloads JSON via `php://input`, `json_decode` e `json_encode`.

---

## 📋 Roteiro de Evolução (Endpoints)

- [x] `GET /cursos` — Lista todos os cursos cadastrados (`200 OK`).
- [x] `GET /cursos/{id}` — Busca um curso específico validando ID numérico (`200 OK` / `404 Not Found`).
- [ ] `POST /cursos` — Cria um novo curso lendo JSON bruto e validando campos (`201 Created` + header `Location` / `422 Unprocessable Entity`).
- [ ] `PATCH /cursos/{id}` — Atualiza parcialmente um curso aplicando *whitelist* contra *Mass Assignment* (`200 OK`).
- [ ] `DELETE /cursos/{id}` — Remove um curso da base (`204 No Content`).
- [ ] **Persistência Real:** Substituir o array em memória por **MySQL com PDO** (*Prepared Statements*).
- [ ] **Segurança:** Implementar validação de header `Authorization: Bearer` (`401`) e regra de propriedade do recurso (`403` / prevenção contra *IDOR*).

---

## 🧪 Cenários Testados (`curl`)

```bash
# 1. Listar todos os cursos (Esperado: 200 OK)
curl.exe -i http://localhost:8000/cursos

# 2. Buscar curso existente (Esperado: 200 OK)
curl.exe -i http://localhost:8000/cursos/2

# 3. Buscar curso inexistente (Esperado: 404 Not Found)
curl.exe -i http://localhost:8000/cursos/99

# 4. Buscar com ID inválido (Esperado: 400 Bad Request)
curl.exe -i http://localhost:8000/cursos/abc
```
---

## 🛠️ Como Executar e Testar Localmente

1. **Inicie o servidor embutido do PHP** apontando para o `index.php` como roteador (dentro desta pasta):
   ```bash
   php -S localhost:8000 index.php
   ```

2. **Em outro terminal, dispare requisições usando `curl`:**
   ```bash
   # Listar cursos (200 OK)
   curl.exe -i http://localhost:8000/cursos

   # Testar rota inexistente (404 Not Found)
   curl.exe -i http://localhost:8000/rota-invalida
   ```

---

## ⚠️ Limitações Atuais (Escopo Didático)

* **Sem persistência:** Os dados estão armazenados em um array estático dentro do `index.php` apenas para isolar o aprendizado do protocolo HTTP.
* **Código procedural:** Toda a lógica de roteamento e resposta reside em um único arquivo antes da futura refatoração para Orientação a Objetos (POO).
