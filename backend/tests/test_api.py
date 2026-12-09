def test_application_starts(client):
    response = client.get("/docs")
    assert response.status_code == 200


def test_root_endpoint(client):
    response = client.get("/")
    assert response.status_code == 200
    assert response.json()["status"] == "ok"


def test_health_endpoint(client):
    response = client.get("/api/v1/health")
    assert response.status_code == 200
    body = response.json()
    assert body["name"] == "3T Manager Copilot API"
    assert body["database"] == "not_configured"


def test_validation_error_is_handled(client):
    response = client.get("/api/v1/health", params={"unexpected": "value"})
    assert response.status_code == 200

