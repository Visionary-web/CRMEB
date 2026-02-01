## 2025-05-14 - Flawed Phar Deserialization Check
**Vulnerability:** Flawed security checks for the 'phar://' stream wrapper that were only applied if the file path did NOT match common image extensions.
**Learning:** Attackers can name Phar archives with common image extensions (e.g., 'malicious.jpg') to bypass these conditional checks while still triggering deserialization via 'phar://'.
**Prevention:** Security checks for dangerous protocol wrappers like 'phar://' must be unconditional and case-insensitive, regardless of the file extension.
