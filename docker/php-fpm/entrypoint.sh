#!/bin/sh

# Wait for the application files to be mounted
if [ -d "/var/www/html/storage" ]; then
    # Set proper permissions for Laravel/Lumen storage directories
    chmod -R 755 /var/www/html/storage
    chmod -R 755 /var/www/html/bootstrap/cache
    
    # Ensure www-data owns the directories
    chown -R www-data:www-data /var/www/html/storage
    chown -R www-data:www-data /var/www/html/bootstrap/cache
fi

# Execute the original command
exec "$@"
