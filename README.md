# Login Attack Tools
![Python](https://img.shields.io/badge/Python-3.8+-3776AB?logo=python&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4+-777BB3?logo=php&logoColor=white)
![Status](https://img.shields.io/badge/Use-For%20Education%20Only-orange)

An end-to-end mini lab for experimenting with HTTP login attacks. Spin up a vulnerable PHP target, intercept traffic with a simple proxy, and fire off automated password spraying or brute-force attempts with purpose-built Python scripts.

## Table of Contents
1. [Features](#features)
2. [Repository Map](#repository-map)
3. [Quickstart](#quickstart)
4. [Tooling Overview](#tooling-overview)
5. [Target Lab Setup](#target-lab-setup)
6. [Sample Attack Workflow](#sample-attack-workflow)
7. [Proxy Traffic Tweaks](#proxy-traffic-tweaks)
8. [Customization Ideas](#customization-ideas)
9. [Roadmap](#roadmap)
10. [Contributing & Support](#contributing--support)
11. [Legal](#legal)

## Features
- **Self-contained practice range** – PHP/MySQL login portal for reproducing password authentications end-to-end.
- **Multiple attack styles** – Interactive login tester, raw brute force, and safe(ish) password spraying with rate limiting.
- **Drop-in proxy** – Lightweight threaded proxy for observing or modifying traffic without Burp/ZAP.
- **Human-friendly wordlists** – Starter `users.txt` and `passwords.txt` to prove the workflow immediately.
- **Extensible foundation** – Pure Python scripts that are easy to refactor for new payloads, captchas, MFA bypass research, etc.

## Repository Map
```
Login-Attack-Tools
├── HTTP Brute/                # Offensive automation scripts & dictionaries
│   ├── login_attack.py        # Single credential tester (manual input)
│   ├── login_brute.py         # Full credential brute-force with wordlists
│   ├── login_spary.py         # Password spraying (rate limited)
│   ├── users.txt              # Sample usernames
│   └── passwords.txt          # Sample passwords
├── Proxy/
│   └── proxy.py               # Minimal threaded HTTP proxy (port 8080)
├── Target/                    # Vulnerable PHP web app (login / register)
│   ├── index.php
|   ├── login.php, 
|   ├── register.php
|   ├── home.php
|   ├── logout.php
|   ├── navbar.php   
└── README.md                  # You are here
```

## Quickstart
```bash
# 1) Clone & enter repo
git clone https://github.com/<you>/Login-Attack-Tools.git
cd Login-Attack-Tools

# 2) Python environment
python3 -m venv .venv
source .venv/bin/activate
pip install --upgrade pip
pip install -r requirements.txt

# 3) Boot the vulnerable target (requires PHP + MySQL)
php -S 127.0.0.1:80 -t Target

# 4) In another terminal, watch traffic
python Proxy/proxy.py

# 5) Launch your preferred attack script
python "HTTP Brute/login_brute.py"
```

## Tooling Overview
| Script | Purpose | Key Arguments / Settings |
| --- | --- | --- |
| `login_attack.py` | Manual credential check via CLI prompts or `--username` / `--password` args. | Tune `--url` and `--proxy` (use `--proxy none` to send traffic direct). |
| `login_brute.py` | Iterates every `username × password` combination from wordlists. | Swap dictionaries with `--users` / `--passwords`, adjust networking via `--url`, `--proxy`, `--timeout`. |
| `login_spary.py` | Password spraying with rate limiting. | Control cadence using `--attempts` and `--delay`, reuse the same `--url` / `--proxy` flags. |
| `Proxy/proxy.py` | Threaded proxy that injects the `X-Modified-By` header and gz-decompresses responses for console output. | Default listens on `127.0.0.1:8080`; tweak `proxy_host` or `proxy_port` as needed. |

## Target Lab Setup
1. **Database**
   ```sql
   CREATE DATABASE hacker_db;
   USE hacker_db;

   CREATE TABLE hacker_table (
       id INT AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(255) UNIQUE NOT NULL,
       password VARCHAR(255) NOT NULL
   );

   INSERT INTO hacker_table (username, password)
   VALUES ('admin', PASSWORD_HASH('password', 'PASSWORD_BCRYPT'));
   ```
   > Update `Target/login.php` and `Target/register.php` with your own DB credentials if they differ.

2. **PHP server**  
   ```
   php -S 127.0.0.1:80 -t Target
   ```
   Visit `http://127.0.0.1/login.php` to confirm the form renders.

3. **Wordlists**  
   Extend `HTTP Brute/users.txt` and `HTTP Brute/passwords.txt` with realistic data or plug in custom lists via absolute paths.

## Sample Attack Workflow
1. Boot the PHP server and proxy as shown above.
2. Populate the database with a known credential (`admin` / `password` for example).
3. Run `python "HTTP Brute/login_brute.py" --users HTTP\ Brute/users.txt --passwords HTTP\ Brute/passwords.txt` to watch valid/invalid log lines. (Quotes or escaping are only necessary because the folder name contains a space.)
4. Switch to `login_spary.py`, lower `--attempts 1`, and set `--delay 30` to simulate low-and-slow tactics.
5. Capture all HTTP traffic in the proxy console (or forward from this proxy into Burp for deeper inspection).

### CLI Examples
```bash
# Single credential over Burp-style proxy
python "HTTP Brute/login_attack.py" --username admin --password password --url http://127.0.0.1/login.php

# Brute force against a remote host without a proxy
python "HTTP Brute/login_brute.py" \
  --url https://victim.lab/login.php \
  --users /tmp/users.txt \
  --passwords /tmp/passwords.txt \
  --proxy none

# Password spray with slower cadence
python "HTTP Brute/login_spary.py" --attempts 1 --delay 30
```

## Proxy Traffic Tweaks
- Add authentication or TLS interception logic in `ProxyHandler.handle_request`.
- Replace `gzip.decompress` with smarter content negotiation to support more encodings.
- Modify or drop specific headers/cookies to rehearse WAF/WAP evasion.

## Customization Ideas
- Swap the PHP target for Flask/Django to test JSON APIs.
- Add MFA or CAPTCHA stubs to measure bypass techniques.
- Port the scripts to asyncio or add threading for speed comparisons.
- Enrich output with CSV/JSON logging for data science workflows.

## Roadmap
- [ ] Docker Compose for PHP + MySQL + proxy + attacker container.
- [ ] Requirements file & CLI arguments for all scripts.
- [ ] Optional Selenium driver for password reset flows.
- [ ] GitHub Actions smoke test that ensures sample attacks still work.

## Contributing & Support
- Issues and pull requests are welcome—focus on reproducible labs or new attack modules.
- For significant features, open an issue describing your plan so we can coordinate.
- If this project helps your red-team labs, consider starring the repo to spread the word.

## Legal
This toolkit is for research and educational use **only**. Run it on systems you own or have explicit permission to test. You are solely responsible for complying with all applicable laws and agreements.
