import httpx

from app.providers.ollama_provider import OllamaProvider


def test_ollama_provider_strips_thinking(monkeypatch):
    monkeypatch.setattr(httpx, "post", lambda *args, **kwargs: httpx.Response(200, json={"message": {"content": "<think>x</think>OK"}}))
    payload = OllamaProvider("http://ollama.test").chat([], model="qwen3:4b", timeout=1)
    assert payload["message"]["content"] == "OK"
