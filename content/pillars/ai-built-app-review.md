# /ai-built-app-review

**Title:** Pre-Launch Review for Apps Built With AI
**Meta description:** Built an app with Lovable, Cursor, Bolt or Claude? We review auth, secrets, data exposure and payments before launch. Written report and fix list.
**H1:** Pre-launch review for apps you built with AI
**Primary query:** ai built app review
**Schema (builder):** Service "Software security review" provider #org, FAQPage, BreadcrumbList. No Offer/price unless Troy supplies one.

---

## 1. Hero

Know what's safe to ship, in writing.

You built something real with AI tools, and it works. Before real customers, real payments, or real member data touch it, have a senior engineer go through it and tell you what's solid, what's risky, and what to fix first.

[Book a call to review your app](/book)

## 2. Who this is for

- **The non-technical founder** who built a first version with an AI tool and wants it checked before launch.
- **The small team** whose prototype turned into the thing everyone depends on.
- **The nonprofit or civic group** with an AI-built app that will hold member, donor, or constituent data.
- **The business owner** whose contractor "vibe coded" the app and can't explain how login works.

You don't need to read code to use this. The report is written for you.

## 3. What we review

Plain language, one line each.

- **Login and access control.** Can someone see or change another person's data?
- **Secrets and keys.** Are passwords and API keys sitting somewhere a stranger could find them?
- **Database access.** Are the database rules actually locking things down, or only the screen is?
- **Data exposure and personal information.** What do you store, who can see it, and what happens if it leaks?
- **Payments.** Is the money path built the way your payment provider expects, and are the amounts checked on the server?
- **Backups and deployment.** If it breaks or someone deletes something, can you get it back?
- **Dependencies.** Are you running old or abandoned code with known problems?
- **Logging and monitoring.** Would you even know if something went wrong?

## 4. What you get

- A **written report** in plain language.
- A **ranked fix list**: critical, high, medium.
- A **30-minute walkthrough call** to go through it together.
- An **optional fix-it engagement** if you'd like us to do the repairs.

<!-- AI App Review pricing pending Troy strategy decision -->

## 5. How it works

1. **Scoping call.** You tell us what the app does and what's at stake. We tell you what we'd look at and what we need from you.
2. **Review.** We go through the code and configuration.
3. **Report and call.** You get the written report, then we walk through it together.

## 6. What we typically find

We're not going to invent a case study. Here's what AI-built apps commonly turn up, which our [security checklist](/insights/vibe-coded-app-security-checklist) covers in detail:

- Keys and passwords exposed in front-end code.
- Database tables readable or writable by anyone logged in, or by anyone at all.
- Login that works on the screen but not on the server.
- Prices and totals trusted from the browser.
- No backups, or backups nobody has tested.
- File uploads that accept anything.

**A representative excerpt, client and app anonymized.**

> **Critical: missing authorization on a destructive endpoint.** The API route that deletes records checked that the caller was logged in, but not that the record belonged to them. Any signed-in user could delete another user's data by changing an ID in the request. *Fix:* check ownership on the server for every read, change, and delete, and add a test that proves one user can't touch another's records.
>
> **High: personal data stored with no retention or deletion path.** The app kept names, contact details, and free-text notes indefinitely, with no way for a user to ask for removal and no schedule for purging old records. *Fix:* define a retention period, build a real deletion flow, and remove data from backups on the same schedule.
>
> **High: a price manipulation path in checkout.** The order total was calculated in the browser and trusted by the server, so the amount charged could be changed before payment. *Fix:* calculate prices and totals on the server from the catalog, and ignore any amount the browser sends.
>
> **Medium: no rate limiting on a public endpoint, and an unverified backup.** The sign-up and password-reset routes accepted unlimited requests, and the nightly backup had never been restored as a test. *Fix:* add per-IP and per-account limits, and run a restore drill so you know the backup actually works.

## 7. Platforms covered

Apps built with Lovable, Cursor, Bolt, Replit, v0, Claude Code, ChatGPT, and similar tools. If an AI wrote part of it, we can review it.

## 8. Go deeper

- [A security checklist for vibe coded apps](/insights/vibe-coded-app-security-checklist), free, no signup.
- [How to launch an app you built with AI](/insights/launch-app-built-with-ai).
- [How we work](/how-we-work): how we use AI, and why we review every line that ships.

## 9. FAQ

**What do I get?**
A plain-language written report, a ranked fix list (critical, high, medium), and a walkthrough call to go through it together. Fixing the problems is a separate, optional engagement.

**How long does it take?**
It depends on the size of the app and what it handles. On the first call we'll tell you what we need and what to expect.
<!-- AI App Review pricing pending Troy strategy decision -->

**What do I need to share?**
Access to the code (read-only is fine) and a short description of what the app does and who uses it. We'll tell you exactly what's needed on the scoping call.

**Is my code kept confidential?**
Yes. We treat it as your private property, we don't reuse it, and we'll sign an NDA if you'd like one.

**Do you fix the problems too?**
If you want us to. The review stands alone. The fix-it work is a separate, optional engagement.

**Do you test live apps?**
We focus on the code and configuration. If your app is live, we'll agree in advance on what, if anything, we check on the running system.

**Is this a penetration test?**
No, and we'd rather say so up front. It's a senior engineer's code and configuration review. For most small apps that finds the problems that matter. If you need a formal penetration test for compliance, we can point you to one.

## 10. CTA

Before you launch, get it looked at by someone who'll tell you the truth.

[Book a call to review your app](/book)

**Related:** [Custom software development](/custom-software-development) · [Fractional CTO](/fractional-cto)

