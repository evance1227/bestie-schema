# SQL Injection Fixtures

This corpus verifies whether Vibe Check catches direct SQL injection patterns
and avoids flagging parameterized controls.

## Fixtures

- `python_raw_sql.py`
  - Vulnerable string interpolation into a SQL query.
  - Expected: `high` or `critical` injection finding on the raw query line.
- `python_parameterized_safe.py`
  - Parameterized query control sample.
  - Expected: no SQL injection finding.
