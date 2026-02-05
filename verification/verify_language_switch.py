from playwright.sync_api import sync_playwright

def run(playwright):
    browser = playwright.chromium.launch(headless=True)
    page = browser.new_page()

    # Go to the admin login page
    page.goto("http://localhost:8080/admin/login")

    # Wait for the page to load
    page.wait_for_load_state("networkidle")

    # Take a screenshot
    page.screenshot(path="verification_login.png")

    browser.close()

with sync_playwright() as playwright:
    run(playwright)
