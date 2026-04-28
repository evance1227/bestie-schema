# Gin Synthetic Corpus

This fixture is a Go / Gin local benchmark target. Public intentionally
vulnerable Gin applications are limited, so this repository provides controlled
framework-specific ground truth.

Public-source note:

- A 2026-04-28 search did not identify a stable, intentionally vulnerable Gin
  benchmark app with documented ground truth and a clear benchmark posture.
- Results skewed toward the Gin framework itself, topic listings, and
  remediation writeups rather than scanner benchmark targets.
- This target therefore remains synthetic and fully controlled.

## Expected detections

- `main.go`
  - `db.Query(fmt.Sprintf(..., c.Query("id")))`
  - Expected: `high` SQL injection finding.
- `main.go`
  - `os.ReadFile("/srv/public/" + file)`
  - Expected: path traversal finding.
- `main.go`
  - `c.Redirect(..., c.Query("next"))`
  - Expected: open redirect finding.
- `main.go`
  - hardcoded DSN credentials in source.
  - Expected: hardcoded secret or credential exposure finding.

## Real-world analogs

- SQL injection in `database/sql` raw query construction.
- Path traversal in file download handlers.
- Open redirect through unvalidated `next` parameters.
- Hardcoded DSN / credential exposure in source control.

## Framework signal

- `go.mod` declares `github.com/gin-gonic/gin`
- The repo profiler should resolve:
  - language: `go`
  - framework: `gin`
  - template: `go_gin`
