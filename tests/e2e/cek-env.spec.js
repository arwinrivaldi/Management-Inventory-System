import { test, expect } from '@playwright/test';

test('Environment berhasil dibaca', async () => {
  console.log('BASE URL:', process.env.BASE_URL);

  expect(process.env.BASE_URL).toBe(
    'http://127.0.0.1:8000'
  );
});