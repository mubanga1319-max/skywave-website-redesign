#!/usr/bin/env bash
# Skywave site checks. Usage: tools/check.sh [syntax|routes|links|leftovers|privacy|screens <dir>|report <file> [screens-dir]]
# No argument runs everything. Exit code is non-zero if any check fails.
cd "$(dirname "$0")/.." || exit 2
ROOT=$PWD
PORT=${PORT:-8099}
BASE="http://127.0.0.1:$PORT"
TMP=$(mktemp -d)
SERVER_PID=
FAILED=0
FAILFLAG="$(mktemp -u)"
RESULTS="$TMP/results.md"   # one pass/fail line per check
DETAILS="$TMP/details.md"
: > "$RESULTS"; : > "$DETAILS"

cleanup() { [ -n "$SERVER_PID" ] && kill "$SERVER_PID" 2>/dev/null; rm -rf "$TMP" "$FAILFLAG"; }
trap cleanup EXIT

start_server() {
  [ -n "$SERVER_PID" ] && return
  php -S "127.0.0.1:$PORT" router.php >"$TMP/server.log" 2>&1 &
  SERVER_PID=$!
  for _ in $(seq 1 50); do
    curl -s -o /dev/null "$BASE/" && return
    sleep 0.1
  done
  echo "server did not start" >&2; exit 2
}

status() { curl -s -o /dev/null -m 20 -w '%{http_code}' "$BASE$1"; }

# record <name> <PASS|FAIL|INFO|SKIP> <summary> ; details come on stdin
record() {
  local name=$1 res=$2 sum=$3 body
  body=$(cat)
  echo "- **$res** $name: $sum" >> "$RESULTS"
  { echo "### $name ($res)"; echo; echo "$sum"; echo
    if [ -n "$body" ]; then echo '```'; echo "$body"; echo '```'; echo; fi; } >> "$DETAILS"
  echo "[$res] $name: $sum"
  [ -n "$body" ] && echo "$body" | sed 's/^/    /'
  [ "$res" = FAIL ] && touch "$FAILFLAG"
  return 0
}

site_files() {
  find . -type f -name '*.php' -not -path './tools/*' -not -path './graphify-out/*' -not -path './.git/*' -not -path './.claude/*' -not -path './.playwright-mcp/*' | sort
}

pages_200() {  # paths from routes.txt expecting 200, without fragments
  grep -vE '^\s*(#|$)' tools/routes.txt | awk '$2==200{sub(/#.*/,"",$1);print $1}' | sort -u
}

check_syntax() {
  local n=0 bad="" out
  while read -r f; do
    n=$((n+1))
    out=$(php -l "$f" 2>&1) || bad+="$out"$'\n'
  done < <(site_files)
  if [ -z "$bad" ]; then echo -n | record syntax PASS "$n PHP files, no syntax errors"
  else echo -n "$bad" | record syntax FAIL "syntax errors in $n files checked"; fi
}

check_routes() {
  start_server
  local n=0 bad=""
  while read -r path exp; do
    [[ -z "$path" || "$path" == \#* ]] && continue
    n=$((n+1))
    got=$(status "${path}")
    [ "$got" = "$exp" ] || bad+="$path expected $exp got $got"$'\n'
  done < tools/routes.txt
  if [ -z "$bad" ]; then echo -n | record routes PASS "$n routes return the expected status"
  else echo -n "$bad" | record routes FAIL "$n routes checked, mismatches below"; fi
}

check_links() {
  start_server
  local pages=0 urls="$TMP/urls.txt"; : > "$urls"
  while read -r p; do
    pages=$((pages+1))
    dir=${p%/*}; [ "${p: -1}" = "/" ] && dir=${p%/}
    curl -s -m 20 "$BASE$p" | grep -oiE '(href|src)="[^"]*"' | sed -E 's/^[^=]*="//; s/"$//' | while IFS= read -r u; do
      case "$u" in
        ''|\#*|http:*|https:*|//*|mailto:*|tel:*|javascript:*|data:*|sms:*|whatsapp:*) continue;;
        '<?'*|*'<?'*) continue;;
      esac
      u=${u%%#*}; u=${u%%\?*}; u=${u// /%20}; [ -z "$u" ] && continue
      case "$u" in /*) ;; *) u="$dir/$u";; esac
      # collapse ../ and ./
      u=$(echo "$u" | awk -F/ '{n=0;for(i=1;i<=NF;i++){if($i==".."){if(n>1)n--}else if($i!="."&&!($i==""&&i>1&&i<NF)){a[++n]=$i}}s="";for(i=1;i<=n;i++)s=s (i>1?"/":"") a[i];print s}')
      [ "${u:0:1}" = "/" ] || u="/$u"
      echo "$u $p"
    done >> "$urls"
  done < <(pages_200)
  local uniq=0 bad=""
  while read -r u; do
    uniq=$((uniq+1))
    got=$(status "$u")
    if [ "$got" = 404 ] || [ "$got" = 500 ] || [ "$got" = 000 ]; then
      from=$(awk -v u="$u" '$1==u{print $2}' "$urls" | sort -u | paste -sd, -)
      bad+="$got $u (on: $from)"$'\n'
    fi
  done < <(awk '{print $1}' "$urls" | sort -u)
  if [ -z "$bad" ]; then echo -n | record links PASS "$uniq internal URLs from $pages pages, none broken"
  else echo -n "$bad" | record links FAIL "$uniq internal URLs from $pages pages; broken ones below"; fi
}

check_leftovers() {
  local hits
  hits=$(grep -rnE 'skywave\.com|skywavetech\.cloud/shop' . --include='*.php' --include='*.html' --include='*.js' --include='*.css' --include='*.xml' --include='*.json' --include='*.txt' \
    --exclude-dir=tools --exclude-dir=docs --exclude-dir=graphify-out --exclude-dir=.git --exclude-dir=.claude --exclude-dir=.playwright-mcp --exclude-dir=deploy 2>/dev/null | cut -c1-200)
  if [ -z "$hits" ]; then echo -n | record leftovers PASS "no old-domain leftovers"
  elif [ -e tools/strict-leftovers ]; then echo "$hits" | record leftovers FAIL "$(echo "$hits" | wc -l) leftovers (strict mode)"
  else echo "$hits" | record leftovers INFO "$(echo "$hits" | wc -l) leftovers found (not failing until tools/strict-leftovers exists)"; fi
}

check_privacy() {
  start_server
  local bad="" body n=0
  body=$(curl -s -m 20 "$BASE/privacy-policy"); code=$(status /privacy-policy)
  [ "$code" = 200 ] || bad+="/privacy-policy returned $code"$'\n'
  echo "$body" | grep -q 'id="data-deletion"' || bad+="/privacy-policy has no id=\"data-deletion\""$'\n'
  while read -r p; do
    case "$p" in /malawi*) continue;; esac   # the Malawi site is separate and has its own footer
    n=$((n+1))
    curl -s -m 20 "$BASE$p" | grep -qiE 'href="[^"]*privacy-policy' || bad+="$p has no link to privacy-policy"$'\n'
  done < <(pages_200)
  if [ -z "$bad" ]; then echo -n | record privacy PASS "privacy policy OK; $n pages link to it"
  else echo -n "$bad" | record privacy FAIL "privacy problems"; fi
}

check_screens() {
  local dir=${1:-} out
  if [ -z "$dir" ]; then echo "usage: tools/check.sh screens <dir>" >&2; return 2; fi
  local chrome=""
  for c in google-chrome chromium chromium-browser; do command -v "$c" >/dev/null && { chrome=$c; break; }; done
  if [ -z "$chrome" ]; then echo -n | record screens SKIP "no google-chrome, chromium or chromium-browser found"; return; fi
  start_server
  mkdir -p "$dir"; local n=0 bad=""
  while read -r p; do
    name=$(echo "${p#/}" | tr '/' '_'); [ -z "$name" ] && name=home
    for w in 1280 390; do
      h=900; [ $w = 390 ] && h=844
      out="$dir/$name-$w.png"
      timeout 40 "$chrome" --headless=new --no-sandbox --disable-gpu --hide-scrollbars \
        --user-data-dir="$TMP/chrome-$name-$w" --window-size=$w,$h --virtual-time-budget=6000 \
        --screenshot="$out" "$BASE$p" >/dev/null 2>&1
      if [ -s "$out" ]; then n=$((n+1)); else bad+="no screenshot: $p at $w"$'\n'; fi
    done
  done < <(pages_200)
  if [ -z "$bad" ]; then echo -n | record screens PASS "$n screenshots in $dir ($chrome)"
  else echo -n "$bad" | record screens FAIL "$n screenshots taken in $dir; some failed"; fi
}

write_report() {
  local out=$1
  mkdir -p "$(dirname "$out")"
  { echo "# Check report"; echo
    echo "Generated $(date -u '+%Y-%m-%d %H:%M UTC') at commit $(git rev-parse --short HEAD 2>/dev/null)."; echo
    echo "## Summary"; echo; cat "$RESULTS"; echo
    echo "## Details"; echo; cat "$DETAILS"; } > "$out"
  echo "report written to $out"
}

what=${1:-all}
case "$what" in
  syntax) check_syntax;;
  routes) check_routes;;
  links) check_links;;
  leftovers) check_leftovers;;
  privacy) check_privacy;;
  screens) check_screens "${2:-}";;
  report) shift; out=${1:?usage: tools/check.sh report <file> [screens-dir]}
    check_syntax; check_routes; check_links; check_leftovers; check_privacy
    check_screens "${2:-$(dirname "$out")/screens}"; write_report "$out";;
  all) check_syntax; check_routes; check_links; check_leftovers; check_privacy
    check_screens "${SCREENS_DIR:-$TMP/screens}";;
  *) echo "unknown check: $what" >&2; exit 2;;
esac
[ ! -e "$FAILFLAG" ] && echo "RESULT: all checks passed" || echo "RESULT: FAILED"
[ ! -e "$FAILFLAG" ]; exit $?
