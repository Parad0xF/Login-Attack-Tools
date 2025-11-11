import argparse
import re

import requests


def build_parser():
    parser = argparse.ArgumentParser(
        description="Single credential tester for the vulnerable login portal."
    )
    parser.add_argument("--url", default="http://localhost/login.php", help="Target login endpoint.")
    parser.add_argument("--username", help="Username to test. Falls back to interactive prompt.")
    parser.add_argument("--password", help="Password to test. Falls back to interactive prompt.")
    parser.add_argument(
        "--proxy",
        default="http://127.0.0.1:8080",
        help="HTTP proxy. Use 'none' to disable.",
    )
    return parser


def prompt_if_missing(value, label):
    return value if value else input(f"Enter {label}: ").strip()


def send_login_request(url, username, password, proxy):
    proxies = {"http": proxy, "https": proxy} if proxy.lower() != "none" else None
    payload = {"username": username, "password": password}
    response = requests.post(url, data=payload, proxies=proxies, timeout=10)
    if re.search(r"Invalid", response.text, re.IGNORECASE):
        print(f"Invalid: {username}:{password}")
        return

    for step in response.history:
        if step.status_code in (301, 302, 303, 307, 308):
            loc = step.headers.get("Location", "")
            print(f"Valid -> Redirect to -> {loc}: {username}:{password}")
            break
    else:
        print("Unable to determine login status")


def main():
    args = build_parser().parse_args()
    username = prompt_if_missing(args.username, "username")
    password = prompt_if_missing(args.password, "password")
    try:
        send_login_request(args.url, username, password, args.proxy)
    except requests.RequestException as exc:
        print(f"Request error: {exc}")


if __name__ == "__main__":
    main()
