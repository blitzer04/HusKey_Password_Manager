import re
from uuid import uuid4

import requests


def test_testregisteruser():
    username = f"alex_run_{uuid4().hex}"
    response = requests.post(
        "http://localhost/users/request_account.php",
        data={
            "first_name": "Alex",
            "last_name": "Test",
            "email": f"{username}@example.test",
            "username": username,
            "password": uuid4().hex,
        },
        timeout=10,
    )
    response.raise_for_status()

    assert "login" in response.url.lower(), f"Stayed on registration page: {response.url}"
    assert re.search(r"<h2\b[^>]*>\s*Login\s*</h2>", response.text)
