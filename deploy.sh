#!/bin/bash

# DeraNexa Deployment Script
# This script handles the deployment process for the Laravel application

set -e  # Exit on any error

echo "🚀 Starting DeraNexa deployment..."

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Configuration
APP_DIR="/var/www/deranexa"
BACKUP_DIR="/var/backups/deranexa"
LOG_FILE="/var/log/deranexa-deploy.log"

# Functions
log() {
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] $1" | tee -a "$LOG_FILE"
}

error() {
    echo -e "${RED}ERROR: $1${NC}" | tee -a "$LOG_FILE"
    exit 1
}

success() {
    echo -e "${GREEN}✅ $1${NC}" | tee -a "$LOG_FILE"
}

warning() {
    echo -e "${YELLOW}⚠️  $1${NC}" | tee -a "$LOG_FILE"
}

# Pre-deployment checks
check_requirements() {
    log "Checking deployment requirements..."
    
    # Check if PHP is installed
    if ! command -v php &> /dev/null; then
        error "PHP is not installed or not in PATH"
    fi
    
    # Check PHP version (minimum 8.1)
    PHP_VERSION=$(php -r "echo PHP_VERSION;")
    if [[ "$(printf '%s\n' "8.1" "$PHP_VERSION" | sort -V | head -n1)" != "8.1" ]]; then
        error "PHP version 8.1 or higher is required. Current version: $PHP_VERSION"
    fi
    
    # Check if Composer is installed
    if ! command -v composer &> /dev/null; then
        error "Composer is not installed or not in PATH"
    fi
    
    # Check if Node.js is installed
    if ! command -v node &> /dev/null; then
        error "Node.js is not installed or not in PATH"
    fi
    
    # Check if npm is installed
    if ! command -v npm &> /dev/null; then
        error "npm is not installed or not in PATH"
    fi
    
    success "All requirements satisfied"
}

# Create backup
create_backup() {
    log "Creating backup..."
    
    BACKUP_NAME="deranexa-backup-$(date +%Y%m%d-%H%M%S)"
    mkdir -p "$BACKUP_DIR"
    
    if [ -d "$APP_DIR" ]; then
        tar -czf "$BACKUP_DIR/$BACKUP_NAME.tar.gz" -C "$APP_DIR" .
        success "Backup created: $BACKUP_DIR/$BACKUP_NAME.tar.gz"
    else
        warning "No existing application directory found, skipping backup"
    fi
}

# Install/Update dependencies
install_dependencies() {
    log "Installing PHP dependencies..."
    composer install --no-dev --optimize-autoloader --no-interaction
    
    log "Installing Node.js dependencies..."
    npm ci --production
    
    success "Dependencies installed"
}

# Build assets
build_assets() {
    log "Building frontend assets..."
    npm run build
    success "Assets built"
}

# Run database migrations
run_migrations() {
    log "Running database migrations..."
    php artisan migrate --force --no-interaction
    success "Database migrations completed"
}

# Optimize application
optimize_app() {
    log "Optimizing application..."
    
    # Clear all caches first
    php artisan cache:clear
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear
    
    # Optimize for production
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan optimize
    
    # Warm up application cache
    php artisan cache:warmup
    
    success "Application optimized"
}

# Set file permissions
set_permissions() {
    log "Setting file permissions..."
    
    # Set ownership
    chown -R www-data:www-data "$APP_DIR"
    
    # Set directory permissions
    find "$APP_DIR" -type d -exec chmod 755 {} \;
    
    # Set file permissions
    find "$APP_DIR" -type f -exec chmod 644 {} \;
    
    # Set executable permissions for artisan
    chmod +x "$APP_DIR/artisan"
    
    # Set writable permissions for storage and cache
    chmod -R 775 "$APP_DIR/storage"
    chmod -R 775 "$APP_DIR/bootstrap/cache"
    
    success "File permissions set"
}

# Restart services
restart_services() {
    log "Restarting services..."
    
    # Restart PHP-FPM
    if command -v php-fpm &> /dev/null; then
        systemctl restart php-fpm || service php-fpm restart
        success "PHP-FPM restarted"
    fi
    
    # Restart Nginx
    if command -v nginx &> /dev/null; then
        systemctl restart nginx || service nginx restart
        success "Nginx restarted"
    fi
    
    # Restart Apache (if using Apache)
    if command -v apache2 &> /dev/null; then
        systemctl restart apache2 || service apache2 restart
        success "Apache restarted"
    fi
    
    # Restart queue workers if supervisor is installed
    if command -v supervisorctl &> /dev/null; then
        supervisorctl restart laravel-workers:*
        success "Queue workers restarted"
    fi
}

# Health check
health_check() {
    log "Performing health check..."
    
    # Check if application responds
    HTTP_STATUS=$(curl -s -o /dev/null -w "%{http_code}" http://localhost)
    
    if [ "$HTTP_STATUS" -eq 200 ]; then
        success "Health check passed - Application is responding"
    else
        error "Health check failed - HTTP status: $HTTP_STATUS"
    fi
}

# Rollback function
rollback() {
    warning "Rolling back deployment..."
    
    LATEST_BACKUP=$(ls -t "$BACKUP_DIR"/*.tar.gz 2>/dev/null | head -n1)
    
    if [ -n "$LATEST_BACKUP" ]; then
        log "Restoring from backup: $LATEST_BACKUP"
        
        # Clear current application
        rm -rf "$APP_DIR"/*
        
        # Restore from backup
        tar -xzf "$LATEST_BACKUP" -C "$APP_DIR"
        
        # Restart services
        restart_services
        
        success "Rollback completed"
    else
        error "No backup found for rollback"
    fi
}

# Main deployment process
main() {
    log "Starting deployment process..."
    
    # Change to application directory
    cd "$APP_DIR" || error "Cannot access application directory: $APP_DIR"
    
    # Run deployment steps
    check_requirements
    create_backup
    
    # Trap errors and rollback if needed
    trap 'error "Deployment failed! Rolling back..."; rollback' ERR
    
    install_dependencies
    build_assets
    run_migrations
    optimize_app
    set_permissions
    restart_services
    health_check
    
    # Remove error trap
    trap - ERR
    
    success "🎉 Deployment completed successfully!"
    log "Deployment finished at $(date)"
    
    # Show deployment summary
    echo ""
    echo "📊 Deployment Summary:"
    echo "- Application directory: $APP_DIR"
    echo "- Backup created: $(ls -t "$BACKUP_DIR"/*.tar.gz 2>/dev/null | head -n1 || echo 'None')"
    echo "- Log file: $LOG_FILE"
    echo ""
}

# Handle command line arguments
case "${1:-deploy}" in
    "deploy")
        main
        ;;
    "rollback")
        rollback
        ;;
    "check")
        check_requirements
        ;;
    "backup")
        create_backup
        ;;
    "optimize")
        optimize_app
        ;;
    *)
        echo "Usage: $0 {deploy|rollback|check|backup|optimize}"
        echo ""
        echo "Commands:"
        echo "  deploy   - Full deployment process (default)"
        echo "  rollback - Rollback to previous version"
        echo "  check    - Check deployment requirements"
        echo "  backup   - Create backup only"
        echo "  optimize - Optimize application only"
        exit 1
        ;;
esac