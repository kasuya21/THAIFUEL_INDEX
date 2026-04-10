#!/bin/bash

# Thai Oil Price Tracker - Local Setup Script

echo "🚀 Thai Oil Price Tracker - Local Setup"
echo "========================================"

# Check PHP version
echo "✓ Checking PHP version..."
php -v | head -n 1

# Check Node version
echo "✓ Checking Node version..."
node -v

# Install PHP dependencies
echo "✓ Installing PHP dependencies..."
composer install

# Copy .env file
if [ ! -f .env ]; then
    echo "✓ Creating .env file..."
    cp .env.example .env
else
    echo "⚠ .env file already exists, skipping..."
fi

# Generate app key
echo "✓ Generating app key..."
php artisan key:generate

# Create database
echo "✓ Setting up database..."
php artisan migrate --force

# Seed database
echo "✓ Seeding database..."
php artisan db:seed

# Install Node dependencies
echo "✓ Installing Node dependencies..."
npm install

# Build frontend
echo "✓ Building frontend assets..."
npm run build

# Create storage directories
echo "✓ Creating storage directories..."
mkdir -p storage/logs
mkdir -p storage/app/public
chmod -R 775 storage bootstrap/cache

# Create admin user
echo "✓ Creating admin user..."
php artisan tinker << 'EOF'
$user = new App\Models\User();
$user->username = 'admin';
$user->email = 'admin@example.com';
$user->password = bcrypt('password');
$user->role = 'admin';
$user->save();
echo "Admin user created: admin / password\n";
exit;
EOF

echo ""
echo "✅ Setup Complete!"
echo ""
echo "📝 Next steps:"
echo "1. Start Redis: redis-server"
echo "2. Start Laravel: php artisan serve"
echo "3. Start Queue: php artisan queue:work"
echo "4. Start Scheduler: while true; do php artisan schedule:run; sleep 60; done"
echo "5. Start Frontend: npm run dev"
echo ""
echo "🌐 Access the app at: http://localhost:8000"
echo "🔐 Admin login: admin / password"
echo ""
