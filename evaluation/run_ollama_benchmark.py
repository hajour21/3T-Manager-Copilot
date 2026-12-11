"""Run the 50-question benchmark against the local FastAPI/Ollama service.

Usage from the repository root:
    python evaluation/run_ollama_benchmark.py

Environment variables:
    AI_SERVICE_URL   default: http://127.0.0.1:8101
    AI_SERVICE_TOKEN optional internal token
"""
from __future__ import annotations

import json
import os
import time
import urllib.error
import urllib.request
from datetime import datetime, timezone
from pathlib import Path


ROOT = Path(__file__).resolve().parents[1]
QUESTIONS = ROOT / "evaluation" / "questions.json"
OUTPUT = ROOT / "evaluation" / "predictions_ollama.json"
BASE_URL = os.getenv("AI_SERVICE_URL", "http://127.0.0.1:8101").rstrip("/")
TOKEN = os.getenv("AI_SERVICE_TOKEN", "")


def call(question: dict[str, object], index: int) -> dict[str, object]:
    payload = {
        "request_id": f"benchmark-{index:03d}",
        "question": question["question"],
        "visualization": "auto",
        "preferred_currency": question.get("currency", "TND"),
    }
    body = json.dumps(payload, ensure_ascii=False).encode("utf-8")
    headers = {"Content-Type": "application/json"}
    if TOKEN:
        headers["X-Internal-Token"] = TOKEN
    request = urllib.request.Request(f"{BASE_URL}/internal/v1/chat", data=body, headers=headers, method="POST")
    started = time.perf_counter()
    try:
        with urllib.request.urlopen(request, timeout=90) as response:
            result = json.loads(response.read().decode("utf-8"))
        status = "http_ok"
    except (urllib.error.HTTPError, urllib.error.URLError, TimeoutError, json.JSONDecodeError) as exc:
        result = {"status": "request_error", "error": type(exc).__name__}
        status = "request_error"
    result.update({"question_id": question["question_id"], "http_status": status, "latency_ms": round((time.perf_counter() - started) * 1000, 2)})
    return result


def main() -> None:
    questions = json.loads(QUESTIONS.read_text(encoding="utf-8"))
    predictions = []
    for index, question in enumerate(questions, start=1):
        print(f"[{index:02d}/{len(questions)}] {question['question_id']} ...", flush=True)
        predictions.append(call(question, index))
    OUTPUT.write_text(json.dumps(predictions, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    print(f"Résultats écrits dans {OUTPUT}")
    print(f"Évaluation : python evaluation/evaluate.py evaluation/predictions_ollama.json")
    print(f"Exécuté le {datetime.now(timezone.utc).isoformat()}")


if __name__ == "__main__":
    main()
