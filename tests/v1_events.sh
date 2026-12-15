#!/usr/bin/env bash
set -euo pipefail

BASE_URL="${BASE_URL:-http://localhost:8000/api/v1/events}"
OUTPUT_DIR="${OUTPUT_DIR:-/tmp/v1_events}"
mkdir -p "$OUTPUT_DIR"

request() {
  local name="$1"
  local expected_status="$2"
  local method="$3"
  local url="$4"
  shift 4

  local status
  status=$(curl -sS -o "$OUTPUT_DIR/$name.json" -w '%{http_code}' -X "$method" "$url" "$@")
  printf '%s\n' "$status" > "$OUTPUT_DIR/$name.status"
  printf '=== %s: HTTP %s ===\n' "$name" "$status"
  printf '%s\n' "$(<"$OUTPUT_DIR/$name.json")"

  if [[ "$status" != "$expected_status" ]]; then
    printf 'Statut attendu: %s (réponse dans %s/%s.json)\n' "$expected_status" "$OUTPUT_DIR" "$name" >&2
    return 1
  fi
}

printf 'Réponses enregistrées dans %s\n' "$OUTPUT_DIR"

request list 200 GET "$BASE_URL"
request detail 200 GET "$BASE_URL/1"
request not-found 404 GET "$BASE_URL/99999"

create_payload='{"titre":"Test Regression","date_debut":"2027-05-01 10:00","lieu":"Test lieu","capacite":50,"prix":1000,"statut":"brouillon","category_id":1}'
request create 201 POST "$BASE_URL" \
  -H 'Content-Type: application/json' --data-binary "$create_payload"

create_json=$(<"$OUTPUT_DIR/create.json")
if [[ "$create_json" =~ \"id\":([0-9]+) ]]; then
  created_id="${BASH_REMATCH[1]}"
else
  printf 'Impossible de récupérer l’ID de l’événement créé.\n' >&2
  exit 1
fi

invalid_payload='{"titre":"","date_debut":"2027-05-01 10:00","lieu":"Test lieu","capacite":50,"prix":1000,"category_id":1}'
request validation 400 POST "$BASE_URL" \
  -H 'Content-Type: application/json' --data-binary "$invalid_payload"
request delete 204 DELETE "$BASE_URL/$created_id"

printf '\nRéponses et codes HTTP sauvegardés dans %s/v1_*.{json,status}\n' "$OUTPUT_DIR"
