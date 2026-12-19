#!/bin/sh
# Container entrypoint: create the demo accounts (idempotent), then run the given command.
set -e

php /var/www/app/bin/seed-users.php

exec "$@"
