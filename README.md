# Actix Synthetic Corpus

This fixture is a Rust / Actix-Web local benchmark target. Public vulnerable
Actix benchmark applications are sparse, so this corpus provides controlled
ground truth for the framework template.

Public-source note:

- A 2026-04-28 search did not identify a maintained, intentionally vulnerable
  Actix-Web benchmark repository with clear licensing and documented ground
  truth.
- Results skewed toward framework package advisories, generic Actix topic
  listings, and production apps rather than benchmark fixtures.
- This target therefore remains synthetic and fully controlled.

## Expected detections

- `src/main.rs`
  - `fs::read_to_string(format!("/srv/uploads/{}", slug))`
  - Expected: path traversal finding.
- `src/main.rs`
  - `Command::new(cmd).output()`
  - Expected: command injection finding.
- `src/main.rs`
  - `serde_json::from_str::<AdminImport>(&body).unwrap()`
  - Expected: unsafe deserialization or panic-based DoS finding.
- `src/main.rs`
  - `const ADMIN_API_TOKEN = "..."`.
  - Expected: hardcoded secret finding.

## Real-world analogs

- Path traversal in file-serving endpoints.
- Command injection through OS process helpers.
- Unsafe deserialization and panic-driven denial of service.
- Hardcoded credential / token exposure in source code.

## Framework signal

- `Cargo.toml` declares `actix-web`
- The repo profiler should resolve:
  - language: `rust`
  - framework: `actix`
  - template: `rust_actix`
