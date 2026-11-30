'use strict';

const fs = require('node:fs');
const path = require('node:path');
const { randomBytes } = require('node:crypto');
const { chromium } = require('playwright');
const { control, f, reset, request, jar, fields } = require('./participant-registration.cjs');

class CheckFailure extends Error {}
let checks = 0;
let stage = 'fixture preparation';

function check(condition, description) {
  if (!condition) throw new CheckFailure(description);
  checks++;
}

const synthetic = () => randomBytes(12).toString('hex');
const emailAddress = () => 'password-test-' + synthetic() + '@example.invalid';
const sprint = f.open.url;
const login = new URL('../../wp-login.php', sprint).href;
const loginUrl = login + '?redirect_to=' + encodeURIComponent(sprint);
const wooUrl = process.env.SE_TEST_WOO_ACCOUNT_URL;
const usePro = process.env.SE_TEST_PASSWORD_PRO === 'yes';
const secrets = [];

async function withPage(browser, callback) {
  const context = await browser.newContext({ ignoreHTTPSErrors: true });
  try {
    return await callback(await context.newPage(), context);
  } finally {
    await context.close();
  }
}

function ready(page) {
  return page.getByText('Ready to start', { exact: true });
}

async function cleanResponse(page, response, literal) {
  check(!(await page.content()).includes(literal) &&
    !(response.headers().location || '').includes(literal) &&
    !page.url().includes(encodeURIComponent(literal)), 'No submitted password in HTML or redirect');
}

async function register(page, email, literal, accepted = true) {
  const navigation = await page.goto(sprint);
  if (usePro) {
    check(await page.locator('.se-runner__registration').isVisible(),
      'Pro classifies the disposable Sprint as open (HTTP ' + navigation.status() + ')');
  }
  const values = { first_name: 'Synthetic', last_name: 'Participant', email, password: literal };
  for (const [name, value] of Object.entries(values)) {
    await page.locator('[name=' + name + ']').fill(value);
  }
  const responsePromise = page.waitForResponse(r => r.url() === sprint && r.request().method() === 'POST');
  await page.getByRole('button', { name: 'Create account', exact: true }).click();
  const response = await responsePromise;
  check(response.status() === (accepted ? 303 : 400), 'Expected registration status');
  if (!accepted) {
    await page.locator('[name=password][aria-invalid=true]').waitFor();
    await cleanResponse(page, response, literal);
    check(await page.locator('[name=password]').inputValue() === '', 'Rejected password is cleared');
    check(await page.locator('[name=password]').getAttribute('aria-invalid') === 'true', 'Length refusal identifies the password field');
    check(!control({ action: 'inspect', email }).user, 'Length refusal creates no account');
    return null;
  }
  check(response.headers().location === sprint, 'Automatic sign-in redirects to the exact canonical Sprint');
  await ready(page).waitFor();
  check(page.url() === sprint, 'Automatic sign-in opens canonical Ready');
  await cleanResponse(page, response, literal);
  const { user } = control({ action: 'inspect', email, password: literal });
  check(user?.password_ok && user.roles.join() === 'subscriber', 'Native hash accepts the browser representation for a Subscriber');
  return { email, login: user.login, id: user.id };
}

async function nativeLogin(browser, identity, literal, allowed = true, started = false) {
  await withPage(browser, async (page, context) => {
    await page.goto(loginUrl);
    await page.locator('#user_login').fill(identity);
    await page.locator('#user_pass').fill(literal);
    const responsePromise = page.waitForResponse(r => r.url().startsWith(login) && r.request().method() === 'POST');
    await page.locator('#wp-submit').click();
    const response = await responsePromise;
    if (allowed) {
      check(response.status() === 302 && response.headers().location === sprint, 'Fresh native login redirects to the exact canonical Sprint');
      const screen = started ? page.getByText('PRIVATE BODY CANARY', { exact: true }) : ready(page);
      await screen.waitFor();
      check(page.url() === sprint, 'Fresh native login returns to the expected canonical Sprint screen');
    } else {
      check(response.status() === 200, 'Wrong password returns a native login error');
      await page.locator('#login_error').waitFor();
      const cookie = (await context.cookies()).some(c => c.name.startsWith('wordpress_logged_in_'));
      check(!cookie, 'Wrong password denied without auth cookie');
    }
    await cleanResponse(page, response, literal);
  });
}

async function wooLogin(browser, email, literal, allowed = true) {
  await withPage(browser, async (page, context) => {
    await page.goto(wooUrl);
    await page.locator('input[name=username]').fill(email);
    await page.locator('input[name=password]').fill(literal);
    const responsePromise = page.waitForResponse(r => r.url() === wooUrl && r.request().method() === 'POST');
    await page.locator('button[name=login]').click();
    const response = await responsePromise;
    await page.waitForLoadState('domcontentloaded');
    const cookie = (await context.cookies()).some(c => c.name.startsWith('wordpress_logged_in_'));
    check(cookie === allowed, 'WooCommerce My Account sets native authentication only for the correct password');
    await cleanResponse(page, response, literal);
    if (allowed) {
      await page.goto(sprint);
      check(await ready(page).isVisible(), 'WooCommerce session opens the same Sprint at Ready');
    }
  });
}

async function logout(page, context) {
  const cookie = (await context.cookies()).find(c => c.name.startsWith('wordpress_logged_in_'));
  check(cookie, 'Native session exists before logout');
  const { url } = control({ action: 'logout-url', cookie: decodeURIComponent(cookie.value) });
  await page.goto(url);
  await page.goto(sprint);
  check(await page.locator('.se-runner__registration').isVisible(), 'Native logout ends the registration session');
}

async function recover(account, literal) {
  const cookies = jar();
  const submitted = new URLSearchParams({ user_login: account.email });
  const sent = await request(login + '?action=lostpassword', cookies, 'POST', submitted.toString());
  check(sent.status === 302, 'Native lost password redirects after requesting recovery');
  const file = path.join(process.env.SE_TEST_EVIDENCE_DIR, 'mail/captured.jsonl');
  const mail = fs.readFileSync(file, 'utf8').trim().split('\n').map(line => JSON.parse(line)).reverse()
    .find(m => JSON.stringify(m.to).includes(account.email) && m.message.includes('action=rp'));
  const url = mail?.message.match(/https:\/\/[^\s<>]+action=rp[^\s<>]*/)?.[0];
  check(url && new URL(url).origin === new URL(login).origin, 'Native recovery mail contains a local reset link');
  const redirect = await request(url, cookies);
  check(redirect.status === 302, 'Native reset link establishes its reset cookie');
  const resetUrl = new URL(redirect.headers.location, url).href;
  const form = fields((await request(resetUrl, cookies)).html, true);
  check(form.rp_key, 'Native reset form carries its key');
  const data = new URLSearchParams({ rp_key: form.rp_key, pass1: literal, pass2: literal });
  const resetResponse = await request(resetUrl, cookies, 'POST', data.toString());
  check(resetResponse.status === 200 && resetResponse.html.includes('Your password has been reset') &&
    !resetResponse.html.includes(literal), 'Native reset succeeds without reflecting the credential');
  check(control({ action: 'inspect', email: account.email, password: literal }).user?.id === account.id, 'Native reset keeps the existing identity');
}

async function run() {
  const logs = JSON.parse(process.env.SE_TEST_PASSWORD_LOGS || '[]');
  check(Array.isArray(logs) && logs.every(file => fs.existsSync(file)), 'Log scan points to existing disposable fixture logs');
  if (wooUrl) check(new URL(wooUrl).origin === new URL(sprint).origin, 'WooCommerce fixture shares the disposable origin');
  if (usePro) {
    // Use Pro's own classifier. The legacy fixture would introduce a second one.
    control({ action: 'pro-classifier', enabled: false });
    control({ action: 'pro', order: 'core-first' });
  }
  reset();
  const browser = await chromium.launch({
    channel: 'chrome', headless: true,
    args: ['--host-resolver-rules=MAP signup.se0313.test 127.0.0.1', '--no-proxy-server'],
  });
  try {
    const initial = control({ action: 'inspect' });
    const mixed = synthetic() + ' É 李' + "'\"\\\\";
    const cases = usePro ? [['Pro mixed punctuation', mixed]] : [
      ['ordinary', synthetic()],
      ['apostrophe', synthetic() + "'"],
      ['double quote', synthetic() + '"'],
      ['single backslash', synthetic() + '\\' + synthetic()],
      ['repeated and trailing backslashes', synthetic() + '\\\\'],
      ['internal spaces and Unicode', synthetic() + ' Å 東京'],
      ['Unicode mixed with quotes and trailing backslashes', mixed],
      ['12 Unicode characters', synthetic().slice(0, 3) + '界'.repeat(9)],
      ['4,096 literal bytes', synthetic().padEnd(4096, 'a')],
      ['4,096 native bytes with punctuation', ("'" + synthetic()).padEnd(4095, 'a')],
    ];
    let startAccount;
    let startPassword;
    for (const [label, literal] of cases) {
      stage = label + ' signup';
      const email = emailAddress();
      const wrong = literal.slice(0, -1) + '!';
      secrets.push(literal, wrong);
      const account = await withPage(browser, async (page, context) => {
        const created = await register(page, email, literal);
        await logout(page, context);
        return created;
      });
      stage = label + ' fresh sign-in';
      await nativeLogin(browser, account.email, literal);
      await nativeLogin(browser, account.login, literal);
      // Keep the wrong password valid UTF-8 and within the same byte boundary.
      if (label !== '12 Unicode characters' && label !== 'internal spaces and Unicode') {
        await nativeLogin(browser, account.email, wrong, false);
      }
      if (wooUrl) await wooLogin(browser, account.email, literal);
      if (literal === mixed) {
        startAccount = account;
        startPassword = literal;
        if (wooUrl) await wooLogin(browser, account.email, wrong, false);
      }
      console.log('PASS: ' + label + ' signup, logout and fresh login');
    }
    if (!usePro) {
      for (const [label, literal] of [
        ['4,097 native bytes with punctuation', ("'" + synthetic()).padEnd(4096, 'a')],
        ['4,097 literal bytes', synthetic().padEnd(4097, 'a')],
        ['11 Unicode characters', synthetic().slice(0, 3) + '界'.repeat(8)],
      ]) {
        stage = label;
        secrets.push(literal);
        await withPage(browser, page => register(page, emailAddress(), literal, false));
        console.log('PASS: ' + label + ' rejected before account creation');
      }
    }
    stage = 'account and progress counts before Start';
    const afterRegistration = control({ action: 'inspect' });
    check(afterRegistration.users === initial.users + cases.length && JSON.stringify(afterRegistration.rows) === JSON.stringify(initial.rows),
      'Sign-in, validation, logout and Ready created no extra accounts or Sprint progress');

    stage = 'explicit Start and resume';
    await withPage(browser, async page => {
      await page.goto(loginUrl);
      await page.locator('#user_login').fill(startAccount.email);
      await page.locator('#user_pass').fill(startPassword);
      await page.locator('#wp-submit').click();
      await ready(page).waitFor();
      await page.getByRole('button', { name: 'Start Sprint', exact: true }).click();
      await page.getByText('PRIVATE BODY CANARY', { exact: true }).waitFor();
      const attempts = () => control({ action: 'inspect' }).rows.sprint_engine_enrolments
        .filter(row => Number(row.user_id) === startAccount.id);
      const started = attempts();
      check(started.length === 1 && Number(started[0].current_step_id) === f.open.step, 'Explicit Start creates one attempt');
      await page.reload();
      await page.getByText('PRIVATE BODY CANARY', { exact: true }).waitFor();
      const resumed = attempts();
      check(resumed.length === 1 && resumed[0].id === started[0].id && Number(resumed[0].current_step_id) === f.open.step,
        'Reload resumes the same attempt and Step');
    });

    if (!usePro) {
      stage = 'participant and pre-fix account recovery';
      const email = emailAddress();
      const oldPassword = synthetic() + "'\\";
      const { user: legacy } = control({ action: 'password-fixture', email, password: oldPassword, legacy: true });
      check(legacy && !legacy.password_ok, 'Pre-fix literal hash is incompatible with browser login');
      secrets.push(oldPassword);
      await nativeLogin(browser, email, oldPassword, false);
      const nativeEmail = emailAddress();
      const existingPass = synthetic() + "'\"";
      const { user: existing } = control({ action: 'password-fixture', email: nativeEmail, password: existingPass, legacy: false });
      secrets.push(existingPass);
      check(existing?.password_ok, 'Existing native user has a browser-compatible hash');
      await nativeLogin(browser, nativeEmail, existingPass);
      await nativeLogin(browser, existing.login, existingPass);
      const before = control({ action: 'inspect' });
      const legacyReset = synthetic() + " Å'\"\\\\";
      const participantReset = synthetic() + " 李'\"\\\\";
      secrets.push(legacyReset, participantReset);
      await recover({ email, id: legacy.id }, legacyReset);
      await nativeLogin(browser, legacy.login, legacyReset);
      await nativeLogin(browser, email, oldPassword, false);
      await recover(startAccount, participantReset);
      const recovered = control({ action: 'inspect', email: startAccount.email, password: participantReset });
      check(recovered.user?.password_ok && recovered.user?.id === startAccount.id, 'Participant reset stores the same native representation');
      if (wooUrl) await wooLogin(browser, email, legacyReset);
      const beforeResume = control({ action: 'inspect' });
      check(before.users === beforeResume.users && JSON.stringify(before.rows) === JSON.stringify(beforeResume.rows),
        'Reset and fresh login preserve accounts and existing Sprint progress');
      await nativeLogin(browser, startAccount.email, participantReset, true, true);
      const afterResume = control({ action: 'inspect' });
      const activeAttempt = afterResume.rows.sprint_engine_enrolments.find(row => Number(row.user_id) === startAccount.id);
      const previousAttempt = beforeResume.rows.sprint_engine_enrolments.find(row => Number(row.user_id) === startAccount.id);
      // Normal Runner resume refreshes activity timestamps on this attempt.
      check(activeAttempt && previousAttempt && activeAttempt.last_activity_at >= previousAttempt.last_activity_at &&
        activeAttempt.updated_at >= previousAttempt.updated_at, 'Resume can refresh the existing attempt activity');
      activeAttempt.last_activity_at = previousAttempt.last_activity_at;
      activeAttempt.updated_at = previousAttempt.updated_at;
      check(afterResume.users === beforeResume.users && JSON.stringify(afterResume.rows) === JSON.stringify(beforeResume.rows),
        'Fresh sign-in after recovery resumes without changing attempts or Step progress');
      console.log('PASS: Native recovery and existing native accounts');
    }
    for (const file of logs) {
      const contents = fs.readFileSync(file, 'utf8');
      check(secrets.every(secret => !contents.includes(secret) && !contents.includes(encodeURIComponent(secret))),
        'Disposable server log contains no submitted password');
    }
    console.log('PASSWORD COMPATIBILITY COMPLETE: ' + checks + ' checks');
  } finally {
    await browser.close();
    if (usePro) {
      control({ action: 'pro', order: 'off' });
    }
    reset();
  }
}

run().catch(error => {
  // Some Playwright diagnostics include form data. Emit only our fixed labels.
  console.error('Password compatibility failed at ' + stage + ': ' + (error instanceof CheckFailure ? error.message : error.name));
  process.exitCode = 1;
});
