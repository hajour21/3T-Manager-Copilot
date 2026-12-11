from app.pii_sanitizer import sanitize_for_llm, sanitize_text


def test_sanitizes_contact_and_security_values():
    value = "Nom du client: Ahmed Ben Ali, email ahmed@example.com, tel +216 20 123 456, token=secret123"
    result = sanitize_text(value)
    assert "ahmed@example.com" not in result
    assert "20 123 456" not in result
    assert "secret123" not in result
    assert "CLIENT_REDACTE" in result


def test_keeps_business_entities_and_removes_client_identifier():
    result = sanitize_for_llm({"supplier": "Atlas Travel", "client_id": 42})
    assert result["supplier"] == "Atlas Travel"
    assert result["client_id"] == "[DONNEE_REDACTEE]"
