#!/bin/bash
set -e

CLIENT_IP="${1:-127.0.0.1}"
CLIENT_PORT="${2:-8081}"
SERVER_IP="${3:-127.0.0.2}"
SERVER_PORT="${4:-8082}"

mkdir -p client/assets/css
cp public/assets/css/style.css client/assets/css/style.css
cp public/assets/js/main.js client/assets/js/main.js

cat > client/config.js << EOF
window.GYM_CLIENT_CONFIG = {
  serverUrl: 'http://${SERVER_IP}:${SERVER_PORT}',
  clientNodeLabel: 'Nodo 1 - Cliente (${CLIENT_IP}:${CLIENT_PORT})',
  serverNodeLabel: 'Nodo 2 - Servidor (${SERVER_IP}:${SERVER_PORT})'
};
EOF

echo "NODO 1 (CLIENTE):  http://${CLIENT_IP}:${CLIENT_PORT}"
echo "NODO 2 (SERVIDOR): http://${SERVER_IP}:${SERVER_PORT}"

export ALLOWED_CLIENT_ORIGIN="http://${CLIENT_IP}:${CLIENT_PORT}"

php -S "${SERVER_IP}:${SERVER_PORT}" -t public &
SERVER_PID=$!

php -S "${CLIENT_IP}:${CLIENT_PORT}" -t client &
CLIENT_PID=$!

trap "kill $SERVER_PID $CLIENT_PID 2>/dev/null || true" EXIT
wait
