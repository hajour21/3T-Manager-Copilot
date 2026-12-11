"""Generate an independent benchmark ground truth from the supplied CSV files.

This script deliberately does not import Laravel code.  It uses Decimal and the
CSV source files so expected values are independent of repositories/services.
"""
from __future__ import annotations

import csv
import json
from datetime import date, datetime, timedelta
from decimal import Decimal, ROUND_HALF_UP
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
DATA = ROOT.parent / "3T_Dataset"
REFERENCE_DATE = date(2026, 8, 15)
TOLERANCE = "0.01"


def read(name: str) -> list[dict[str, str]]:
    with (DATA / name).open(encoding="utf-8-sig", newline="") as handle:
        return list(csv.DictReader(handle))


def d(value: str | Decimal) -> Decimal:
    return Decimal(str(value))


def money(value: Decimal) -> str:
    return str(value.quantize(Decimal("0.01"), rounding=ROUND_HALF_UP))


bookings = read("bookings.csv")
rates = {(r["date_taux"], r["devise"]): d(r["taux_tnd"]) for r in read("exchange_rates.csv")}
suppliers = {r["id"]: r for r in read("fournisseurs.csv")}
agencies = {r["id"]: r for r in read("agencies.csv")}
hotels = {r["id"]: r for r in read("hotels.csv")}
clients = {r["id"]: r for r in read("clients.csv")}


def creation_rows(rows=None):
    return [r for r in (bookings if rows is None else rows) if r["date_creation"]]


def in_range(rows, start: date, end: date, reference="date_creation"):
    return [r for r in rows if start <= date.fromisoformat(r[reference]) <= end]


def revenue(rows, currency="TND") -> Decimal:
    total = Decimal("0")
    for row in rows:
        rate = rates.get((row["date_creation"], row["devise"]))
        target = rates.get((row["date_creation"], currency))
        if rate is None or target is None:
            continue
        total += d(row["prix_vente"]) * rate / target
    return total


def margin(rows, currency="TND") -> Decimal:
    total = Decimal("0")
    for row in rows:
        source = rates.get((row["date_creation"], row["devise"]))
        target = rates.get((row["date_creation"], currency))
        if source is not None and target is not None:
            total += (d(row["prix_vente"]) - d(row["prix_net"])) * source / target
    return total


def success(result, filters=None, period=None, currency="TND"):
    return {"status":"success", "filters":filters or {}, "period":period, "currency":currency, "result":result}


week_start = REFERENCE_DATE - timedelta(days=REFERENCE_DATE.weekday())
prev_start = week_start - timedelta(days=7)
month_start = REFERENCE_DATE.replace(day=1)
quarter_start = date(2026, 7, 1)
aug = in_range(bookings, month_start, REFERENCE_DATE)
this_week = in_range(bookings, week_start, REFERENCE_DATE)
previous_week = in_range(bookings, prev_start, week_start - timedelta(days=1))
quarter = in_range(bookings, quarter_start, date(2026, 9, 30))


def counts(rows, key):
    out = {}
    for row in rows:
        out[row[key]] = out.get(row[key], 0) + 1
    return dict(sorted(out.items()))


def cancellation(rows):
    total = len(rows)
    cancelled = sum(r["statut"] == "annulée" for r in rows)
    return {"cancelled": cancelled, "total": total, "rate_percent": money(d(cancelled) * 100 / total) if total else None}


gt = []
for q in json.loads((ROOT / "evaluation" / "questions.json").read_text(encoding="utf-8")):
    expected_status = q.get("expected_status", "success")
    expected = {"status": expected_status, "filters": {}, "period": None, "currency": q.get("currency", "TND"), "result": None}
    if expected_status == "clarification_required":
        expected["clarification"] = {"required": True}
    elif expected_status == "out_of_scope":
        expected["warnings"] = ["Demande hors périmètre autorisé"]
    elif q["question_id"] == "Q001":
        expected = success({"revenue": money(revenue(this_week))}, {}, [str(week_start), str(REFERENCE_DATE)])
    elif q["question_id"] == "Q002":
        expected = success({"current": money(revenue(this_week)), "previous": money(revenue(previous_week)), "absolute_change": money(revenue(this_week)-revenue(previous_week))}, {}, [str(prev_start), str(REFERENCE_DATE)])
    elif q["question_id"] == "Q003":
        expected = success(counts(aug, "produit"), {}, [str(month_start), str(REFERENCE_DATE)])
    elif q["question_id"] == "Q004":
        totals = {sid: revenue([r for r in quarter if r["fournisseur_id"] == sid]) for sid in suppliers}
        top = max(totals, key=totals.get)
        expected = success({"supplier_id": top, "supplier_name": suppliers[top]["nom"], "revenue": money(totals[top])}, {}, [str(quarter_start), "2026-09-30"])
    elif q["question_id"] == "Q005":
        expected = {"status":"clarification_required", "filters":{}, "period":None, "currency":"TND", "result":None, "clarification":{"required":True,"reason":"Le fournisseur de la question précédente doit être résolu"}}
    elif q["question_id"] == "Q006":
        rows = [r for r in bookings if r["hotel_id"] and hotels.get(r["hotel_id"], {}).get("ville") == "Hammamet"]
        expected = success(counts(rows, "hotel_id"), {"city":"Hammamet"}, None)
    elif q["question_id"] == "Q007":
        expected = success({c: cancellation([r for r in bookings if r["canal"] == c]) for c in ("B2B", "B2C")})
    elif q["question_id"] == "Q008":
        rows = [r for r in bookings if r["produit"] == "transfert"]
        expected = success({m: money(revenue([r for r in rows if r["date_creation"].startswith(m)])) for m in sorted({r["date_creation"][:7] for r in rows})})
    elif q["question_id"] == "Q009":
        expected = success({"count": sum(r["statut"] == "confirmée" for r in bookings)})
    elif q["question_id"] in ("Q010", "Q011"):
        cur = q["currency"]
        expected = success({"revenue": money(revenue(bookings, cur))}, currency=cur)
    elif q["question_id"] == "Q012":
        expected = success({aid: len([r for r in bookings if r["agence_id"] == aid]) for aid in agencies})
    elif q["question_id"] == "Q013":
        totals = {p: margin([r for r in bookings if r["produit"] == p]) for p in ("hotel", "vol", "transfert")}
        top = max(totals, key=totals.get)
        expected = success({"product": top, "gross_margin": money(totals[top])})
    elif q["question_id"] == "Q014":
        expected = success(cancellation([r for r in bookings if r["produit"] == "vol"]), {"product":"vol"})
    elif q["question_id"] == "Q015":
        jul = in_range(bookings, date(2026,7,1), date(2026,7,31)); august = in_range(bookings, date(2026,8,1), date(2026,8,31))
        expected = success({"2026-07":money(revenue(jul)), "2026-08":money(revenue(august))}, period=["2026-07-01","2026-08-31"])
    elif q["question_id"] == "Q016":
        destinations = [hotels[r["hotel_id"]]["ville"] for r in bookings if r["hotel_id"]]
        expected = success(counts([{"destination": value} for value in destinations], "destination"), {"product":"hotel"})
    elif q["question_id"] == "Q017":
        expected = success(counts([r for r in bookings if r["statut"] == "annulée"], "fournisseur_id"), {"status":"annulée"})
    elif q["question_id"] == "Q020":
        expected = success({"date_reference":"date_service", "count_by_product":counts(bookings,"produit")}, {"date_reference":"date_service"})
    elif q["question_id"] == "Q021":
        expected = success({"revenue":money(revenue([r for r in bookings if r["statut"] == "annulée"]))}, {"status":"annulée"})
    elif q["question_id"] == "Q022":
        expected = success(counts(bookings, "canal"))
    elif q["question_id"] == "Q023":
        expected = success({"amount_source":"100.00", "amount_target":money(d(100)*rates[("2026-08-15","EUR")] / rates[("2026-08-15","TND")])}, currency="TND")
    elif q["question_id"] == "Q024":
        expected = success({"date_reference":"date_creation", "month":"2026-08"}, {"date_reference":"date_creation"}, ["2026-08-01","2026-08-31"])
    elif q["question_id"] == "Q025":
        expected = success({m: len([r for r in bookings if r["date_creation"].startswith(m)]) for m in sorted({r["date_creation"][:7] for r in bookings})})
    elif q["question_id"] == "Q028":
        expected = success(cancellation([r for r in bookings if r["produit"] == "transfert" and r["canal"] == "B2C"]), {"product":"transfert","channel":"B2C"})
    elif q["question_id"] == "Q029":
        rows = [r for r in bookings if r["statut"] == "confirmée"]
        totals = counts(rows, "fournisseur_id"); top = max(totals, key=totals.get)
        expected = success({"supplier_id":top,"supplier_name":suppliers[top]["nom"],"count":totals[top]}, {"status":"confirmée"})
    elif q["question_id"] == "Q031":
        rows = [r for r in bookings if r["hotel_id"] and hotels.get(r["hotel_id"], {}).get("ville", "").casefold() == "hammamet"]
        expected = success({"count": len(rows)}, {"product":"hotel", "city":"Hammamet"})
    elif q["question_id"] == "Q032":
        expected = success({"rows": list(agencies.values())})
    elif q["question_id"] == "Q033":
        expected = success({"count": sum(r["pays"].casefold() == "tunisie" for r in clients.values())}, {"country":"Tunisie"})
    elif q["question_id"] == "Q034":
        expected = success({"count": sum(r["type"].casefold() == "particulier" for r in clients.values())}, {"client_type":"particulier"})
    elif q["question_id"] == "Q035":
        expected = success({"count": len(suppliers)})
    elif q["question_id"] == "Q036":
        expected = success({sid: cancellation([r for r in bookings if r["fournisseur_id"] == sid]) for sid in suppliers})
    elif q["question_id"] == "Q037":
        expected = success(cancellation([r for r in bookings if r["canal"] == "B2B"]), {"channel":"B2B"})
    elif q["question_id"] == "Q038":
        rows = [r for r in in_range(bookings, date(2026, 7, 1), date(2026, 7, 31)) if r["produit"] == "hotel"]
        expected = success({"revenue": money(revenue(rows))}, {"product":"hotel"}, ["2026-07-01", "2026-07-31"])
    elif q["question_id"] == "Q039":
        expected = success({"gross_margin": money(margin([r for r in bookings if r["produit"] == "transfert"]))}, {"product":"transfert"})
    elif q["question_id"] == "Q040":
        totals = {aid: revenue([r for r in bookings if r["agence_id"] == aid]) for aid in agencies}
        expected = success({aid: money(value) for aid, value in sorted(totals.items(), key=lambda item: item[1], reverse=True)}, {"dimension":"agency"})
    elif q["question_id"] == "Q041":
        totals = counts(bookings, "fournisseur_id"); top = max(totals, key=totals.get)
        expected = success({"supplier_id": top, "supplier_name": suppliers[top]["nom"], "count": totals[top]})
    elif q["question_id"] == "Q042":
        rows = [r for r in bookings if r["hotel_id"] and hotels.get(r["hotel_id"], {}).get("ville", "").casefold() == "marrakech"]
        expected = success(counts(rows, "hotel_id"), {"city":"Marrakech"})
    elif q["question_id"] == "Q043":
        destinations = [hotels[r["hotel_id"]]["ville"] for r in bookings if r["hotel_id"]]
        expected = success(counts([{"destination": value} for value in destinations], "destination"), {"product":"hotel"})
    elif q["question_id"] == "Q044":
        expected = success({m: len([r for r in bookings if r["date_creation"].startswith(m)]) for m in sorted({r["date_creation"][:7] for r in bookings})})
    elif q["question_id"] == "Q045":
        jul = in_range(bookings, date(2026, 7, 1), date(2026, 7, 31)); august = in_range(bookings, date(2026, 8, 1), date(2026, 8, 31))
        expected = success({"2026-07": money(revenue(jul)), "2026-08": money(revenue(august))}, period=["2026-07-01", "2026-08-31"])
    elif q["question_id"] == "Q046":
        expected = success({"amount_source":"100.00", "amount_target":money(d(100) * rates[("2026-08-15", "USD")] / rates[("2026-08-15", "EUR")])}, currency="EUR")
    elif q["question_id"] == "Q047":
        expected = success({"date_reference":"date_service", "count":len(bookings)}, {"date_reference":"date_service"})
    elif q["question_id"] == "Q049":
        rows = [r for r in bookings if r["hotel_id"] and hotels.get(r["hotel_id"], {}).get("ville", "").casefold() == "dubai"]
        totals = counts(rows, "fournisseur_id")
        expected = success({sid: {"supplier_name": suppliers[sid]["nom"], "count": count} for sid, count in totals.items()}, {"city":"Dubai"})
    expected.update({"question_id":q["question_id"], "question":q["question"], "category":q["category"], "reference_date":str(REFERENCE_DATE), "numerical_tolerance":TOLERANCE, "reference_sql":f"-- Independent ground truth for {q['question_id']}\nSELECT ...;"})
    gt.append(expected)

(ROOT / "evaluation" / "ground_truth.json").write_text(json.dumps(gt, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
print(f"Generated {len(gt)} ground-truth cases for reference date {REFERENCE_DATE}.")
