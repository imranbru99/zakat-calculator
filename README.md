# Nisabcalc

Nisabcalc totals zakatable wealth for one hawl, the nisab you used, and the amount due at the customary two and a half percent.

![List in Nisabcalc](docs/screenshots/list.svg)

![Form in Nisabcalc](docs/screenshots/form.svg)

![Pocket view of Nisabcalc](docs/screenshots/pocket.svg)

Nisabcalc is a Islam desk for **Zakat Calculator**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Zakat** and **Households**.

## December 2026

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Nisabcalc, that week is not a banner. You open **Zakat** and write **Hawl** while the date is still true. Nisabcalc totals zakatable wealth for one hawl, the nisab you used, and the amount due at the customary two and a half percent.

## How it looks

The three pictures are this product. The list shows saved zakat rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Hawl | `hawl_label` | string | written by the steward |
| Due | `due_on` | date | written by the steward |
| Zakatable wealth | `wealth` | decimal | written by the steward |
| Nisab used | `nisab_used` | decimal | written by the steward |
| Zakat due | `zakat_due` | decimal | written by the steward |
| Paid | `paid` | bool | written by the steward |
| Madhhab | `madhhab` | select | hanafi, maliki, shafii, hanbali |
| Working notes | `working` | text | written by the steward |

**Hawl.** On the Zakat form this is the string a steward fills for Nisabcalc. A saved example from the seeder looks like: Hawl 1.

**Due.** On the Zakat form this is the date a steward fills for Nisabcalc. A saved example from the seeder looks like: 2026-12-02.

**Zakatable wealth.** On the Zakat form this is the decimal a steward fills for Nisabcalc. A saved example from the seeder looks like: 18.50.

**Nisab used.** On the Zakat form this is the decimal a steward fills for Nisabcalc. A saved example from the seeder looks like: 18.50.

**Zakat due.** On the Zakat form this is the decimal a steward fills for Nisabcalc. A saved example from the seeder looks like: 18.50.

**Paid.** On the Zakat form this is the bool a steward fills for Nisabcalc. A saved example from the seeder looks like: yes.

**Madhhab.** On the Zakat form this is the select a steward fills for Nisabcalc. A saved example from the seeder looks like: hanafi.

**Working notes.** On the Zakat form this is the text a steward fills for Nisabcalc. A saved example from the seeder looks like: Notes for working notes on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Hawl | Due | Zakatable wealth | Nisab used | Zakat due | Paid | Madhhab | Working notes |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Hawl 1 | 2026-12-02 | 18.50 | 18.50 | 18.50 | yes | hanafi | Notes for working notes on record 1. |
| Hawl 2 | 2026-12-03 | 36.50 | 36.50 | 36.50 | no | maliki | Notes for working notes on record 2. |
| Hawl 3 | 2026-12-04 | 54.50 | 54.50 | 54.50 | yes | shafii | Notes for working notes on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Zakat can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts zakat rows and households.
3. Open **Zakat**. Edit a seeded row or create one.
4. Fill Hawl, Due, Zakatable wealth, Nisab used, Zakat due, Paid, Madhhab, Working notes.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Nisabcalc does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `zakat_years` when a household asks for its own copy.
- Remind stewards the day before a dated **Due** falls due.
- Let two people edit the same Nisabcalc row without overwriting each other’s last note.
- Keep a weekly digest that lists open zakat rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

