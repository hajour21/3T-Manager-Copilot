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


def test_chat_returns_explicit_unavailable_without_llm(client):
    response = client.post("/internal/v1/chat", headers={"Authorization": "Bearer test-token"}, json={"request_id": "req-1", "question": "Quel est le chiffre d'affaires ?"})
    assert response.status_code == 200
    assert response.json()["status"] == "service_unavailable"


def test_chat_validates_question(client):
    response = client.post("/internal/v1/chat", headers={"Authorization": "Bearer test-token"}, json={"request_id": "req-1", "question": " "})
    assert response.status_code == 422
