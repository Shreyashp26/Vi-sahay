# Vi-Sahay

A disaster alert and communication web app for NSS/NCC volunteers and the National Disaster Response Force (NDRF), written in PHP. Part of a 2023 student project, with a research paper: *Vi-Sahay: A Comprehensive Disaster Alert and Communication System* (VIVA TechNext, 2023).

## Setup

1. Install dependencies: `composer install` (installs the Twilio SDK into `vendor/`).
2. Create a MySQL database and put its details in `db.php` (it expects a database called `new_db` on localhost).
3. Set the Twilio settings as **environment variables** (never put them in the code):

   ```bash
   export TWILIO_ACCOUNT_SID=...
   export TWILIO_AUTH_TOKEN=...
   export TWILIO_FROM_NUMBER=+1...
   export TWILIO_TO_NUMBER=+49...   # who receives the alert
   ```

4. Serve the folder with PHP, for example `php -S localhost:8000`.

## Security note

Earlier versions of `send-sms.php` contained a Twilio account SID and auth token. They were removed from the code, but they remain in this repository's git history, so those credentials must be treated as exposed and have been (or must be) rotated in the Twilio console.
