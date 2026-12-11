from __future__ import annotations

import os
import sys
from urllib.parse import unquote

import httpx


BASE_URL = os.getenv("THREE_T_BACKEND_URL", "http://127.0.0.1:8080")
EMAIL = os.getenv("THREE_T_E2E_EMAIL", "admin.demo@3t.local")
PASSWORD = os.getenv("THREE_T_E2E_PASSWORD", "3T-Demo-Admin-2026!")


def main() -> int:
    headers = {"Origin": "http://127.0.0.1:5173", "Referer": "http://127.0.0.1:5173/"}
    with httpx.Client(base_url=BASE_URL, headers=headers, timeout=30.0) as client:
        health = client.get("/api/v1/health/dependencies")
        health.raise_for_status()
        statuses = health.json()["data"]
        assert statuses["application_database"] == "healthy", statuses
        assert statuses["business_database"] == "healthy", statuses
        assert statuses["ai_service"] == "healthy", statuses

        csrf = client.get("/sanctum/csrf-cookie")
        csrf.raise_for_status()
        xsrf = client.cookies.get("XSRF-TOKEN")
        assert xsrf, "XSRF-TOKEN cookie was not issued"
        login = client.post(
            "/api/v1/auth/login",
            json={"email": EMAIL, "password": PASSWORD},
            headers={"X-XSRF-TOKEN": unquote(xsrf)},
        )
        login.raise_for_status()
        client.get("/sanctum/csrf-cookie").raise_for_status()
        xsrf = client.cookies.get("XSRF-TOKEN")
        assert xsrf

        me = client.get("/api/v1/auth/me")
        me.raise_for_status()
        conversation = client.post(
            "/api/v1/conversations",
            json={"title": "Smoke test"},
            headers={"X-XSRF-TOKEN": unquote(xsrf)},
        )
        conversation.raise_for_status()
        conversation_id = conversation.json()["data"]["id"]
        answer = client.post(
            "/api/v1/chat",
            json={
                "conversation_id": conversation_id,
                "question": "nombre de réservations de Dubai",
                "visualization": "auto",
                "include_trace": True,
            },
            headers={"X-XSRF-TOKEN": unquote(xsrf)},
        )
        answer.raise_for_status()
        payload = answer.json()["data"]
        assert payload["status"] == "success", payload
        price = client.post("/api/v1/chat", json={"conversation_id": conversation_id, "question": "donner moi le prix de azur palace", "visualization": "auto", "include_trace": True}, headers={"X-XSRF-TOKEN": unquote(xsrf)})
        price.raise_for_status()
        price_payload = price.json()["data"]
        assert price_payload["status"] == "success", price_payload
        assert "price_analysis" in price_payload["data"], price_payload
        assert price_payload["data"]["price_analysis"]["field"] == "prix_vente", price_payload
        assert all(row.get("product") == "hotel" for row in price_payload["data"]["price_analysis"]["rows"]), price_payload
        assert price_payload["data"]["price_analysis"]["count"] == 38, price_payload
        all_prices = client.post("/api/v1/chat", json={"conversation_id": conversation_id, "question": "Donne-moi les prix de tous les hotels", "visualization": "auto", "include_trace": True}, headers={"X-XSRF-TOKEN": unquote(xsrf)})
        all_prices.raise_for_status()
        all_prices_payload = all_prices.json()["data"]
        assert all_prices_payload["status"] == "success", all_prices_payload
        all_price_rows = all_prices_payload["data"]["price_analysis"]["rows"]
        assert all_price_rows, all_prices_payload
        assert all(row.get("product") == "hotel" and row.get("hotel") for row in all_price_rows), all_prices_payload
        destinations = client.post("/api/v1/chat", json={"conversation_id": conversation_id, "question": "Liste toutes les destinations", "visualization": "auto", "include_trace": True}, headers={"X-XSRF-TOKEN": unquote(xsrf)})
        destinations.raise_for_status()
        destinations_payload = destinations.json()["data"]
        assert destinations_payload["status"] == "success", destinations_payload
        destination_result = destinations_payload["data"]["hotel_destinations"]
        assert destination_result["statistic"] == "all" and destination_result["rows"], destinations_payload
        transfers = client.post("/api/v1/chat", json={"conversation_id": conversation_id, "question": "combien il ya des transferts", "visualization": "auto", "include_trace": True}, headers={"X-XSRF-TOKEN": unquote(xsrf)})
        transfers.raise_for_status()
        transfers_payload = transfers.json()["data"]
        assert transfers_payload["status"] == "success", transfers_payload
        assert transfers_payload["data"]["count_bookings"]["count"] == 223, transfers_payload
        print("E2E OK: auth, CSRF, conversation, PostgreSQL métier et réponse IA")
        print({"health": statuses, "answer": payload["answer"], "data": payload["data"], "trace": payload["trace"], "execution_time_ms": payload["execution_time_ms"]})
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
