from playwright.sync_api import sync_playwright

def run(playwright):
    browser = playwright.chromium.launch(headless=True)
    page = browser.new_page()

    page.goto("http://localhost:8080/admin/login")
    page.wait_for_load_state("networkidle")

    # Click the switcher trigger
    # The trigger has class 'fi-dropdown-trigger' or 'language-switch-trigger'
    page.locator(".language-switch-trigger").click()

    # Wait for dropdown
    page.wait_for_timeout(500)

    # Screenshot with dropdown open
    page.screenshot(path="verification_login_open.png")

    browser.close()

with sync_playwright() as playwright:
    run(playwright)
