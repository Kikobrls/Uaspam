from playwright.sync_api import sync_playwright, expect

def run(playwright):
    browser = playwright.chromium.launch(headless=True)
    page = browser.new_page()

    # Login
    page.goto("http://localhost:8000/admin/login")
    page.fill('input[type="email"]', "admin@example.com")
    page.fill('input[type="password"]', "password")
    page.click('button[type="submit"]')

    page.wait_for_url("**/admin")
    page.wait_for_timeout(2000)

    # Find the language switch button. It currently says "EN".
    # Depending on implementation it might be a button with text "EN" or containing it.

    # Click it to open dropdown
    try:
        page.click("text=EN")
        page.wait_for_timeout(500)
        page.screenshot(path="verification/language_options.png")
        print("Clicked EN and took screenshot.")
    except:
        print("Could not find element with text EN. Taking screenshot of whatever is there.")
        page.screenshot(path="verification/dashboard_debug.png")

    browser.close()

with sync_playwright() as playwright:
    run(playwright)
