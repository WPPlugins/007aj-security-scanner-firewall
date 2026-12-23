=== 007AJ Security Scanner & Firewall ===
Contributors: ebiz212
Tags: security, firewall, login lockout, malware scanner, hardening
Requires at least: 6.3
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Essential self-hosted WordPress security: Security Score, login lockout & honeypot, firewall rules, core integrity & basic malware scan, headers, and activity log.

== Description ==

007AJ Security Scanner & Firewall is a lightweight, self-hosted security plugin that keeps your site protected with no accounts, no pop-ups, and no tracking.

Every protection stays completely free and usable forever.

= What Is Included (Free) =

* **Security Score (0–100)**: instant dashboard overview checking firewall, login lockout, honeypot, XML-RPC, headers, file editor, HTTPS, and PHP version.
* **Login Brute-Force Lockout**: blocks IPs after repeated failed logins (form, XML-RPC, and application passwords) with optional email alert and Dashboard unlock.
* **Login Honeypot Field**: optional hidden CSS trap field that stops automated login bots.
* **Essential Firewall**: blocks common SQL injection, XSS, and path traversal probes, disables XML-RPC, and rate-limits wp-login.php. Includes emergency bypass constant `AJSEC_DISABLE_WAF`.
* **Core Integrity Scanner**: compares WordPress core files against official WordPress.org checksums to detect modified, missing, or unknown files.
* **Basic Malware & Uploads PHP Scanner**: detects executable PHP inside `/wp-content/uploads/`, high-confidence webshell/`eval(base64_decode)` signatures in your active theme and mu-plugins, and recently created administrator accounts. Reports checked and failed counts honestly (never treats a failed scan as clean).
* **Hardening & Basic Security Headers**: disable file editor, block username enumeration, hide WP version tag, disable application passwords, and send `X-Content-Type-Options`, `X-Frame-Options`, and `Referrer-Policy`.
* **Activity Log**: multibyte-safe log of logins, lockouts, firewall blocks, and scans, with privacy exporter & eraser support.

= Free vs Full Suite =

Need built-in **TOTP Two-Factor Authentication (2FA)** with QR code & backup codes, **Custom Login URL (hide wp-login.php)**, **deep resumable malware & database scanning**, **file change monitoring & repair/quarantine**, **WAF Monitor mode & PHP object injection rules**, **progressive lockout & Cloudflare Turnstile**, **Password Policy & Active Session Manager**, **full HSTS/CSP headers + Apache/Nginx rules**, **live traffic**, **CSV/JSON audit log exports**, or **Slack/Discord/webhook alerts**?

Explore the standalone paid suite here: [007AJ Security Scanner & Firewall Suite](https://007aj.dev/downloads/007aj-security-scanner-firewall-suite/)

If both plugins are installed, this free plugin pauses itself automatically so there are no conflicts.

= External Services =

* **WordPress.org Checksums API** (`https://api.wordpress.org/core/checksums/1.0/`): contacted only when you manually run the Core Integrity Scanner. Only your WordPress version and locale are sent. No visitor or personal data is sent.

= Privacy & Data Removal =

This plugin does not send personal data to 007AJ or any third-party analytics service. WordPress Personal Data Exporter and Eraser hooks are registered for activity log entries. Deactivating keeps your settings; deleting the plugin removes all data only if you enable the opt-in removal checkbox under Settings.

== Installation ==

1. Install **007AJ Security Scanner & Firewall** from **Plugins > Add New** and activate it.
2. Open **007AJ Security > Settings** to turn on login lockout, honeypot, firewall, hardening, and basic headers.
3. Run your first **Integrity Scan** and **Basic Malware Scan** from the **007AJ Security** menu.

== Frequently Asked Questions ==

= Does this plugin require a paid plan or account? =
No. All features in this plugin are completely free and work locally on your WordPress site.

= How do I bypass the firewall if locked out? =
Add `define( 'AJSEC_DISABLE_WAF', true );` temporarily to `wp-config.php`.

= Where can I upgrade to the Full Suite? =
You can compare Free vs Full inside **007AJ Security > Full Version** or visit [007aj.dev](https://007aj.dev/downloads/007aj-security-scanner-firewall-suite/).

== Changelog ==

= 1.0.0 =
* Major free release upgrading smoothly from v0.1.5.
* Added Security Score (0–100) dashboard overview with grade ring.
* Added Basic Malware & Uploads PHP Scanner (uploads PHP files, webshell/eval signatures, recently created admin accounts) with honest checked/failed status handling.
* Added optional hidden Login Honeypot field and basic HTTP security headers (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`).
* Added `AJSEC_DISABLE_WAF` emergency recovery constant.
* Added WordPress.org-compliant **Full Version** comparison screen inside the plugin menu linking to `007aj.dev`, and removed the dashboard upgrade notice banner.
* Upgraded responsive admin CSS for clean mobile (390px) and desktop (1280px) display.

= 0.1.5 =
* Change: the "Upgrade to Pro" links now open the 007AJ Security Scanner & Firewall Suite product page on 007aj.dev.
* New: a small plain "Get the free 007AJ Starter Pack" link at the bottom of the plugin's Settings screen (opens only when you click it). No notice, no pop-up.

= 0.1.4 =
* Plugin row link renamed to "Upgrade to Pro"; Dashboard notice now offers an "Upgrade to Pro" link to the 007AJ Security Scanner & Firewall Suite product page.
* Updated product page URL.

= 0.1.3 =
* Removed "Tested up to" from the plugin header so it lives only in readme (wordpress.org requirement).

= 0.1.2 =
* Fix: multibyte-safe activity log truncation so non-ASCII usernames/paths are not silently dropped on MySQL/MariaDB.

= 0.1.1 =
* Login lockout, firewall (lite), integrity scan, hardening switches, activity log, privacy hooks.

= 0.1.0 =
* Initial scaffold.
