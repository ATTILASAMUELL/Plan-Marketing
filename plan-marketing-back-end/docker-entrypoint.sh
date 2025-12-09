#!/bin/sh

echo "Iniciando aplicação Laravel..."

if [ ! -f .env ]; then
  if [ -f .env.example ]; then
    cp .env.example .env
  else
    echo "Criando arquivo .env..."
    cat > .env <<EOF
APP_NAME=PlanMarketing
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost
LOG_CHANNEL=stack
LOG_LEVEL=debug
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=plan_marketing
DB_USERNAME=root
DB_PASSWORD=root
BROADCAST_DRIVER=log
CACHE_DRIVER=redis
REDIS_HOST=redis
REDIS_PORT=6379
REDIS_PASSWORD=null
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=redis
SESSION_LIFETIME=120
EOF
  fi
fi

if [ ! -d vendor ] || [ ! -f vendor/autoload.php ]; then
  echo "Instalando dependências do Composer..."
  composer install --no-interaction --prefer-dist --optimize-autoloader
fi

if ! grep -q "APP_KEY=base64:" .env; then
  echo "Gerando chave da aplicação..."
  php artisan key:generate --force
fi

run_migrations() {
  echo "Aguardando MySQL estar pronto para migrations..."
  MAX_ATTEMPTS=30
  ATTEMPT=0
  
  while [ $ATTEMPT -lt $MAX_ATTEMPTS ]; do
    if php -r "
      try {
        \$pdo = new PDO('mysql:host=mysql;port=3306', 'root', 'root');
        \$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        exit(0);
      } catch (Exception \$e) {
        exit(1);
      }
    " > /dev/null 2>&1; then
      echo "MySQL está pronto! Executando migrations..."
      php artisan migrate --force && echo "Migrations executadas com sucesso!" || echo "Aviso: Falha ao executar migrations."
      return 0
    fi
    ATTEMPT=$((ATTEMPT + 1))
    sleep 2
  done
  echo "Aviso: Timeout aguardando MySQL. Migrations serão executadas na próxima inicialização."
}

run_migrations &

echo "Otimizando aplicação..."
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

echo "Iniciando PHP-FPM..."

exec php-fpm

