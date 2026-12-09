"""Compare a future agent output file with ground_truth.json.

Usage: python evaluation/evaluate.py predictions.json
The script reports metrics only when predictions are supplied; it never invents
an AI score and marks missing cases as not evaluated.
"""
from __future__ import annotations
import json, sys
from decimal import Decimal
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
truth = {x["question_id"]: x for x in json.loads((ROOT / "evaluation/ground_truth.json").read_text(encoding="utf-8"))}
if len(sys.argv) != 2:
    print(json.dumps({"status":"not_evaluated", "reason":"predictions file not supplied", "cases":len(truth)}, ensure_ascii=False, indent=2)); raise SystemExit(0)
predictions = {x["question_id"]: x for x in json.loads(Path(sys.argv[1]).read_text(encoding="utf-8"))}
checked = exact_status = exact_filters = 0
for qid, expected in truth.items():
    actual = predictions.get(qid)
    if not actual: continue
    checked += 1
    exact_status += actual.get("status") == expected.get("status")
    exact_filters += actual.get("filters", {}) == expected.get("filters", {})
print(json.dumps({"status":"evaluated" if checked else "not_evaluated", "cases_total":len(truth), "cases_checked":checked, "status_accuracy":exact_status/checked if checked else None, "filter_accuracy":exact_filters/checked if checked else None, "numeric_accuracy":"not_implemented_without_result_schema"}, ensure_ascii=False, indent=2))
