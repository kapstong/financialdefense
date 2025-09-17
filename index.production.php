<?php
/**
 * ATIERA Finance Suite - Production Entry Point
 */

// Load security configuration first
require_once 'includes/security.php';

// Load environment
require_once 'includes/env.php';

// Check if .env file exists
if (!file_exists('.env')) {
    die('Production configuration missing. Please create .env file from production.env.example');
}

// Check if JWT secret is configured
if (getenv('JWT_SECRET') === 'CHANGE_THIS_TO_A_VERY_LONG_RANDOM_STRING_AT_LEAST_64_CHARACTERS_LONG') {
    die('JWT secret not configured. Please update .env file with secure values.');
}

// Check if database password is configured
if (getenv('DB_PASS') === 'CHANGE_THIS_STRONG_PASSWORD') {
    die('Database password not configured. Please update .env file with secure values.');
}

// Load the main application
require_once 'index.php';