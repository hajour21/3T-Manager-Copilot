from decimal import Decimal, InvalidOperation


def validate_decimal(value: object) -> Decimal:
    try:
        return Decimal(str(value))
    except (InvalidOperation, ValueError) as exc:
        raise ValueError("NUMERICAL_VALUE_INVALID") from exc
