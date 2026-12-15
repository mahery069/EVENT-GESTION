#!/usr/bin/env bash
set -euo pipefail

BASE_URL="${BASE_URL:-http://localhost:8000/api/v2/events}"
OUTPUT_DIR="${OUTPUT_DIR:-/tmp/v2_events}"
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
  if [[ -s "$OUTPUT_DIR/$name.json" ]]; then
    php -r 'echo json_encode(json_decode(file_get_contents($argv[1]), true), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), PHP_EOL;' "$OUTPUT_DIR/$name.json"
  else
    printf '(corps vide)\n'
  fi

  if [[ "$status" != "$expected_status" ]]; then
    printf 'Statut attendu: %s (réponse dans %s/%s.json)\n' "$expected_status" "$OUTPUT_DIR" "$name" >&2
    return 1
  fi
}

assert_json() {
  local file="$1"
  local assertion="$2"
  php -r "$assertion" "$file"
}

printf 'Réponses enregistrées dans %s\n' "$OUTPUT_DIR"

request list 200 GET "$BASE_URL"
assert_json "$OUTPUT_DIR/list.json" '
$d = json_decode(file_get_contents($argv[1]), true);
if (!isset($d["data"], $d["meta"]["page"], $d["meta"]["limite"], $d["meta"]["total"])) { fwrite(STDERR, "Enveloppe data/meta invalide\n"); exit(1); }
'

request pagination 200 GET "$BASE_URL?page=1&limite=2"
assert_json "$OUTPUT_DIR/pagination.json" '
$d = json_decode(file_get_contents($argv[1]), true);
if (count($d["data"] ?? []) > 2 || ($d["meta"]["limite"] ?? null) !== 2 || ($d["meta"]["page"] ?? null) !== 1) { fwrite(STDERR, "Pagination invalide\n"); exit(1); }
'

request pagination-page-2 200 GET "$BASE_URL?page=2&limite=2"
assert_json "$OUTPUT_DIR/pagination-page-2.json" '
$d = json_decode(file_get_contents($argv[1]), true);
if (count($d["data"] ?? []) !== 2 || ($d["meta"]["limite"] ?? null) !== 2 || ($d["meta"]["page"] ?? null) !== 2) { fwrite(STDERR, "Décalage de page invalide\n"); exit(1); }
'

request filter-status 200 GET "$BASE_URL?statut=publie"
assert_json "$OUTPUT_DIR/filter-status.json" '
$d = json_decode(file_get_contents($argv[1]), true);
foreach ($d["data"] ?? [] as $event) { if (($event["statut"] ?? null) !== "publie") { fwrite(STDERR, "Filtre statut ignoré\n"); exit(1); } }
'

request filter-category 200 GET "$BASE_URL?categorie=1"
assert_json "$OUTPUT_DIR/filter-category.json" '
$d = json_decode(file_get_contents($argv[1]), true);
foreach ($d["data"] ?? [] as $event) { if (($event["category_id"] ?? null) !== 1) { fwrite(STDERR, "Filtre catégorie ignoré\n"); exit(1); } }
'

request detail 200 GET "$BASE_URL/1"
assert_json "$OUTPUT_DIR/detail.json" '
$d = json_decode(file_get_contents($argv[1]), true);
if (!isset($d["date_evenement"]) || isset($d["date_debut"]) || !is_array($d["prix"] ?? null) || ($d["prix"]["devise"] ?? null) !== "MGA") { fwrite(STDERR, "Présentation v2 invalide\n"); exit(1); }
'

request not-found 404 GET "$BASE_URL/99999"
assert_json "$OUTPUT_DIR/not-found.json" '
$d = json_decode(file_get_contents($argv[1]), true);
if (($d["erreur"]["code"] ?? null) !== "NOT_FOUND") { fwrite(STDERR, "Erreur 404 v2 invalide\n"); exit(1); }
'

create_payload='{"titre":"Test V2","date_evenement":"2027-06-01 10:00","lieu":"Test V2 lieu","capacite":50,"prix":{"valeur":1000,"devise":"MGA"},"statut":"brouillon","category_id":1}'
request create 201 POST "$BASE_URL" \
  -H 'Content-Type: application/json' --data-binary "$create_payload"
assert_json "$OUTPUT_DIR/create.json" '
$d = json_decode(file_get_contents($argv[1]), true);
if (!isset($d["date_evenement"]) || isset($d["date_debut"]) || ($d["prix"]["valeur"] ?? null) !== 1000 || ($d["prix"]["devise"] ?? null) !== "MGA") { fwrite(STDERR, "Création v2 invalide\n"); exit(1); }
'
created_id=$(php -r '$d = json_decode(file_get_contents($argv[1]), true); echo $d["id"] ?? "";' "$OUTPUT_DIR/create.json")
if [[ ! "$created_id" =~ ^[0-9]+$ ]]; then
  printf 'Impossible de récupérer l’ID de l’événement créé.\n' >&2
  exit 1
fi

update_payload='{"titre":"Test V2 modifié","date_evenement":"2027-06-01 10:00","lieu":"Test V2 lieu modifié","capacite":50,"prix":{"valeur":1500,"devise":"MGA"},"statut":"publie","category_id":1}'
request update 200 PUT "$BASE_URL/$created_id" \
  -H 'Content-Type: application/json' --data-binary "$update_payload"
assert_json "$OUTPUT_DIR/update.json" '
$d = json_decode(file_get_contents($argv[1]), true);
if (($d["titre"] ?? null) !== "Test V2 modifié" || ($d["prix"]["valeur"] ?? null) !== 1500) { fwrite(STDERR, "Modification v2 invalide\n"); exit(1); }
'

invalid_payload='{"titre":"","date_evenement":"2020-01-01 10:00","lieu":"Test lieu","capacite":0,"prix":{"valeur":-1,"devise":"USD"},"category_id":999}'
request validation 400 POST "$BASE_URL" \
  -H 'Content-Type: application/json' --data-binary "$invalid_payload"
assert_json "$OUTPUT_DIR/validation.json" '
$d = json_decode(file_get_contents($argv[1]), true);
$fields = $d["erreur"]["champs"] ?? [];
foreach (["titre", "date_evenement", "capacite", "prix.valeur", "prix.devise", "category_id"] as $field) { if (!isset($fields[$field])) { fwrite(STDERR, "Erreur de validation absente: $field\n"); exit(1); } }
if (($d["erreur"]["code"] ?? null) !== "VALIDATION") { fwrite(STDERR, "Code de validation v2 invalide\n"); exit(1); }
'

request delete 204 DELETE "$BASE_URL/$created_id"
request deleted-not-found 404 GET "$BASE_URL/$created_id"

printf '\nTests v2 terminés; réponses et codes HTTP sauvegardés dans %s\n' "$OUTPUT_DIR"
