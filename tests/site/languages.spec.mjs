import { expect, test } from '@playwright/test';
import { open, watchProblems } from './helpers.mjs';

test('Bulgarian has no prefix, English is at /en/', async ({ page }) => {
  await open(page, '/');
  await expect(page.locator('html')).toHaveAttribute('lang', 'bg-BG');
  await expect(
    page.locator('link[rel="alternate"][hreflang="en-US"]')
  ).toHaveAttribute('href', /\/en\/$/);

  const problems = watchProblems(page);
  await open(page, '/en/');
  await expect(page.locator('html')).toHaveAttribute('lang', 'en-US');
  expect(problems()).toEqual([]);
});

test('the header switches language and stays on the same page', async ({
  page,
}) => {
  await open(page, '/hello-world/');
  await page
    .locator('header')
    .getByRole('link', { name: 'English', exact: true })
    .click();
  await expect(page).toHaveURL(/\/en\/hello-world\/$/);
  await page.locator('header').getByRole('link', { name: 'Български' }).click();
  await expect(page).toHaveURL(url => url.pathname === '/hello-world/');
});
