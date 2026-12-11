def test_health(client):
    response = client.get("/health")
    assert response.status_code == 200
    assert response.json()["status"] == "ok"


def test_internal_endpoint_requires_token(client):
    assert client.get("/internal/v1/tools").status_code == 401


def test_tools_are_read_only_and_whitelisted(client):
    response = client.get("/internal/v1/tools", headers={"Authorization": "Bearer test-token"})
    assert response.status_code == 200
    assert all(tool["read_only"] for tool in response.json()["tools"])


def test_chat_returns_explicit_unavailable_without_llm(client, monkeypatch):
    from app.config import get_settings

    monkeypatch.setattr(get_settings(), "llm_provider", None)
    monkeypatch.setattr(get_settings(), "ollama_model", None)
    response = client.post("/internal/v1/chat", headers={"Authorization": "Bearer test-token"}, json={"request_id": "req-1", "question": "Quel est le chiffre d'affaires ?"})
    assert response.status_code == 200
    assert response.json()["status"] == "service_unavailable"


def test_chat_uses_ollama(client, monkeypatch):
    import httpx
    from app.config import get_settings

    monkeypatch.setattr(get_settings(), "llm_provider", "ollama")
    monkeypatch.setattr(get_settings(), "ollama_model", "qwen3:4b")

    def fake_post(*args, **kwargs):
        return httpx.Response(200, json={"message": {"content": "<think>interne</think>Réponse de test Ollama."}})

    monkeypatch.setattr(httpx, "post", fake_post)
    response = client.post(
        "/internal/v1/chat",
        headers={"Authorization": "Bearer test-token"},
        json={"request_id": "req-ollama", "question": "Bonjour"},
    )
    assert response.status_code == 200
    assert response.json()["status"] == "success"
    assert response.json()["answer"] == "Réponse de test Ollama."


def test_chat_validates_question(client):
    response = client.post("/internal/v1/chat", headers={"Authorization": "Bearer test-token"}, json={"request_id": "req-1", "question": " "})
    assert response.status_code == 422
