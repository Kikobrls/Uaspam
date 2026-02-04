from playwright.sync_api import sync_playwright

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

    # Click EN to open dropdown
    page.click("text=EN")

    # Click Indonesia
    # It seems to be text "Indonesia" or "ID"
    page.click("text=Indonesia")

    # Wait for reload (it might just reload the page)
    page.wait_for_timeout(3000)

    # Now button should say "ID" (or Indonesia?)
    page.screenshot(path="verification/dashboard_id.png")

    # Click it again to see English option
    # It might say "ID" now.
    try:
        page.click("text=ID")
        page.wait_for_timeout(500)
        page.screenshot(path="verification/language_options_id.png")
    except:
        print("Could not find ID button")

    browser.close()

with sync_playwright() as playwright:
    run(playwright)
