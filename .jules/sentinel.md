## 2026-02-05 - [Bypassable Phar Deserialization Check]
**Vulnerability:** Conditional Phar protocol checks (e.g., `if (!image_ext && phar)`) could be bypassed by naming Phar archives with common image extensions (e.g., `phar://evil.png`).
**Learning:** Security checks that rely on other attributes (like file extensions) are often flawed and can be bypassed.
**Prevention:** Always use unconditional protocol checks (e.g., `if (stripos($url, 'phar://') !== false)`) for sensitive operations.
