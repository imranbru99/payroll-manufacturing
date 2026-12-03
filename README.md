# Anchorhouse

Payroll Manufacturing is the operating desk Anchorhouse uses in Singapore for manufacturing work: customers, stock, money, and the people on the plant.

![Dashboard of Anchorhouse](docs/screenshots/dashboard.svg)

Payroll Manufacturing is the manufacturing desk Anchorhouse runs in Singapore, Singapore. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SGD. Tax is seeded as GST at 9%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Anchorhouse
- Admin at `/admin` with a dashboard that counts every book in SGD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ANCH-0177`
- Three roles: owner, lead, and floor
- Sample rows that name Anchorhouse and are not the rows of another app
- Chat on the public site
- Singapore profile: SGD, GST 9%, timezone Asia/Singapore, locale en_SG, address 277 Orchard Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Anchorhouse uses Payroll Manufacturing to keep the day's work in Singapore: the main record, the people who pay, the money in SGD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ANCH-0177`

This copy is seeded for Singapore (SGD, GST 9%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Anchorhouse only.

## Books

### Payroll Manufacturing

Table `b0177_record`.

- **Pay period** (`pay_period`, string)
- **Worker** (`worker_name`, string)
- **Hours** (`hours_worked`, decimal)
- **Machine** (`machine_code`, string)
- **Owner** (`owner_name`, string)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Payroll Manufacturing record 1 · Hana Tran Anchorhouse · Anchorhouse · 3403.00
- Payroll Manufacturing record 2 · Kenji Nguyen Anchorhouse · Anchorhouse · 3427.00
- Payroll Manufacturing record 3 · Mei Tran Anchorhouse · Anchorhouse · 3451.00
- Payroll Manufacturing record 4 · Sora Nguyen Anchorhouse · Anchorhouse · 3475.00

### Accounts · Payroll Manufacturing

Table `b0177_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Account note** (`account_note`, text)
- **Amount** (`money_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Payroll Manufacturing party 1 · Minh Tran Anchorhouse · Anchorhouse · 3414.00
- Payroll Manufacturing party 2 · Aya Nguyen Anchorhouse · Anchorhouse · 3438.00
- Payroll Manufacturing party 3 · Wei Tran Anchorhouse · Anchorhouse · 3462.00
- Payroll Manufacturing party 4 · Haruto Nguyen Anchorhouse · Anchorhouse · 3486.00

### Money · Anchorhouse

Table `b0177_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Payroll Manufacturing cash 1 · Linh Tran Anchorhouse · Anchorhouse · 3425.00
- Payroll Manufacturing cash 2 · Jiwoo Nguyen Anchorhouse · Anchorhouse · 3449.00
- Payroll Manufacturing cash 3 · An Tran Anchorhouse · Anchorhouse · 3473.00
- Payroll Manufacturing cash 4 · Riku Nguyen Anchorhouse · Anchorhouse · 3497.00

### Crew · Singapore

Table `b0177_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Payroll Manufacturing crew 1 · Hana Tran Anchorhouse · Anchorhouse · 3436.00
- Payroll Manufacturing crew 2 · Kenji Nguyen Anchorhouse · Anchorhouse · 3460.00
- Payroll Manufacturing crew 3 · Mei Tran Anchorhouse · Anchorhouse · 3484.00
- Payroll Manufacturing crew 4 · Sora Nguyen Anchorhouse · Anchorhouse · 3508.00

### Suppliers · Payroll Manufacturing

Table `b0177_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Payroll Manufacturing supply 1 · Minh Tran Anchorhouse · Anchorhouse · 3447.00
- Payroll Manufacturing supply 2 · Aya Nguyen Anchorhouse · Anchorhouse · 3471.00
- Payroll Manufacturing supply 3 · Wei Tran Anchorhouse · Anchorhouse · 3495.00
- Payroll Manufacturing supply 4 · Haruto Nguyen Anchorhouse · Anchorhouse · 3519.00

### Diary · Anchorhouse

Table `b0177_diary`.

- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Payroll Manufacturing diary 1 · Linh Tran Anchorhouse · Anchorhouse · 3458.00
- Payroll Manufacturing diary 2 · Jiwoo Nguyen Anchorhouse · Anchorhouse · 3482.00
- Payroll Manufacturing diary 3 · An Tran Anchorhouse · Anchorhouse · 3506.00
- Payroll Manufacturing diary 4 · Riku Nguyen Anchorhouse · Anchorhouse · 3530.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Anchorhouse Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tran Anchorhouse | manager@payroll-manufacturing.test | password | Money, crew, and suppliers |
| Kenji Nguyen Anchorhouse | staff@payroll-manufacturing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Payroll Manufacturing**. The first sample already there is “Payroll Manufacturing record 1 · Hana Tran Anchorhouse · Anchorhouse”.
3. The lead checks **Money · Anchorhouse** and marks what was paid.
4. Crew changes go on **Crew · Singapore**. Supplier changes go on **Suppliers · Payroll Manufacturing**.
5. The day closes with a line on **Diary · Anchorhouse**.
6. Settings is where the owner changes the logo, the Singapore tax, or the SGD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Anchorhouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Anchorhouse uses it for the desk assistant: draft a reply, summarize **Diary · Anchorhouse**, or turn a manufacturing note into a customer message in the language of Singapore.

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

Anchorhouse uses it when a SGD document has to print in the script Singapore actually uses. An invoice prefix `ANCH-0177`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Payroll Manufacturing stay readable in the local script. A post, a knowledge article, or a record title from **Payroll Manufacturing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Anchorhouse in Singapore
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in SGD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Singapore and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

