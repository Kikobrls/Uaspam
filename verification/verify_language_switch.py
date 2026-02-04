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

    # Check for language switch
    # The plugin typically renders a button with the current locale or a flag.
    # Since we configured labels, it might show "Indonesia" or "Inggris" or "ID"/"EN".
    # Default locale is likely 'en' or 'id' depending on app config, but let's assume one is active.

    # We will just take a screenshot of the dashboard which should show the switch.
    page.wait_for_timeout(2000) # Wait for everything to load

    page.screenshot(path="verification/dashboard_with_language_switch.png")

    # Try to find the switch and click it to see options
    # The selector might vary, but usually it's recognizable.
    # I'll try to find text "Inggris" or "Indonesia".

    # If the default is ID, it might show "Indonesia".

    print("Screenshot taken.")
    browser.close()

with sync_playwright() as playwright:
    run(playwright)
