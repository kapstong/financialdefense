# Production Deployment Checklist

## Pre-Deployment
- [ ] Copy production.env.example to .env
- [ ] Update all .env values with secure production values
- [ ] Generate strong JWT_SECRET (64+ characters)
- [ ] Set strong database password
- [ ] Configure CORS_ALLOWED_ORIGINS
- [ ] Set up SSL/TLS certificate
- [ ] Configure database user with minimal privileges

## Security
- [ ] Remove all debug/test files
- [ ] Set DISABLE_DEBUG=true in .env
- [ ] Configure proper file permissions (644 for files, 755 for directories)
- [ ] Set up firewall rules
- [ ] Enable HTTPS enforcement
- [ ] Configure security headers

## Database
- [ ] Create production database
- [ ] Import schema.sql
- [ ] Set up database backups
- [ ] Configure database user permissions
- [ ] Test database connection

## Monitoring
- [ ] Set up error logging
- [ ] Configure log rotation
- [ ] Set up monitoring alerts
- [ ] Test all API endpoints
- [ ] Verify JWT authentication

## Post-Deployment
- [ ] Test all functionality
- [ ] Verify security headers
- [ ] Check error logs
- [ ] Monitor performance
- [ ] Set up automated backups

## Critical Security Notes
- NEVER use default passwords
- ALWAYS use HTTPS in production
- REGULARLY update dependencies
- MONITOR logs for suspicious activity
- BACKUP data regularly