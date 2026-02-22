#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../../../../" && pwd)"
cd "$ROOT_DIR"

echo "== Cavinx Health Check =="
echo "Root: $ROOT_DIR"
echo

CUSTOM_PHP_DIRS=(
  "wp-content/plugins/cavinx-auth-portal"
  "wp-content/plugins/cavinx-matches"
  "wp-content/themes/hello-elementor-child"
  "wp-content/mu-plugins"
)

echo "1) PHP syntax check (custom code)"
php_files=()
for dir in "${CUSTOM_PHP_DIRS[@]}"; do
  if [[ -d "$dir" ]]; then
    while IFS= read -r -d '' file; do
      php_files+=("$file")
    done < <(find "$dir" -type f -name "*.php" -print0)
  fi
done

if [[ ${#php_files[@]} -eq 0 ]]; then
  echo "   - No PHP files found in custom paths."
else
  ok_count=0
  fail_count=0
  for f in "${php_files[@]}"; do
    if php -l "$f" >/dev/null 2>&1; then
      ok_count=$((ok_count + 1))
    else
      fail_count=$((fail_count + 1))
      echo "   - Syntax error: $f"
      php -l "$f" || true
    fi
  done
  echo "   - Checked: ${#php_files[@]} | OK: $ok_count | FAIL: $fail_count"
  if [[ $fail_count -gt 0 ]]; then
    echo "   - Result: FAILED"
    exit 1
  fi
fi

echo
echo "2) Tooling availability"
if command -v node >/dev/null 2>&1; then
  echo "   - Node.js: available ($(node -v))"
else
  echo "   - Node.js: missing (JS lint/build commands unavailable on this host)"
fi

if command -v wp >/dev/null 2>&1; then
  echo "   - WP-CLI: available ($(wp --version --allow-root 2>/dev/null || echo 'version unknown'))"
else
  echo "   - WP-CLI: missing"
fi

echo
echo "3) WP-CLI runtime probe"
if command -v wp >/dev/null 2>&1; then
  if wp core is-installed --allow-root >/dev/null 2>&1; then
    echo "   - DB/API: WP core reachable from CLI"
  else
    echo "   - DB/API: WP-CLI cannot reach DB from this shell (frontend may still work normally)"
  fi
fi

echo
echo "4) File-system permissions"
for p in wp-content/uploads wp-content/plugins wp-content/themes; do
  if [[ -d "$p" ]]; then
    if [[ -w "$p" ]]; then
      echo "   - Writable: $p"
    else
      echo "   - Not writable: $p"
    fi
  fi
done

echo
echo "Result: OK"
