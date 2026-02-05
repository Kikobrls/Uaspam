from playwright.sync_api import sync_playwright

def run(playwright):
    browser = playwright.chromium.launch(headless=True)
    page = browser.new_page()

    page.goto("http://localhost:8080/admin/login")
    page.wait_for_load_state("networkidle")

    # Save HTML to file
    with open("verification_login.html", "w") as f:
        f.write(page.content())

    browser.close()

with sync_playwright() as playwright:
    run(playwright)
