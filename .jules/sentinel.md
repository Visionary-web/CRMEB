## 2024-05-23 - [Flawed Conditional Phar Check]
**Vulnerability:** Phar deserialization via protocol wrapper bypass.
**Learning:** Security checks for stream wrappers like `phar://` were conditionally applied only if the filename did NOT match common image extensions. However, a Phar archive can be named with an image extension (e.g., `image.jpg`) and still be executed by the `phar://` wrapper.
**Prevention:** Always apply security protocol/wrapper checks unconditionally, regardless of the file extension or other attributes. Use case-insensitive checks (e.g., `str_ireplace` or `strtolower`) to prevent casing bypasses.
