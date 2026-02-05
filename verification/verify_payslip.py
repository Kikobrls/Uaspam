from playwright.sync_api import sync_playwright

def verify_payslip():
    with sync_playwright() as p:
        browser = p.chromium.launch(headless=True)
        page = browser.new_page()

        print("Navigating to login...")
        # 1. Login
        page.goto("http://127.0.0.1:8000/admin/login")

        # Fill email
        page.fill('input[type="email"]', "admin@example.com")
        # Fill password
        page.fill('input[type="password"]', "password")

        # Click submit
        page.click('button[type="submit"]')

        print("Logged in, waiting for dashboard...")
        # Wait for navigation (dashboard usually at /admin)
        try:
            page.wait_for_url("**/admin", timeout=5000)
        except:
             print("Navigation timeout, checking if we are on dashboard or error.")
             # Proceed anyway to try accessing payslip

        print("Navigating to payslip...")
        # 2. Go to Payslip
        page.goto("http://127.0.0.1:8000/salaries/1/payslip")

        # 3. Assert content
        try:
            page.wait_for_selector("text=Slip Gaji", timeout=5000)
            page.wait_for_selector("text=John Verifier", timeout=5000)
            print("Payslip content verified.")
        except Exception as e:
            print(f"Content verification failed: {e}")
            page.screenshot(path="verification/error.png")
            print("Error screenshot saved.")
            raise e

        # 4. Screenshot
        page.screenshot(path="verification/payslip.png")
        print("Payslip screenshot saved.")

        browser.close()

if __name__ == "__main__":
    verify_payslip()
