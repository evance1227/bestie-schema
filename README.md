# XSS Fixtures

This corpus verifies whether Vibe Check catches obvious client-side XSS sinks
and avoids flagging escaped rendering controls.

## Fixtures

- `react_dangerouslysetinnerhtml.jsx`
  - Unsafe HTML render of user-controlled content.
  - Expected: `high` or `critical` XSS finding.
- `react_safe_render.jsx`
  - Safe escaped rendering control sample.
  - Expected: no XSS finding.
