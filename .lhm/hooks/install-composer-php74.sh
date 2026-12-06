#!/usr/bin/env bash
set -euo pipefail

exec /usr/bin/php7.4 /home/JasonInspire/bin/composer.phar install \
  --no-dev --prefer-dist --no-interaction --optimize-autoloader