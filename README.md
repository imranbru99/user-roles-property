# Keeltable

Open Keeltable when the portfolio in Warsaw needs User Roles Property handled beside payroll, vendors, and the week's cash.

![Dashboard of Keeltable](docs/screenshots/dashboard.svg)

User Roles Property is the real estate desk Keeltable runs in Warsaw, Poland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PLN. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Keeltable
- Admin at `/admin` with a dashboard that counts every book in PLN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KEEL-0437`
- Three roles: owner, lead, and floor
- Sample rows that name Keeltable and are not the rows of another app
- Chat on the public site
- Poland profile: PLN, VAT 23%, timezone Europe/Warsaw, locale pl_PL, address 537 Nowy Swiat
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Keeltable uses User Roles Property to keep the day's work in Warsaw: the main record, the people who pay, the money in PLN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KEEL-0437`

This copy is seeded for Poland (PLN, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Keeltable only.

## Books

### User Roles Property

Table `b0437_record`.

- **Property code** (`property_code`, string)
- **Address** (`address_line`, string)
- **Available** (`available_on`, date)
- **Keys ready** (`keys_ready`, bool)
- **Opened** (`opened_on`, date)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- User Roles Property record 1 · Elena Vogel Keeltable · Keeltable · 3543.00
- User Roles Property record 2 · Jonas Novak Keeltable · Keeltable · 3567.00
- User Roles Property record 3 · Ines Vogel Keeltable · Keeltable · 3591.00
- User Roles Property record 4 · Hugo Novak Keeltable · Keeltable · 3615.00

### Accounts · User Roles Property

Table `b0437_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Customer since** (`since_on`, date)
- **Window start** (`window_start`, datetime)
- **External reference** (`external_ref`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- User Roles Property party 1 · Greta Vogel Keeltable · Keeltable · 3554.00
- User Roles Property party 2 · Luca Novak Keeltable · Keeltable · 3578.00
- User Roles Property party 3 · Freya Vogel Keeltable · Keeltable · 3602.00
- User Roles Property party 4 · Mateo Novak Keeltable · Keeltable · 3626.00

### Money · Keeltable

Table `b0437_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- User Roles Property cash 1 · Clara Vogel Keeltable · Keeltable · 3565.00
- User Roles Property cash 2 · Soren Novak Keeltable · Keeltable · 3589.00
- User Roles Property cash 3 · Petra Vogel Keeltable · Keeltable · 3613.00
- User Roles Property cash 4 · Nolan Novak Keeltable · Keeltable · 3637.00

### Crew · Warsaw

Table `b0437_crew`.

- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- User Roles Property crew 1 · Elena Vogel Keeltable · Keeltable · 3576.00
- User Roles Property crew 2 · Jonas Novak Keeltable · Keeltable · 3600.00
- User Roles Property crew 3 · Ines Vogel Keeltable · Keeltable · 3624.00
- User Roles Property crew 4 · Hugo Novak Keeltable · Keeltable · 3648.00

### Suppliers · User Roles Property

Table `b0437_supply`.

- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- User Roles Property supply 1 · Greta Vogel Keeltable · Keeltable · 3587.00
- User Roles Property supply 2 · Luca Novak Keeltable · Keeltable · 3611.00
- User Roles Property supply 3 · Freya Vogel Keeltable · Keeltable · 3635.00
- User Roles Property supply 4 · Mateo Novak Keeltable · Keeltable · 3659.00

### Diary · Keeltable

Table `b0437_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- User Roles Property diary 1 · Clara Vogel Keeltable · Keeltable · 3598.00
- User Roles Property diary 2 · Soren Novak Keeltable · Keeltable · 3622.00
- User Roles Property diary 3 · Petra Vogel Keeltable · Keeltable · 3646.00
- User Roles Property diary 4 · Nolan Novak Keeltable · Keeltable · 3670.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Keeltable Owner | admin@example.com | password | Every book, settings, and users |
| Elena Vogel Keeltable | manager@user-roles-property.test | password | Money, crew, and suppliers |
| Jonas Novak Keeltable | staff@user-roles-property.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **User Roles Property**. The first sample already there is “User Roles Property record 1 · Elena Vogel Keeltable · Keeltable”.
3. The lead checks **Money · Keeltable** and marks what was paid.
4. Crew changes go on **Crew · Warsaw**. Supplier changes go on **Suppliers · User Roles Property**.
5. The day closes with a line on **Diary · Keeltable**.
6. Settings is where the owner changes the logo, the Poland tax, or the PLN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Keeltable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Keeltable uses it for the desk assistant: draft a reply, summarize **Diary · Keeltable**, or turn a real estate note into a customer message in the language of Poland.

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

Keeltable uses it when a PLN document has to print in the script Warsaw actually uses. An invoice prefix `KEEL-0437`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for User Roles Property stay readable in the local script. A post, a knowledge article, or a record title from **User Roles Property** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Keeltable in Warsaw
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in PLN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Poland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

