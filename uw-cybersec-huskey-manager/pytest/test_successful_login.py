import requests


def test_login_process(approved_credentials):
    response = requests.post(
        "http://localhost/login.php",
        data=approved_credentials,
        timeout=10,
    )
    response.raise_for_status()

    assert "login.php" not in response.url.lower(), f"Login failed! Stayed on {response.url}"
