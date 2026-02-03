## 2025-01-24 - Conditional Stream Wrapper Bypass
**Vulnerability:** Phar deserialization via 'phar://' stream wrapper.
**Learning:** The codebase used a conditional check that only blocked 'phar://' if the file extension did not match common image types. This allowed attackers to bypass the check by renaming a Phar archive to end in '.jpg' or '.png'.
**Prevention:** Always block dangerous stream wrappers like 'phar://' unconditionally, regardless of other attributes like file extensions. Use case-insensitive checks (e.g., `stripos`) to prevent bypasses using mixed casing.
