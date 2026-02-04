# Sentinel Journal

## 2025-05-15 - Phar deserialization bypass via conditional check
**Vulnerability:** Attackers can bypass `phar://` protocol checks by using a valid image extension (e.g., `evil.phar.png`). The application only checked for the protocol if the extension was NOT an image.
**Learning:** Security checks that are conditionally applied based on other attributes (like file extensions) are easily bypassed if the condition can be manipulated.
**Prevention:** Always apply protocol and stream wrapper filters unconditionally, regardless of file extension or other metadata. Use case-insensitive checks (e.g., `str_ireplace` or `stripos`) to prevent bypasses using mixed casing.
