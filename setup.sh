#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")" && pwd)"
cd "$ROOT"

echo "Importing QuizMaster database..."
mysql -u root < database/schema.sql
mysql -u root < database/seed.sql

echo "Database ready."
echo "Start the site with:"
echo "  php -S localhost:8080 router.php"
echo "Then open http://localhost:8080"
echo ""
echo "Demo logins:"
echo "  Admin:   admin@quizmaster.com / admin123"
echo "  Student: student@quizmaster.com / student123"
