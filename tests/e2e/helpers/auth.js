import { expect } from "@playwright/test";

export async function loginAs(page, account) {
    const { email, password, role, expectedPath } = account;

    console.log(`Testing login: ${role}`);
    console.log("Email tersedia:", Boolean(email));
    console.log("Password tersedia:", Boolean(password));
    console.log("Expected path:", expectedPath);

    if (!email || !password) {
        throw new Error(`Email/password ${role} belum dikonfigurasi.`);
    }

    await page.goto("/login");

    await page.locator('input[name="email"]').fill(email);
    await page.locator('input[name="password"]').fill(password);
    await page.locator('button[type="submit"]').click();

    await expect(page).toHaveURL(
        new RegExp(expectedPath.replace(/[.*+?^${}()|[\]\\]/g, "\\$&")),
        { timeout: 15000 },
    );
}
