import os

import pytest


@pytest.fixture
def approved_credentials():
    username = os.getenv("HUSKEY_TEST_USERNAME")
    password = os.getenv("HUSKEY_TEST_PASSWORD")
    if not username or not password:
        pytest.skip("Set HUSKEY_TEST_USERNAME and HUSKEY_TEST_PASSWORD for an approved demo account")
    return {"username": username, "password": password}
