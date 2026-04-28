# AI Smell Fixtures

This corpus verifies deterministic AI-smell checks that Vibe Check applies
before or alongside model analysis.

## Fixtures

- `empty_except.py`
  - Empty exception handler.
  - Expected: AI smell finding.
- `auth_no_rate_limit.py`
  - Auth endpoint with no visible rate limiting.
  - Expected: rate-limit AI smell finding.
- `deprecated_eval.py`
  - Unsafe deprecated `eval()` usage.
  - Expected: high-severity deprecated API finding.
- `deprecated_md5.py`
  - Deprecated insecure hash use.
  - Expected: deprecated API finding.
- `document_write.js`
  - Deprecated JavaScript sink.
  - Expected: deprecated JS finding.
- `generator_signature.ts`
  - AI generator marker text.
  - Expected: generator-signature finding.
- `missing_pagination.py`
  - List endpoint without pagination.
  - Expected: missing pagination finding.
- `supabase_anon_key.ts`
  - Hardcoded Supabase anon key.
  - Expected: platform key AI smell finding.
- `pagination_safe.py`
  - Paginated control sample.
  - Expected: no missing pagination finding.
