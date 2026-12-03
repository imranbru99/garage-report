# Sableloft

Garage Report is the operating desk Sableloft uses in Sao Paulo for automotive work: customers, stock, money, and the people on the garage.

![Dashboard of Sableloft](docs/screenshots/dashboard.svg)

Garage Report is the automotive desk Sableloft runs in Sao Paulo, Brazil. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BRL. Tax is seeded as ICMS at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Sableloft
- Admin at `/admin` with a dashboard that counts every book in BRL
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SABL-0745`
- Three roles: owner, lead, and floor
- Sample rows that name Sableloft and are not the rows of another app
- Chat on the public site
- Brazil profile: BRL, ICMS 18%, timezone America/Sao_Paulo, locale pt_BR, address 845 Avenida Paulista
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Sableloft uses Garage Report to keep the day's work in Sao Paulo: the main record, the people who pay, the money in BRL, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, ICMS, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SABL-0745`

This copy is seeded for Brazil (BRL, ICMS 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Sableloft only.

## Books

### Garage Report

Table `b0745_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Due** (`due_on`, date)
- **Priority** (`priority_band`, select)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Garage Report record 1 · Mateo Duarte Sableloft · Sableloft · 4595.00
- Garage Report record 2 · Sofia Cunha Sableloft · Sableloft · 4619.00
- Garage Report record 3 · Camila Duarte Sableloft · Sableloft · 4643.00
- Garage Report record 4 · Andre Cunha Sableloft · Sableloft · 4667.00

### Accounts · Garage Report

Table `b0745_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Due** (`due_on`, date)
- **Location** (`location_name`, string)
- **Amount** (`money_amount`, decimal)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Garage Report party 1 · Lucia Duarte Sableloft · Sableloft · 4606.00
- Garage Report party 2 · Diego Cunha Sableloft · Sableloft · 4630.00
- Garage Report party 3 · Valentina Duarte Sableloft · Sableloft · 4654.00
- Garage Report party 4 · Noah Cunha Sableloft · Sableloft · 4678.00

### Money · Sableloft

Table `b0745_cash`.

- **Payer** (`payer_name`, string)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Garage Report cash 1 · Isabella Duarte Sableloft · Sableloft · 4617.00
- Garage Report cash 2 · Leo Cunha Sableloft · Sableloft · 4641.00
- Garage Report cash 3 · Maya Duarte Sableloft · Sableloft · 4665.00
- Garage Report cash 4 · Owen Cunha Sableloft · Sableloft · 4689.00

### Crew · Sao Paulo

Table `b0745_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Garage Report crew 1 · Mateo Duarte Sableloft · Sableloft · 4628.00
- Garage Report crew 2 · Sofia Cunha Sableloft · Sableloft · 4652.00
- Garage Report crew 3 · Camila Duarte Sableloft · Sableloft · 4676.00
- Garage Report crew 4 · Andre Cunha Sableloft · Sableloft · 4700.00

### Suppliers · Garage Report

Table `b0745_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Garage Report supply 1 · Lucia Duarte Sableloft · Sableloft · 4639.00
- Garage Report supply 2 · Diego Cunha Sableloft · Sableloft · 4663.00
- Garage Report supply 3 · Valentina Duarte Sableloft · Sableloft · 4687.00
- Garage Report supply 4 · Noah Cunha Sableloft · Sableloft · 4711.00

### Diary · Sableloft

Table `b0745_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Garage Report diary 1 · Isabella Duarte Sableloft · Sableloft · 4650.00
- Garage Report diary 2 · Leo Cunha Sableloft · Sableloft · 4674.00
- Garage Report diary 3 · Maya Duarte Sableloft · Sableloft · 4698.00
- Garage Report diary 4 · Owen Cunha Sableloft · Sableloft · 4722.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Sableloft Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Duarte Sableloft | manager@garage-report.test | password | Money, crew, and suppliers |
| Sofia Cunha Sableloft | staff@garage-report.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Garage Report**. The first sample already there is “Garage Report record 1 · Mateo Duarte Sableloft · Sableloft”.
3. The lead checks **Money · Sableloft** and marks what was paid.
4. Crew changes go on **Crew · Sao Paulo**. Supplier changes go on **Suppliers · Garage Report**.
5. The day closes with a line on **Diary · Sableloft**.
6. Settings is where the owner changes the logo, the Brazil tax, or the BRL label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Sableloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Sableloft uses it for the desk assistant: draft a reply, summarize **Diary · Sableloft**, or turn a automotive note into a customer message in the language of Brazil.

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

Sableloft uses it when a BRL document has to print in the script Sao Paulo actually uses. An invoice prefix `SABL-0745`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Garage Report stay readable in the local script. A post, a knowledge article, or a record title from **Garage Report** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Sableloft in Sao Paulo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in BRL
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Brazil and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

