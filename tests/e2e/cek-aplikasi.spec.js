import { test, expect } from "@playwright/test";

test("Halaman login POS Gudang dapat dibuka", async ({ page }) => {
    await page.goto("/login");

    await expect(page).toHaveURL(/\/login/);

    await page.screenshot({
        path: "test-results/halaman-login.png",
        fullPage: true,
    });
});

test("Dashboard Admin dapat dibuka setelah login", async ({ page }) => {
    await page.goto("/login");

    // Login manual untuk pengujian awal.
    // Isi email dan password melalui browser yang terbuka.
    await page.pause();

    await page.goto("/admin/dashboard");

    await expect(page).toHaveURL(/\/admin\/dashboard/);
});
