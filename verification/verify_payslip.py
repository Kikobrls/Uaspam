from playwright.sync_api import sync_playwright

def run(playwright):
    browser = playwright.chromium.launch(headless=True)
    context = browser.new_context()
    page = context.new_page()

    # Login
    page.goto("http://127.0.0.1:8000/admin/login")
    page.fill("input[type='email']", "admin@example.com")
    page.fill("input[type='password']", "password")
    page.click("button[type='submit']")
    page.wait_for_url("**/admin")

    # Go to Salaries (Filament Resource)
    # We want to verify the Payslip view specifically.
    # We can go directly to the payslip URL if we know the ID (which is 1 from the factory)

    page.goto("http://127.0.0.1:8000/salaries/1/payslip")

    # Verify content
    page.wait_for_selector("text=PAYSLIP")

    # Screenshot
    page.screenshot(path="verification/payslip.png")

    browser.close()

with sync_playwright() as playwright:
    run(playwright)
