#!/bin/bash
#
# Rename this template into a new project.
#
# Everything in the template derives from one root string, "panbase", in three
# mechanical forms. This script replaces all three and nothing else:
#
#   panbase   folders, text domains, block namespace, function and hook
#             prefixes, option keys, package names
#   PANBASE   PHP constants
#   PanBase   class prefixes, @package tags, display names
#
# Safe to run on a fresh template because there is no database yet. Do NOT run
# it on a live site: block names live inside post content, post types live in
# wp_posts, option keys live in wp_options, and renaming the code without
# migrating the database breaks all three.
#
# Usage:
#   ./rename-project.sh tryllejan --ports 8100            # dry run
#   ./rename-project.sh tryllejan --ports 8100 --apply
#
set -euo pipefail

RED='\033[0;31m'; GREEN='\033[0;32m'; YELLOW='\033[0;33m'; NC='\033[0m'

FROM_SLUG='panbase'
FROM_UPPER='PANBASE'
FROM_STUDLY='PanBase'

SLUG=''
PORT_BASE=''
APPLY=0
RESET_GIT=0

usage() {
  cat <<USAGE
Usage: ./rename-project.sh <slug> --ports <base> [--apply] [--reset-git]

  <slug>        lowercase letters and digits, must start with a letter. No
                hyphens: the slug also becomes part of PHP function names
                e.g. tryllejan  ->  tryllejan-theme, tryllejan-core, TRYLLEJAN_,
                                    Tryllejan_Blocks

  --ports N     port block for docker compose: N, N+1, N+2, N+3
                (WordPress, MySQL, phpMyAdmin, Mailpit)

  --apply       actually write. Without it, nothing is changed.
  --reset-git   delete git history and start a fresh repo.
USAGE
}

while [[ $# -gt 0 ]]; do
  case "$1" in
    --ports)     PORT_BASE="${2:-}"; shift 2 ;;
    --apply)     APPLY=1; shift ;;
    --reset-git) RESET_GIT=1; shift ;;
    -h|--help)   usage; exit 0 ;;
    -*)          echo -e "${RED}Unknown option: $1${NC}"; usage; exit 1 ;;
    *)           SLUG="$1"; shift ;;
  esac
done

[[ -z "$SLUG" ]] && { usage; exit 1; }
[[ -z "$PORT_BASE" ]] && { echo -e "${RED}--ports is required${NC}"; usage; exit 1; }

# No hyphens: panbase_inline_svg() would become foo-bar_inline_svg(), which PHP
# cannot parse.
if ! [[ "$SLUG" =~ ^[a-z][a-z0-9]*$ ]]; then
  echo -e "${RED}Invalid slug '$SLUG'. Use only lowercase letters and digits, starting with a letter.${NC}"
  [[ "$SLUG" == *-* ]] && echo "Hyphens break PHP function names. Try '${SLUG//-/}'."
  exit 1
fi

if [[ "$SLUG" == "$FROM_SLUG" ]]; then
  echo -e "${RED}That is already the template's own slug.${NC}"
  exit 1
fi

if ! [[ "$PORT_BASE" =~ ^[0-9]{4,5}$ ]]; then
  echo -e "${RED}--ports must be a 4 or 5 digit number, e.g. 8100${NC}"
  exit 1
fi

# Derived forms. STUDLY is built from the slug so it can never contain a space,
# which would break class names. Display names in style.css and the plugin
# header can be prettied up by hand afterwards.
UPPER=$(echo "$SLUG" | tr 'a-z' 'A-Z')
STUDLY=$(echo "$SLUG" | awk '{print toupper(substr($0,1,1)) substr($0,2)}')

echo
echo "  $FROM_SLUG   -> $SLUG"
echo "  $FROM_UPPER   -> $UPPER"
echo "  $FROM_STUDLY   -> $STUDLY"
echo "  ports     -> $PORT_BASE $((PORT_BASE+1)) $((PORT_BASE+2)) $((PORT_BASE+3))"
echo

# macOS ships bash 3.2, which has no mapfile (bash 4.0+). A read loop is the
# portable equivalent and costs nothing here.
collect_files() {
  FILES=()
  local line
  if [[ $IN_GIT -eq 1 ]]; then
    while IFS= read -r line; do FILES+=("$line"); done \
      < <(git ls-files | grep -v "^rename-project.sh$")
  else
    while IFS= read -r line; do FILES+=("$line"); done \
      < <(find . -type f \
        -not -path './.git/*' -not -path '*/node_modules/*' \
        -not -path './vendor/*' -not -path '*/build/*' -not -path '*/public/*' \
        | sed 's|^\./||' | grep -v '^rename-project.sh$')
  fi
}

# --- safety checks ------------------------------------------------------------

IN_GIT=0
if git rev-parse --is-inside-work-tree >/dev/null 2>&1; then
  IN_GIT=1
  if [[ -n "$(git status --porcelain)" ]]; then
    echo -e "${RED}Working tree is not clean.${NC}"
    echo "Commit or stash first. git diff is how you review what this script did."
    exit 1
  fi
fi

# Only gate the write. A dry run changes nothing, so it should never stop to
# ask, and it still needs to work in a non-interactive shell.
if [[ $APPLY -eq 1 ]] && [[ -d wp-content/uploads ]] && [[ -n "$(ls -A wp-content/uploads 2>/dev/null)" ]]; then
  echo -e "${YELLOW}wp-content/uploads is not empty. This looks like a site with content, not a fresh template.${NC}"
  echo -e "${YELLOW}Renaming a live site breaks the database. See the comment at the top of this script.${NC}"
  read -r -p "Type 'yes' to continue anyway: " confirm
  [[ "$confirm" == "yes" ]] || exit 1
fi

# --- collect files ------------------------------------------------------------

collect_files

MATCHED=()
for f in "${FILES[@]}"; do
  [[ -f "$f" ]] || continue
  if grep -qI -e "$FROM_SLUG" -e "$FROM_UPPER" -e "$FROM_STUDLY" "$f" 2>/dev/null; then
    MATCHED+=("$f")
  fi
done

# --- dry run ------------------------------------------------------------------

if [[ $APPLY -eq 0 ]]; then
  echo -e "${YELLOW}DRY RUN. Nothing will be changed. Re-run with --apply to write.${NC}"
  echo
  echo "Directories to rename:"
  echo "  wp-content/themes/${FROM_SLUG}-theme  -> wp-content/themes/${SLUG}-theme"
  echo "  wp-content/plugins/${FROM_SLUG}-core  -> wp-content/plugins/${SLUG}-core"
  echo "  wp-content/plugins/${FROM_SLUG}-core/${FROM_SLUG}-core.php -> ${SLUG}-core.php"
  echo
  echo "Files containing at least one match: ${#MATCHED[@]}"
  for f in "${MATCHED[@]}"; do
    n=$(grep -oI -e "$FROM_SLUG" -e "$FROM_UPPER" -e "$FROM_STUDLY" "$f" | wc -l | tr -d ' ')
    printf "  %4s  %s\n" "$n" "$f"
  done
  echo
  echo ".env would be written with ports $PORT_BASE $((PORT_BASE+1)) $((PORT_BASE+2)) $((PORT_BASE+3))"
  exit 0
fi

# --- apply --------------------------------------------------------------------

MV="mv"
[[ $IN_GIT -eq 1 ]] && MV="git mv"

$MV "wp-content/themes/${FROM_SLUG}-theme"  "wp-content/themes/${SLUG}-theme"
$MV "wp-content/plugins/${FROM_SLUG}-core"  "wp-content/plugins/${SLUG}-core"
$MV "wp-content/plugins/${SLUG}-core/${FROM_SLUG}-core.php" \
    "wp-content/plugins/${SLUG}-core/${SLUG}-core.php"

# Paths in the matched list moved with the directories, so recollect.
collect_files

CHANGED=0
for f in "${FILES[@]}"; do
  [[ -f "$f" ]] || continue
  grep -qI -e "$FROM_SLUG" -e "$FROM_UPPER" -e "$FROM_STUDLY" "$f" 2>/dev/null || continue
  # Longest and most specific first is not needed here: the three forms differ
  # only by case and cannot overlap.
  sed -i.bak \
    -e "s/${FROM_SLUG}/${SLUG}/g" \
    -e "s/${FROM_UPPER}/${UPPER}/g" \
    -e "s/${FROM_STUDLY}/${STUDLY}/g" \
    "$f"
  rm -f "${f}.bak"
  CHANGED=$((CHANGED+1))
done

# --- .env ---------------------------------------------------------------------

sed \
  -e "s/^PROJECT_NAME=.*/PROJECT_NAME=${SLUG}/" \
  -e "s/^WORDPRESS_PORT=.*/WORDPRESS_PORT=${PORT_BASE}/" \
  -e "s/^MYSQL_PORT=.*/MYSQL_PORT=$((PORT_BASE+1))/" \
  -e "s/^PHPMYADMIN_PORT=.*/PHPMYADMIN_PORT=$((PORT_BASE+2))/" \
  -e "s/^MAILPIT_PORT=.*/MAILPIT_PORT=$((PORT_BASE+3))/" \
  .env.example > .env

echo -e "${GREEN}Renamed ${CHANGED} files.${NC}"
echo -e "${GREEN}.env written. WordPress will be on http://localhost:${PORT_BASE}${NC}"

# --- composer lock ------------------------------------------------------------

# The rename rewrites composer.json's "name", which changes the hash composer
# stores in composer.lock, so every later `composer install` warns that the lock
# is out of date. --lock rewrites only that hash and the lock's metadata: it does
# not resolve or move a single package version. --no-scripts because
# post-update-cmd installs git hooks and strips default themes, neither of which
# belongs in a rename.
if command -v composer >/dev/null 2>&1; then
  if composer update --lock --no-interaction --no-scripts >/dev/null 2>&1; then
    echo -e "${GREEN}composer.lock hash refreshed.${NC}"
  else
    echo -e "${YELLOW}Could not refresh composer.lock. Run 'composer update --lock' by hand.${NC}"
  fi
else
  echo -e "${YELLOW}composer not found. Run 'composer update --lock' once it is installed.${NC}"
fi

if [[ $RESET_GIT -eq 1 ]]; then
  rm -rf .git
  git init -q
  echo -e "${GREEN}Fresh git repo initialised.${NC}"
fi

rm -f "$0"

cat <<NEXT

Next:
  1. Replace wp-content/themes/${SLUG}-theme/theme.json with this project's design.
  2. Add the six woff2 files listed in wp-content/themes/${SLUG}-theme/assets/fonts/README.md
  3. Fill in the DEPLOY_ values in .env
  4. composer install && npm install
  5. ./start.sh
  6. npm install && npm run build   (in the theme, then the plugin)

NEXT
