<?php
/**
 * Environment Setup Script
 * Helps configure the .env file with proper values
 */

// Check if .env already exists
if (file_exists('.env')) {
    echo "⚠️  .env file already exists. This script will not overwrite it.\n";
    echo "If you want to reconfigure, please delete .env first.\n";
    exit(1);
}

// Copy from example
if (!file_exists('production.env.example')) {
    echo "❌ production.env.example not found!\n";
    exit(1);
}

copy('production.env.example', '.env');
echo "✅ Created .env file from production.env.example\n";

// Interactive setup
echo "\n🔧 ATIERA Finance Suite - Environment Setup\n";
echo "==========================================\n\n";

$config = [];

// Database configuration
echo "📊 Database Configuration\n";
echo "------------------------\n";
$config['DB_HOST'] = readline("Database Host [localhost]: ") ?: 'localhost';
$config['DB_PORT'] = readline("Database Port [3306]: ") ?: '3306';
$config['DB_NAME'] = readline("Database Name [financial_db]: ") ?: 'financial_db';
$config['DB_USER'] = readline("Database User [root]: ") ?: 'root';
$config['DB_PASS'] = readline("Database Password: ");

echo "\n🔐 Security Configuration\n";
echo "-------------------------\n";
$config['JWT_SECRET'] = readline("JWT Secret (32+ chars) [auto-generate]: ");
if (empty($config['JWT_SECRET'])) {
    $config['JWT_SECRET'] = bin2hex(random_bytes(32));
    echo "Generated JWT Secret: " . $config['JWT_SECRET'] . "\n";
}

$config['MFA_SECRET_KEY'] = readline("MFA Secret Key [auto-generate]: ");
if (empty($config['MFA_SECRET_KEY'])) {
    $config['MFA_SECRET_KEY'] = bin2hex(random_bytes(32));
    echo "Generated MFA Secret Key: " . $config['MFA_SECRET_KEY'] . "\n";
}

echo "\n🏢 Company Information\n";
echo "----------------------\n";
$config['BIR_TIN'] = readline("BIR TIN [000-000-000-000]: ") ?: '000-000-000-000';
$config['COMPANY_NAME'] = readline("Company Name [ATIERA Finance Suite]: ") ?: 'ATIERA Finance Suite';
$config['COMPANY_ADDRESS'] = readline("Company Address: ");
$config['COMPANY_EMAIL'] = readline("Company Email: ");

echo "\n📧 Email Configuration\n";
echo "----------------------\n";
$config['SMTP_HOST'] = readline("SMTP Host [smtp.gmail.com]: ") ?: 'smtp.gmail.com';
$config['SMTP_PORT'] = readline("SMTP Port [587]: ") ?: '587';
$config['SMTP_USER'] = readline("SMTP Username: ");
$config['SMTP_PASS'] = readline("SMTP Password: ");

echo "\n🌐 CORS Configuration\n";
echo "---------------------\n";
$config['ALLOWED_ORIGINS'] = readline("Allowed Origins (comma-separated) [http://localhost]: ") ?: 'http://localhost';

echo "\n⚙️  Application Settings\n";
echo "------------------------\n";
$config['APP_ENV'] = readline("Environment [production]: ") ?: 'production';
$config['DEBUG_MODE'] = readline("Debug Mode [false]: ") ?: 'false';

// Update .env file
$envContent = file_get_contents('.env');
foreach ($config as $key => $value) {
    $envContent = preg_replace("/^{$key}=.*/m", "{$key}={$value}", $envContent);
}

file_put_contents('.env', $envContent);

echo "\n✅ Environment configuration completed!\n";
echo "\n📋 Next Steps:\n";
echo "1. Import database schema: mysql -u {$config['DB_USER']} -p {$config['DB_NAME']} < database/schema.sql\n";
echo "2. Import account mappings: mysql -u {$config['DB_USER']} -p {$config['DB_NAME']} < database/account_mapping.sql\n";
echo "3. Run setup script: php setup_database.php\n";
echo "4. Start your web server\n";
echo "5. Access the application at your configured URL\n";

echo "\n🔒 Security Notes:\n";
echo "- Keep your .env file secure and never commit it to version control\n";
echo "- Change all default passwords and secrets in production\n";
echo "- Configure proper CORS origins for your domain\n";
echo "- Enable HTTPS in production\n";

echo "\n📚 Documentation:\n";
echo "- API Documentation: /api/v1/docs\n";
echo "- Integration Guides: /integration-guides/\n";
echo "- README.md for detailed setup instructions\n";

echo "\n🎉 Setup complete! Happy coding!\n";
?>
