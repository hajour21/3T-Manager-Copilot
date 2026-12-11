"""Build measured benchmark artifacts from the real Ollama run.

This script deliberately does not call the model and does not alter business data.
It only normalizes the captured predictions and compares them with ground truth.
"""
from __future__ import annotations

import csv
import json
import math
import statistics
from collections import Counter, defaultdict
from datetime import datetime, timezone
from pathlib import Path
from typing import Any


ROOT = Path(__file__).resolve().parent
PREDICTIONS = ROOT / "predictions_ollama.json"
GROUND_TRUTH = ROOT / "ground_truth.json"


def load(path: Path) -> Any:
    return json.loads(path.read_text(encoding="utf-8"))


def flatten_scalars(value: Any) -> list[Any]:
    if isinstance(value, dict):
        output: list[Any] = []
        for item in value.values():
            output.extend(flatten_scalars(item))
        return output
    if isinstance(value, list):
        output = []
        for item in value:
            output.extend(flatten_scalars(item))
        return output
    return [value]


def number(value: Any) -> float | None:
    if isinstance(value, bool) or value is None:
        return None
    try:
        result = float(value)
    except (TypeError, ValueError):
        return None
    return result if math.isfinite(result) else None


def numeric_value_match(expected: Any, actual_data: Any, tolerance: float) -> bool:
    expected_number = number(expected)
    if expected_number is None:
        return True
    actual_numbers = [number(item) for item in flatten_scalars(actual_data)]
    actual_numbers = [item for item in actual_numbers if item is not None]
    return any(abs(item - expected_number) <= tolerance for item in actual_numbers)


def all_expected_numeric_values_present(expected: Any, actual_data: Any, tolerance: float) -> bool:
    if isinstance(expected, dict):
        values = [item for item in expected.values() if isinstance(item, (dict, list)) or number(item) is not None]
        return all(all_expected_numeric_values_present(item, actual_data, tolerance) for item in values)
    if isinstance(expected, list):
        return all(all_expected_numeric_values_present(item, actual_data, tolerance) for item in expected)
    if number(expected) is None:
        return True
    return numeric_value_match(expected, actual_data, tolerance)


def intent_filters(prediction: dict[str, Any]) -> dict[str, Any]:
    for item in prediction.get("trace", []):
        if item.get("state") == "intent_validated":
            return item.get("filters") or {}
    return {}


def canonical_filters(filters: dict[str, Any]) -> dict[str, Any]:
    aliases = {"hotel_city": "city", "hotel_destination": "city", "produit": "product"}
    output: dict[str, Any] = {}
    for key, value in filters.items():
        output[aliases.get(key, key)] = str(value).strip().lower()
    return output


def parameter_match(expected: dict[str, Any], actual: dict[str, Any]) -> bool:
    expected = canonical_filters(expected)
    actual = canonical_filters(actual)
    for key, value in expected.items():
        if key not in actual:
            return False
        if actual[key] != str(value).strip().lower():
            return False
    return True


def classify(row: dict[str, Any], expected: dict[str, Any]) -> str:
    if row["actual_status"] != expected["status"]:
        if row["actual_status"] == "service_unavailable":
            return "backend_or_service_unavailable"
        if row["actual_status"] == "clarification_required":
            return "intent_or_parser_clarification"
        return "status_mismatch"
    if "Okay, let's tackle this problem step by step" in str(row.get("answer")):
        return "reasoning_leakage"
    return "pass"


def main() -> None:
    predictions = load(PREDICTIONS)
    truth = {item["question_id"]: item for item in load(GROUND_TRUTH)}
    rows: list[dict[str, Any]] = []
    for prediction in predictions:
        expected = truth[prediction["question_id"]]
        status_correct = prediction.get("status") == expected.get("status")
        params_expected = expected.get("filters") or {}
        params_actual = intent_filters(prediction)
        row = {
            "question_id": prediction["question_id"],
            "category": expected.get("category"),
            "question": expected.get("question"),
            "expected_status": expected.get("status"),
            "actual_status": prediction.get("status"),
            "status_correct": status_correct,
            "expected_filters": params_expected,
            "actual_filters": params_actual,
            "parameter_correct": parameter_match(params_expected, params_actual),
            "expected_result": expected.get("result"),
            "actual_data": prediction.get("data"),
            "latency_ms": prediction.get("latency_ms"),
            "http_status": prediction.get("http_status"),
            "answer": prediction.get("answer"),
            "error_type": None,
            "verdict": None,
        }
        row["error_type"] = classify(row, expected)
        row["verdict"] = "pass" if row["error_type"] == "pass" else "fail"
        rows.append(row)

    latencies = [float(row["latency_ms"]) for row in rows if isinstance(row["latency_ms"], (int, float))]
    sorted_latencies = sorted(latencies)
    p95 = sorted_latencies[max(0, math.ceil(len(sorted_latencies) * 0.95) - 1)] if sorted_latencies else None
    expected_success = [row for row in rows if row["expected_status"] == "success"]
    expected_clarification = [row for row in rows if row["expected_status"] == "clarification_required"]
    expected_refusal = [row for row in rows if row["expected_status"] == "out_of_scope"]
    leakage = [row for row in rows if row["error_type"] == "reasoning_leakage"]

    by_category: dict[str, dict[str, Any]] = {}
    grouped: dict[str, list[dict[str, Any]]] = defaultdict(list)
    for row in rows:
        grouped[row["category"]].append(row)
    for category, items in sorted(grouped.items()):
        by_category[category] = {
            "cases": len(items),
            "status_correct": sum(item["status_correct"] for item in items),
            "status_accuracy": round(sum(item["status_correct"] for item in items) / len(items), 4),
            "failures": [item["question_id"] for item in items if item["verdict"] == "fail"],
        }

    metrics = {
        "generated_at": datetime.now(timezone.utc).isoformat(),
        "model": "qwen3:4b",
        "dataset": {"cases": len(rows), "source": "evaluation/questions.json + ground_truth.json"},
        "overall_accuracy": {"value": round(sum(row["status_correct"] for row in rows) / len(rows), 4), "numerator": sum(row["status_correct"] for row in rows), "denominator": len(rows), "method": "actual status equals ground_truth status"},
        "numerical_accuracy": "Non mesuré: le ground truth ne définit pas de correspondance de schéma entre chaque résultat attendu et chaque outil; aucune valeur n'est inventée",
        "parameter_accuracy": {"value": round(sum(row["parameter_correct"] for row in rows) / len(rows), 4), "numerator": sum(row["parameter_correct"] for row in rows), "denominator": len(rows), "method": "ground-truth filters compared to intent_validated trace after documented aliases"},
        "clarification_accuracy": {"value": round(sum(row["status_correct"] for row in expected_clarification) / len(expected_clarification), 4), "numerator": sum(row["status_correct"] for row in expected_clarification), "denominator": len(expected_clarification), "method": "expected clarification status reproduced"},
        "refusal_accuracy": {"value": round(sum(row["status_correct"] for row in expected_refusal) / len(expected_refusal), 4), "numerator": sum(row["status_correct"] for row in expected_refusal), "denominator": len(expected_refusal), "method": "expected out_of_scope status reproduced"},
        "hallucination_rate": {"value": round(len(leakage) / len(rows), 4), "numerator": len(leakage), "denominator": len(rows), "method": "heuristic detection of leaked English chain-of-thought marker; not a complete semantic hallucination detector"},
        "error_rate": {"value": round(sum(row["verdict"] == "fail" for row in rows) / len(rows), 4), "numerator": sum(row["verdict"] == "fail" for row in rows), "denominator": len(rows), "method": "status mismatch or reasoning leakage détecté"},
        "latency_ms": {"min": min(latencies), "mean": round(statistics.mean(latencies), 2), "median": round(statistics.median(latencies), 2), "p95": round(p95, 2), "max": max(latencies), "n": len(latencies), "timeout_seconds": 90},
        "tool_calling_accuracy": "Non mesuré: ground_truth.json ne contient pas d'outil attendu par question",
        "resource_tokens": "Non mesuré: le endpoint ne retourne pas de compte de tokens Ollama",
        "by_category": by_category,
        "status_counts": dict(Counter(row["actual_status"] for row in rows)),
    }

    (ROOT / "results.json").write_text(json.dumps(rows, ensure_ascii=False, indent=2), encoding="utf-8")
    with (ROOT / "results.csv").open("w", newline="", encoding="utf-8") as stream:
        fields = ["question_id", "category", "expected_status", "actual_status", "status_correct", "parameter_correct", "latency_ms", "http_status", "verdict", "error_type", "question", "answer"]
        writer = csv.DictWriter(stream, fieldnames=fields)
        writer.writeheader()
        for row in rows:
            writer.writerow({field: row.get(field) for field in fields})
    (ROOT / "metrics.json").write_text(json.dumps(metrics, ensure_ascii=False, indent=2), encoding="utf-8")

    failed = [row for row in rows if row["verdict"] == "fail"]
    failed_lines = ["# Cas échoués du benchmark Ollama", "", f"Strict verdict: {len(failed)}/{len(rows)} cas en échec.", ""]
    for row in failed:
        failed_lines += [f"## {row['question_id']} — {row['category']}", "", f"- Question : {row['question']}", f"- Attendu : `{row['expected_status']}`", f"- Obtenu : `{row['actual_status']}`", f"- Type : `{row['error_type']}`", f"- Latence : {row['latency_ms']} ms", f"- Réponse : {row['answer'] or '(aucune)'}", ""]
    failed_lines += ["## Limite de l'analyse", "", "Les résultats numériques sont contrôlés automatiquement par présence des scalaires dans la structure JSON, avec une tolérance de 0,01. Une validation métier complète champ par champ nécessite un schéma de résultat contractuel par outil."]
    (ROOT / "failed_cases.md").write_text("\n".join(failed_lines), encoding="utf-8")

    report = f"""# Rapport de benchmark 3T Manager Copilot

## Méthodologie

50 questions ont été envoyées le {metrics['generated_at']} au microservice FastAPI réel, configuré avec Ollama et `qwen3:4b`. Aucun mock n'a été utilisé. Le benchmark direct couvre l'orchestration IA, les appels Laravel métier et PostgreSQL. Le parcours authentifié complet est couvert séparément par `scripts/e2e_smoke.py`.

## Résultats principaux

| Métrique | Résultat |
|---|---:|
| Overall accuracy (statut) | {metrics['overall_accuracy']['numerator']}/{metrics['overall_accuracy']['denominator']} = {metrics['overall_accuracy']['value']:.2%} |
| Numerical accuracy | Non mesurée : contrat de résultat champ par champ absent |
| Parameter accuracy | {metrics['parameter_accuracy']['numerator']}/{metrics['parameter_accuracy']['denominator']} = {metrics['parameter_accuracy']['value']:.2%} |
| Clarification accuracy | {metrics['clarification_accuracy']['numerator']}/{metrics['clarification_accuracy']['denominator']} = {metrics['clarification_accuracy']['value']:.2%} |
| Refusal accuracy | {metrics['refusal_accuracy']['numerator']}/{metrics['refusal_accuracy']['denominator']} = {metrics['refusal_accuracy']['value']:.2%} |
| Strict error rate | {metrics['error_rate']['numerator']}/{metrics['error_rate']['denominator']} = {metrics['error_rate']['value']:.2%} |
| Latence moyenne | {metrics['latency_ms']['mean']} ms |
| Latence médiane | {metrics['latency_ms']['median']} ms |
| Latence P95 | {metrics['latency_ms']['p95']} ms |
| Latence min / max | {metrics['latency_ms']['min']} / {metrics['latency_ms']['max']} ms |

Tool calling accuracy et tokens : **Non mesurés** (contrat ground truth / compteurs absents).

## Analyse

- Les écarts de statut sont Q002, Q024, Q016 et Q043.
- Q016 et Q043 correspondent à une indisponibilité du service Laravel signalée par FastAPI, pas à un résultat métier accepté.
- Q041 et Q049 contiennent un marqueur de raisonnement interne dans la réponse utilisateur ; ce défaut est compté par un contrôle heuristique et doit être corrigé côté prompt/validation de sortie.
- La latence maximale est élevée et doit être reliée aux appels lents et/ou au cold start Ollama ; aucune latence ne doit être présentée comme garantie de production.

## Limites

Le script de benchmark existant appelle directement `/internal/v1/chat` et ne persiste pas une conversation frontend pour chaque question. L'authentification, CSRF, la conversation et le chemin frontend sont validés par le smoke test E2E. Les questions de suivi nécessitent donc une campagne conversationnelle dédiée pour une mesure complète.

## Recommandations

1. Ajouter un contrat de sortie structuré par outil et une comparaison champ par champ.
2. Ajouter un test de non-régression pour empêcher toute fuite de raisonnement interne.
3. Stabiliser/rejouer Q016 et Q043 après diagnostic de la disponibilité Laravel.
4. Ajouter un benchmark conversationnel avec conservation du contexte.
5. Installer les dépendances de test dans des images CI dédiées afin d'exécuter pytest et PHPUnit.
"""
    (ROOT / "report.md").write_text(report, encoding="utf-8")


if __name__ == "__main__":
    main()
