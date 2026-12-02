# Anchorlane

Anchorlane keeps Retail Forecasting on one screen so a retail team in Doha can see jobs, stock, and cash together.

![Dashboard of Anchorlane](docs/screenshots/dashboard.svg)

Retail Forecasting is the retail desk Anchorlane runs in Doha, Qatar. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in QAR. Tax is seeded as VAT at 0%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Anchorlane
- Admin at `/admin` with a dashboard that counts every book in QAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ANCH-0027`
- Three roles: owner, lead, and floor
- Sample rows that name Anchorlane and are not the rows of another app
- Chat on the public site
- Qatar profile: QAR, VAT 0%, timezone Asia/Qatar, locale ar_QA, address 127 Corniche
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Anchorlane uses Retail Forecasting to keep the day's work in Doha: the main record, the people who pay, the money in QAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ANCH-0027`

This copy is seeded for Qatar (QAR, VAT 0%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Anchorlane only.

## Books

### Retail Forecasting

Table `b0027_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Shelf price** (`shelf_price`, decimal)
- **Location** (`location_name`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Retail Forecasting record 1 · Omar Rahal · Anchorlane · 553.00
- Retail Forecasting record 2 · Layla Farouk · Anchorlane · 577.00
- Retail Forecasting record 3 · Hassan Rahal · Anchorlane · 601.00
- Retail Forecasting record 4 · Yara Farouk · Anchorlane · 625.00

### Accounts · Retail Forecasting

Table `b0027_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Shopper note** (`shopper_note`, text)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Retail Forecasting party 1 · Karim Rahal · Anchorlane · 564.00
- Retail Forecasting party 2 · Hiba Farouk · Anchorlane · 588.00
- Retail Forecasting party 3 · Samir Rahal · Anchorlane · 612.00
- Retail Forecasting party 4 · Dina Farouk · Anchorlane · 636.00

### Money · Anchorlane

Table `b0027_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Retail Forecasting cash 1 · Rashid Rahal · Anchorlane · 575.00
- Retail Forecasting cash 2 · Salma Farouk · Anchorlane · 599.00
- Retail Forecasting cash 3 · Farid Rahal · Anchorlane · 623.00
- Retail Forecasting cash 4 · Amira Farouk · Anchorlane · 647.00

### Crew · Doha

Table `b0027_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Retail Forecasting crew 1 · Omar Rahal Anchorlane · Anchorlane · 586.00
- Retail Forecasting crew 2 · Layla Farouk Anchorlane · Anchorlane · 610.00
- Retail Forecasting crew 3 · Hassan Rahal Anchorlane · Anchorlane · 634.00
- Retail Forecasting crew 4 · Yara Farouk Anchorlane · Anchorlane · 658.00

### Suppliers · Retail Forecasting

Table `b0027_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Retail Forecasting supply 1 · Karim Rahal Anchorlane · Anchorlane · 597.00
- Retail Forecasting supply 2 · Hiba Farouk Anchorlane · Anchorlane · 621.00
- Retail Forecasting supply 3 · Samir Rahal Anchorlane · Anchorlane · 645.00
- Retail Forecasting supply 4 · Dina Farouk Anchorlane · Anchorlane · 669.00

### Diary · Anchorlane

Table `b0027_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Retail Forecasting diary 1 · Rashid Rahal Anchorlane · Anchorlane · 608.00
- Retail Forecasting diary 2 · Salma Farouk Anchorlane · Anchorlane · 632.00
- Retail Forecasting diary 3 · Farid Rahal Anchorlane · Anchorlane · 656.00
- Retail Forecasting diary 4 · Amira Farouk Anchorlane · Anchorlane · 680.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Anchorlane Owner | admin@example.com | password | Every book, settings, and users |
| Omar Rahal Anchorlane | manager@retail-forecasting.test | password | Money, crew, and suppliers |
| Layla Farouk Anchorlane | staff@retail-forecasting.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Forecasting**. The first sample already there is “Retail Forecasting record 1 · Omar Rahal · Anchorlane”.
3. The lead checks **Money · Anchorlane** and marks what was paid.
4. Crew changes go on **Crew · Doha**. Supplier changes go on **Suppliers · Retail Forecasting**.
5. The day closes with a line on **Diary · Anchorlane**.
6. Settings is where the owner changes the logo, the Qatar tax, or the QAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Anchorlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Anchorlane uses it for the desk assistant: draft a reply, summarize **Diary · Anchorlane**, or turn a retail note into a customer message in the language of Qatar.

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

Anchorlane uses it when a QAR document has to print in the script Doha actually uses. An invoice prefix `ANCH-0027`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Forecasting stay readable in the local script. A post, a knowledge article, or a record title from **Retail Forecasting** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Anchorlane in Doha
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in QAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Qatar and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

