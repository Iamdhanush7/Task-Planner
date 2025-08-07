#!/bin/bash
croncmd="php -f $(pwd)/cron.php"
cronjob="0 * * * * $croncmd"

# Check if already exists
( crontab -l | grep -v -F "$croncmd" ; echo "$cronjob" ) | crontab -
echo "✅ CRON set to send reminders every hour."
