# Hearthpoint

Dublin is where Hearthpoint put Business Communication. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Hearthpoint](docs/screenshots/dashboard.svg)

Business Communication is the local business desk Hearthpoint runs in Dublin, Ireland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Hearthpoint
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `HEAR-0934`
- Three roles: owner, lead, and floor
- Sample rows that name Hearthpoint and are not the rows of another app
- Chat on the public site
- Ireland profile: EUR, VAT 23%, timezone Europe/Dublin, locale en_IE, address 1034 Grafton Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Hearthpoint uses Business Communication to keep the day's work in Dublin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `HEAR-0934`

This copy is seeded for Ireland (EUR, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Hearthpoint only.

## Books

### Business Communication

Table `b0934_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Window start** (`window_start`, datetime)
- **Balance** (`balance_due`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Business Communication record 1 · Elena Moreau Hearthpoint · Hearthpoint · 3386.00
- Business Communication record 2 · Jonas Costa Hearthpoint · Hearthpoint · 3410.00
- Business Communication record 3 · Ines Moreau Hearthpoint · Hearthpoint · 3434.00
- Business Communication record 4 · Hugo Costa Hearthpoint · Hearthpoint · 3458.00

### Accounts · Business Communication

Table `b0934_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Business Communication party 1 · Greta Moreau Hearthpoint · Hearthpoint · 3397.00
- Business Communication party 2 · Luca Costa Hearthpoint · Hearthpoint · 3421.00
- Business Communication party 3 · Freya Moreau Hearthpoint · Hearthpoint · 3445.00
- Business Communication party 4 · Mateo Costa Hearthpoint · Hearthpoint · 3469.00

### Money · Hearthpoint

Table `b0934_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Business Communication cash 1 · Clara Moreau Hearthpoint · Hearthpoint · 3408.00
- Business Communication cash 2 · Soren Costa Hearthpoint · Hearthpoint · 3432.00
- Business Communication cash 3 · Petra Moreau Hearthpoint · Hearthpoint · 3456.00
- Business Communication cash 4 · Nolan Costa Hearthpoint · Hearthpoint · 3480.00

### Crew · Dublin

Table `b0934_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Business Communication crew 1 · Elena Moreau Hearthpoint · Hearthpoint · 3419.00
- Business Communication crew 2 · Jonas Costa Hearthpoint · Hearthpoint · 3443.00
- Business Communication crew 3 · Ines Moreau Hearthpoint · Hearthpoint · 3467.00
- Business Communication crew 4 · Hugo Costa Hearthpoint · Hearthpoint · 3491.00

### Suppliers · Business Communication

Table `b0934_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Business Communication supply 1 · Greta Moreau Hearthpoint · Hearthpoint · 3430.00
- Business Communication supply 2 · Luca Costa Hearthpoint · Hearthpoint · 3454.00
- Business Communication supply 3 · Freya Moreau Hearthpoint · Hearthpoint · 3478.00
- Business Communication supply 4 · Mateo Costa Hearthpoint · Hearthpoint · 3502.00

### Diary · Hearthpoint

Table `b0934_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Owner** (`owner_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Business Communication diary 1 · Clara Moreau Hearthpoint · Hearthpoint · 3441.00
- Business Communication diary 2 · Soren Costa Hearthpoint · Hearthpoint · 3465.00
- Business Communication diary 3 · Petra Moreau Hearthpoint · Hearthpoint · 3489.00
- Business Communication diary 4 · Nolan Costa Hearthpoint · Hearthpoint · 3513.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Hearthpoint Owner | admin@example.com | password | Every book, settings, and users |
| Elena Moreau Hearthpoint | manager@business-communication.test | password | Money, crew, and suppliers |
| Jonas Costa Hearthpoint | staff@business-communication.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Communication**. The first sample already there is “Business Communication record 1 · Elena Moreau Hearthpoint · Hearthpoint”.
3. The lead checks **Money · Hearthpoint** and marks what was paid.
4. Crew changes go on **Crew · Dublin**. Supplier changes go on **Suppliers · Business Communication**.
5. The day closes with a line on **Diary · Hearthpoint**.
6. Settings is where the owner changes the logo, the Ireland tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Hearthpoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Hearthpoint uses it for the desk assistant: draft a reply, summarize **Diary · Hearthpoint**, or turn a local business note into a customer message in the language of Ireland.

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

Hearthpoint uses it when a EUR document has to print in the script Dublin actually uses. An invoice prefix `HEAR-0934`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Communication stay readable in the local script. A post, a knowledge article, or a record title from **Business Communication** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Hearthpoint in Dublin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ireland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

