import re
from urllib.parse import urljoin

import requests


def test_logout_function(approved_credentials):
    with requests.Session() as session:
        home = session.post(
            "http://localhost/login.php",
            data=approved_credentials,
            timeout=10,
        )
        home.raise_for_status()
        logout_link = re.search(r'<a\b[^>]*href="([^"]+)"[^>]*>\s*Logout\s*</a>', home.text)
        assert logout_link is not None, "Logged-in page did not show a Logout link"

        logout = session.get(urljoin(home.url, logout_link.group(1)), timeout=10)
        logout.raise_for_status()
        assert "login" in logout.url.lower()

        direct_logout = session.get("http://localhost/logout.php", timeout=10)
        direct_logout.raise_for_status()
        assert "login" in direct_logout.url.lower()
