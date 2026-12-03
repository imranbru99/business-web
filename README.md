# Silverwest

Business Web at Silverwest is how a Austin desk opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Silverwest](docs/screenshots/dashboard.svg)

Business Web is the local business desk Silverwest runs in Austin, United States. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in USD. Tax is seeded as Sales tax at 8.25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Silverwest
- Admin at `/admin` with a dashboard that counts every book in USD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SILV-0972`
- Three roles: owner, lead, and floor
- Sample rows that name Silverwest and are not the rows of another app
- Chat on the public site
- United States profile: USD, Sales tax 8.25%, timezone America/Chicago, locale en_US, address 1072 Congress Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Silverwest uses Business Web to keep the day's work in Austin: the main record, the people who pay, the money in USD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Sales tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SILV-0972`

This copy is seeded for United States (USD, Sales tax 8.25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Silverwest only.

## Books

### Business Web

Table `b0972_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Owner** (`owner_name`, string)
- **Channel** (`channel_name`, string)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Business Web record 1 · Mateo Costa Silverwest · Silverwest · 4108.00
- Business Web record 2 · Sofia Almeida Silverwest · Silverwest · 4132.00
- Business Web record 3 · Camila Costa Silverwest · Silverwest · 4156.00
- Business Web record 4 · Andre Almeida Silverwest · Silverwest · 4180.00

### Accounts · Business Web

Table `b0972_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Location** (`location_name`, string)
- **Handler** (`handler_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Business Web party 1 · Lucia Costa Silverwest · Silverwest · 4119.00
- Business Web party 2 · Diego Almeida Silverwest · Silverwest · 4143.00
- Business Web party 3 · Valentina Costa Silverwest · Silverwest · 4167.00
- Business Web party 4 · Noah Almeida Silverwest · Silverwest · 4191.00

### Money · Silverwest

Table `b0972_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Business Web cash 1 · Isabella Costa Silverwest · Silverwest · 4130.00
- Business Web cash 2 · Leo Almeida Silverwest · Silverwest · 4154.00
- Business Web cash 3 · Maya Costa Silverwest · Silverwest · 4178.00
- Business Web cash 4 · Owen Almeida Silverwest · Silverwest · 4202.00

### Crew · Austin

Table `b0972_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Business Web crew 1 · Mateo Costa Silverwest · Silverwest · 4141.00
- Business Web crew 2 · Sofia Almeida Silverwest · Silverwest · 4165.00
- Business Web crew 3 · Camila Costa Silverwest · Silverwest · 4189.00
- Business Web crew 4 · Andre Almeida Silverwest · Silverwest · 4213.00

### Suppliers · Business Web

Table `b0972_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Business Web supply 1 · Lucia Costa Silverwest · Silverwest · 4152.00
- Business Web supply 2 · Diego Almeida Silverwest · Silverwest · 4176.00
- Business Web supply 3 · Valentina Costa Silverwest · Silverwest · 4200.00
- Business Web supply 4 · Noah Almeida Silverwest · Silverwest · 4224.00

### Diary · Silverwest

Table `b0972_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Business Web diary 1 · Isabella Costa Silverwest · Silverwest · 4163.00
- Business Web diary 2 · Leo Almeida Silverwest · Silverwest · 4187.00
- Business Web diary 3 · Maya Costa Silverwest · Silverwest · 4211.00
- Business Web diary 4 · Owen Almeida Silverwest · Silverwest · 4235.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Silverwest Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Costa Silverwest | manager@business-web.test | password | Money, crew, and suppliers |
| Sofia Almeida Silverwest | staff@business-web.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Web**. The first sample already there is “Business Web record 1 · Mateo Costa Silverwest · Silverwest”.
3. The lead checks **Money · Silverwest** and marks what was paid.
4. Crew changes go on **Crew · Austin**. Supplier changes go on **Suppliers · Business Web**.
5. The day closes with a line on **Diary · Silverwest**.
6. Settings is where the owner changes the logo, the United States tax, or the USD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Silverwest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Silverwest uses it for the desk assistant: draft a reply, summarize **Diary · Silverwest**, or turn a local business note into a customer message in the language of United States.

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

Silverwest uses it when a USD document has to print in the script Austin actually uses. An invoice prefix `SILV-0972`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Web stay readable in the local script. A post, a knowledge article, or a record title from **Business Web** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Silverwest in Austin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in USD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United States and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

