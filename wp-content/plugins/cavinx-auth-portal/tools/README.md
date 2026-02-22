# Cavinx Auth Portal Tools

## Health Check

Run from project root:

```bash
wp-content/plugins/cavinx-auth-portal/tools/health-check.sh
```

What it checks:

- PHP syntax on custom Cavinx code (plugins/theme/MU plugins).
- Node.js availability (for JS tooling).
- WP-CLI availability and DB reachability from CLI shell.
- Write permissions on core content folders (`uploads`, `plugins`, `themes`).

Use this before and after major plugin/theme edits.
