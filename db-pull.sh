#!/bin/bash
#
# Pull the production database from the deploy host into a local .sql file.
# Requires SSH access and WP-CLI installed on the server.
# Import it afterwards with ./mysql-import.sh <file>.
#
set -euo pipefail

export $(grep -E 'DEPLOY_SSH_HOST|DEPLOY_SSH_PORT|DEPLOY_SSH_USERNAME|DEPLOY_DEST_PATH|DEPLOY_SSH_KEY_PATH' .env | xargs)

if [ -z "${DEPLOY_SSH_HOST:-}" ] || [ -z "${DEPLOY_SSH_PORT:-}" ] || [ -z "${DEPLOY_SSH_USERNAME:-}" ] || [ -z "${DEPLOY_DEST_PATH:-}" ] || [ -z "${DEPLOY_SSH_KEY_PATH:-}" ]; then
  echo "❌ Required SSH variables not set in .env"
  exit 1
fi

SSH_KEY_PATH="${DEPLOY_SSH_KEY_PATH/#\~/$HOME}"

if [ ! -f "$SSH_KEY_PATH" ]; then
  echo "❌ SSH key not found at $SSH_KEY_PATH"
  exit 1
fi

# DEPLOY_DEST_PATH points at wp-content; WordPress root is its parent.
REMOTE_WP="$(dirname "$DEPLOY_DEST_PATH")"
TIMESTAMP="$(date +"%Y-%m-%d_%H-%M-%S")"
OUTPUT_FILE="./prod_${TIMESTAMP}.sql"

echo "📥 Exporting production database from $REMOTE_WP ..."

set +e
ssh -i "$SSH_KEY_PATH" -p "$DEPLOY_SSH_PORT" \
  "${DEPLOY_SSH_USERNAME}@${DEPLOY_SSH_HOST}" \
  "cd '$REMOTE_WP' && command -v wp >/dev/null 2>&1 && wp db export - --skip-plugins --skip-themes" \
  > "$OUTPUT_FILE"
STATUS=$?
set -e

if [ $STATUS -ne 0 ] || [ ! -s "$OUTPUT_FILE" ]; then
  rm -f "$OUTPUT_FILE"
  cat <<'MSG'
❌ Could not export via WP-CLI on the server.

Shared hosting does not always have wp on PATH. Either:

  a) ssh in and check:  command -v wp
     If it is installed under another name or path, adjust this script.

  b) Export from phpMyAdmin in your host's control panel, download the .sql,
     then import it locally with:  ./mysql-import.sh path/to/file.sql

MSG
  exit 1
fi

echo "✅ Saved to $OUTPUT_FILE"
echo "   Import with: ./mysql-import.sh $OUTPUT_FILE"
echo
echo "⚠️  Remember to search-replace the production domain for localhost after import:"
echo "   ./wp.sh search-replace 'https://example.com' 'http://localhost:PORT' --all-tables --precise"
