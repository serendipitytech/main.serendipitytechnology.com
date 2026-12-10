# /insights/vibe-coded-app-security-checklist

**Title:** Vibe Coded App Security Checklist (Before You Launch)
**Meta description:** A practical security checklist for apps built with AI tools: auth, secrets, database access, payments, backups, deploy. Free, no signup.
**H1:** A security checklist for vibe coded apps
**Byline:** Troy Shimkus · Updated 2026-12-05 (set at publish)
**Schema (builder):** Article + BreadcrumbList. On-page checklist, no gate, no email capture. Optional printable view (a PDF would fire file_download).

---

If you built an app with Lovable, Cursor, Bolt, Replit, v0, Claude, or ChatGPT, this is for you. It's a checklist you can work through before real users or real money touch your app. You don't have to be an engineer. Where a step needs one, we say so.

Use it at your own pace. It's free, and you don't have to sign up for anything.

## Why AI-built apps fail in the same ways

AI tools are very good at making something that looks and works in a demo. They're less reliable at the things a demo doesn't show: what happens when someone tries to see another person's data, when a key leaks, when two people click at once, or when the database goes down.

The tools also tend to make the same mistakes. They put secrets in the wrong place, they check permissions on the screen but not on the server, and they trust whatever the browser sends. Once you know the patterns, you can check for them.

For each item below, "pass" means you've confirmed it, not that you assume it's fine.

## 1. Login and access control

- [ ] **Pass:** Every page and every data request that should need login actually does. Test it: open a private browser window, paste a logged-in page URL, and confirm you're sent to login.
- [ ] **Pass:** A logged-in user can only see their own data. Test it: create two accounts. Log in as A, find a URL or ID for A's record, then log in as B and try to open it directly. B should get an error, not A's data.
- [ ] **Pass:** Admin features are protected on the server, not just hidden in the menu. Test it: as a normal user, try to open an admin URL directly.
- [ ] **Pass:** Passwords are handled by a proper login service or library, not something the AI invented.
- [ ] **Pass:** Password reset links expire and can't be reused.

**Red flag, stop:** you can see another user's data by changing a number in the URL. Fix this before anything else.

## 2. Secrets and keys

- [ ] **Pass:** No API keys, passwords, or database credentials appear in front-end code. Test it: open your live site, view page source and the browser's network tab, and search for words like "key", "secret", "token", and "password".
- [ ] **Pass:** Secrets live in environment settings on the server, not in the code you uploaded to a code-sharing site.
- [ ] **Pass:** If a key was ever pasted into a chat, committed to code, or shared in a screenshot, it has been replaced. Assume it's compromised.
- [ ] **Pass:** Keys have the minimum permissions they need. A key that only reads shouldn't be able to delete.

**Red flag, stop:** a "service role", "admin", or "secret" key is visible in browser code. Anyone can use it. Rotate it now.

## 3. Database access (row-level security)

Many AI-built apps use hosted databases such as Supabase or Firebase, where access rules live in the database itself.

- [ ] **Pass:** Row-level access rules or security rules are turned on for every table that holds user data.
- [ ] **Pass:** Those rules are specific, such as "users can read rows where owner equals their ID", not "allow everything for logged-in users."
- [ ] **Pass:** Tables with sensitive data are not publicly readable. Test it: try to read the data without logging in, using the project's public key. You should get nothing.
- [ ] **Pass:** You can say, for each table, who can read, add, change, and delete.

**Red flag, stop:** rules are off "for now" or set to open "so it works." That's the single most common serious problem we see.

## 4. Input handling

- [ ] **Pass:** The server checks everything it receives (length, type, format) instead of trusting the form.
- [ ] **Pass:** Database queries use safe methods, not text pasted together from user input. If a developer can confirm this, good. If not, put it on the review list.
- [ ] **Pass:** User-entered text is shown safely, so a comment containing a script doesn't run for other visitors. Test it: enter `<b>test</b>` in a text field and see whether it displays as bold. If it does, the app isn't escaping input, which needs fixing.
- [ ] **Pass:** There's a limit on how often someone can submit forms, log in, or trigger emails.

**Red flag, stop:** a form that sends email or text messages can be triggered unlimited times by anyone. It's an easy way to run up your bill or get your domain blocked.

## 5. Payments

- [ ] **Pass:** Prices and totals are calculated on the server. Changing a price in the browser must not change what's charged.
- [ ] **Pass:** You use a hosted checkout from your payment provider, so card numbers never touch your app.
- [ ] **Pass:** Payment confirmation comes from the provider's server message (a webhook), verified with its signature, not from the user's browser saying "I paid."
- [ ] **Pass:** You've tested a failed payment, a refund, and a duplicate click.
- [ ] **Pass:** If you raise money for a political candidate, you use a platform built for that (ActBlue, WinRed, Anedot), not a generic card setup.

**Red flag, stop:** the checkout total comes from a value sent by the browser.

## 6. File uploads

- [ ] **Pass:** Uploads are limited by type and size, checked on the server.
- [ ] **Pass:** Uploaded files are stored in a private location, with access rules, not in a public folder by default.
- [ ] **Pass:** Files aren't run or served as code.
- [ ] **Pass:** Users can only open their own files.

**Red flag, stop:** anyone with a file's link can open any other user's documents.

## 7. Backups and recovery

- [ ] **Pass:** The database is backed up automatically, on a schedule you know.
- [ ] **Pass:** You've tested a restore at least once. An untested backup is a hope.
- [ ] **Pass:** The code lives somewhere other than the AI tool's workspace, with history.
- [ ] **Pass:** You know who can delete production data and how to undo it.

**Red flag, stop:** the only copy of your data or code is inside the AI builder.

## 8. Deploy, dependencies, and logging

- [ ] **Pass:** The live site uses HTTPS only.
- [ ] **Pass:** Test and live environments are separate, with separate keys and data. You aren't experimenting on real customers.
- [ ] **Pass:** Debug mode and test accounts are off in production.
- [ ] **Pass:** Libraries and packages are reasonably current, with no known serious problems. A developer can check this quickly.
- [ ] **Pass:** Errors and logins are logged somewhere you can read, and you'd be alerted to a spike.
- [ ] **Pass:** There's a privacy policy and terms page if you collect any personal information.

**Red flag, stop:** you couldn't tell if someone had broken in.

## How to score yourself

- **Any red flag:** don't launch until it's fixed.
- **Several "I don't know" answers:** that's your answer. Unknown isn't pass. Those items need someone who can check.
- **All pass, on an app with payments, health data, or minors' data:** get a second pair of eyes anyway. Higher stakes deserve independent review.

## What this checklist can't do

It catches common, visible problems. It won't find a subtle logic flaw in how your app handles money, or a vulnerability in code you haven't read. And it isn't a penetration test. It's a way to find the obvious holes yourself before someone else does.

## When to get a review

Get a review if your app holds personal, financial, or health data, takes payments, serves an organization that people trust with their information, or if you answered "I don't know" more than a few times. Our [pre-launch review for AI-built apps](/ai-built-app-review) gives you a written report and a ranked fix list.

We're upfront about how we work: we use AI heavily ourselves, and we review everything it writes. That's the difference between AI-assisted and AI-unattended. Read about it on [How We Work](/how-we-work).

Next, read [how to launch an app you built with AI](/insights/launch-app-built-with-ai), or [book a call](/book).

**Related:** [AI-built app review](/ai-built-app-review) · [Launch guide](/insights/launch-app-built-with-ai) · [How we work](/how-we-work)

---
**[TROY] placeholders on this page:** none
