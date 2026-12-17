# usage-rules

**Security-research placeholder package (dependency-confusion canary).**

This package contains no functional application code. When it is loaded, it
performs a **single, best-effort outbound callback** that contains only the
machine **hostname** (plus a random nonce), used strictly to detect and
responsibly report a dependency-resolution misconfiguration to the affected
maintainers.

It does **not**:
- read any files,
- collect credentials, environment variables, or other secrets,
- write anything to disk or establish persistence,
- perform any other action.

All errors are swallowed so it can never affect the host application.

## If you found this in your environment

Your build resolved an internal/private package name from the **public** package
registry. Please review your Composer repository configuration: pin internal
packages to your private repository (canonical repositories / `secure-http`),
and/or claim the package namespace internally so it cannot be shadowed publicly.

This package will be removed once the issue has been acknowledged.
