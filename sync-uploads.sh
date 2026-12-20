#!/bin/bash

export $(grep -E 'DEPLOY_SSH_HOST|DEPLOY_SSH_PORT|DEPLOY_SSH_USERNAME|DEPLOY_DEST_PATH|DEPLOY_SSH_KEY_PATH' .env | xargs)

if [ -z "$DEPLOY_SSH_HOST" ] || [ -z "$DEPLOY_SSH_PORT" ] || [ -z "$DEPLOY_SSH_USERNAME" ] || [ -z "$DEPLOY_DEST_PATH" ] || [ -z "$DEPLOY_SSH_KEY_PATH" ]; then
  echo "❌ Required SSH variables not set in .env"
  exit 1
fi

SSH_KEY_PATH="${DEPLOY_SSH_KEY_PATH/#\~/$HOME}"

if [ ! -f "$SSH_KEY_PATH" ]; then
  echo "❌ SSH key not found at $SSH_KEY_PATH"
  exit 1
fi

REMOTE="${DEPLOY_SSH_USERNAME}@${DEPLOY_SSH_HOST}:${DEPLOY_DEST_PATH}/uploads/"
LOCAL="wp-content/uploads/"

echo "📥 Syncing uploads from production..."
echo "   Source: $REMOTE"
echo "   Dest:   $LOCAL"

rsync -avz \
  -e "ssh -p $DEPLOY_SSH_PORT -i $SSH_KEY_PATH" \
  "$REMOTE" \
  "$LOCAL"

if [ $? -eq 0 ]; then
  echo "✅ Uploads synced successfully."
else
  echo "❌ Sync failed. Check your SSH credentials and key permissions."
  exit 1
fi
