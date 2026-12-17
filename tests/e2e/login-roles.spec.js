import { test } from "@playwright/test";
import { loginAs } from "./helpers/auth.js";

const accounts = [
    {
        role: "Staff",
        email: process.env.STAFF_EMAIL,
        password: process.env.STAFF_PASSWORD,
        expectedPath: "/staff/dashboard",
    },
    {
        role: "Supervisor",
        email: process.env.SUPERVISOR_EMAIL,
        password: process.env.SUPERVISOR_PASSWORD,
        expectedPath: "/supervisor/dashboard",
    },
    {
        role: "Supervisor PPIC",
        email: process.env.PPIC_EMAIL,
        password: process.env.PPIC_PASSWORD,
        expectedPath: "/supervisorppic/dashboard",
    },
    {
        role: "Manager",
        email: process.env.MANAGER_EMAIL,
        password: process.env.MANAGER_PASSWORD,
        expectedPath: "/manager/dashboard",
    },
    {
        role: "Admin Gudang",
        email: process.env.ADMIN_GUDANG_EMAIL,
        password: process.env.ADMIN_GUDANG_PASSWORD,
        expectedPath: "/admin/dashboard",
    },
];

for (const account of accounts) {
    test(`Login berhasil sebagai ${account.role}`, async ({ page }) => {
        await loginAs(page, account);
    });
}
