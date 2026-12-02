# Civiclane

In Lisbon, Civiclane runs Discount Tracker as the daily book of the shop, from the first quote to the paid invoice.

![Dashboard of Civiclane](docs/screenshots/dashboard.svg)

Discount Tracker is the retail desk Civiclane runs in Lisbon, Portugal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Civiclane
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CIVI-0018`
- Three roles: owner, lead, and floor
- Sample rows that name Civiclane and are not the rows of another app
- Chat on the public site
- Portugal profile: EUR, IVA 23%, timezone Europe/Lisbon, locale pt_PT, address 118 Avenida da Liberdade
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Civiclane uses Discount Tracker to keep the day's work in Lisbon: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CIVI-0018`

This copy is seeded for Portugal (EUR, IVA 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Civiclane only.

## Books

### Discount Tracker

Table `b0018_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Shelf price** (`shelf_price`, decimal)
- **Sold on** (`sold_on`, date)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Discount Tracker record 1 · Elena Lind · Civiclane · 382.00
- Discount Tracker record 2 · Jonas Keller · Civiclane · 406.00
- Discount Tracker record 3 · Ines Lind · Civiclane · 430.00
- Discount Tracker record 4 · Hugo Keller · Civiclane · 454.00

### Accounts · Discount Tracker

Table `b0018_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Spend** (`lifetime_spend`, decimal)
- **Quantity** (`quantity_count`, int)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Discount Tracker party 1 · Greta Lind · Civiclane · 393.00
- Discount Tracker party 2 · Luca Keller · Civiclane · 417.00
- Discount Tracker party 3 · Freya Lind · Civiclane · 441.00
- Discount Tracker party 4 · Mateo Keller · Civiclane · 465.00

### Money · Civiclane

Table `b0018_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Discount Tracker cash 1 · Clara Lind · Civiclane · 404.00
- Discount Tracker cash 2 · Soren Keller · Civiclane · 428.00
- Discount Tracker cash 3 · Petra Lind · Civiclane · 452.00
- Discount Tracker cash 4 · Nolan Keller · Civiclane · 476.00

### Crew · Lisbon

Table `b0018_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Discount Tracker crew 1 · Elena Lind Civiclane · Civiclane · 415.00
- Discount Tracker crew 2 · Jonas Keller Civiclane · Civiclane · 439.00
- Discount Tracker crew 3 · Ines Lind Civiclane · Civiclane · 463.00
- Discount Tracker crew 4 · Hugo Keller Civiclane · Civiclane · 487.00

### Suppliers · Discount Tracker

Table `b0018_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Discount Tracker supply 1 · Greta Lind Civiclane · Civiclane · 426.00
- Discount Tracker supply 2 · Luca Keller Civiclane · Civiclane · 450.00
- Discount Tracker supply 3 · Freya Lind Civiclane · Civiclane · 474.00
- Discount Tracker supply 4 · Mateo Keller Civiclane · Civiclane · 498.00

### Diary · Civiclane

Table `b0018_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Discount Tracker diary 1 · Clara Lind Civiclane · Civiclane · 437.00
- Discount Tracker diary 2 · Soren Keller Civiclane · Civiclane · 461.00
- Discount Tracker diary 3 · Petra Lind Civiclane · Civiclane · 485.00
- Discount Tracker diary 4 · Nolan Keller Civiclane · Civiclane · 509.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Civiclane Owner | admin@example.com | password | Every book, settings, and users |
| Elena Lind Civiclane | manager@discount-tracker.test | password | Money, crew, and suppliers |
| Jonas Keller Civiclane | staff@discount-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Discount Tracker**. The first sample already there is “Discount Tracker record 1 · Elena Lind · Civiclane”.
3. The lead checks **Money · Civiclane** and marks what was paid.
4. Crew changes go on **Crew · Lisbon**. Supplier changes go on **Suppliers · Discount Tracker**.
5. The day closes with a line on **Diary · Civiclane**.
6. Settings is where the owner changes the logo, the Portugal tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Civiclane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Civiclane uses it for the desk assistant: draft a reply, summarize **Diary · Civiclane**, or turn a retail note into a customer message in the language of Portugal.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Civiclane uses it when a EUR document has to print in the script Lisbon actually uses. An invoice prefix `CIVI-0018`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Discount Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Discount Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Civiclane in Lisbon
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Portugal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

