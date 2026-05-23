# PHPMailer Setup

1. Download PHPMailer from: https://github.com/PHPMailer/PHPMailer/releases
2. Extract the `src` folder to: `vendor/PHPMailer/src/`
3. You should have these files:
   - vendor/PHPMailer/src/PHPMailer.php
   - vendor/PHPMailer/src/SMTP.php
   - vendor/PHPMailer/src/Exception.php
4. Edit `includes/mailer.php` with your Gmail SMTP credentials

**Without PHPMailer:** Emails are saved to `logs/email_log.txt` for demo/testing.
