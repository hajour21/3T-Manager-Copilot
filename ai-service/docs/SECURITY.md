# Security

- Internal endpoints require the technical bearer token.
- Scope is received from Laravel and is not trusted from a browser or model.
- No PostgreSQL credentials are read by this service.
- Model output is untrusted and must pass tool and response validation.
- Secrets and full conversation content must not be logged by default.
- Prompts are not evaluated as Python and variables are rendered without `eval` or `exec`.
