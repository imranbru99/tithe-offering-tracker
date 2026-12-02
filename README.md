# Almsledger

Almsledger records a gift, the fund it entered, the Sunday it was given, and whether a receipt has gone out.

![List in Almsledger](docs/screenshots/list.svg)

![Form in Almsledger](docs/screenshots/form.svg)

![Pocket view of Almsledger](docs/screenshots/pocket.svg)

Almsledger is a Christianity desk for **Tithe and Offering Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Gifts** and **Households**.

## The work this week

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Almsledger, that week is not a banner. You open **Gifts** and write **Giver** while the date is still true. Almsledger records a gift, the fund it entered, the Sunday it was given, and whether a receipt has gone out.

## Screens

The three pictures are this product. The list shows saved gifts rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Giver | `giver_name` | string | written by the steward |
| Sunday | `given_on` | date | written by the steward |
| Fund | `fund_name` | select | general, mission, building, mercy |
| Amount | `amount` | decimal | written by the steward |
| Receipt sent | `receipt_sent` | bool | written by the steward |
| Method | `method` | select | cash, check, card |
| Memo | `memo` | text | written by the steward |

**Giver.** On the Gifts form this is the string a steward fills for Almsledger. A saved example from the seeder looks like: Giver 1.

**Sunday.** On the Gifts form this is the date a steward fills for Almsledger. A saved example from the seeder looks like: 2026-12-02.

**Fund.** On the Gifts form this is the select a steward fills for Almsledger. A saved example from the seeder looks like: general.

**Amount.** On the Gifts form this is the decimal a steward fills for Almsledger. A saved example from the seeder looks like: 18.50.

**Receipt sent.** On the Gifts form this is the bool a steward fills for Almsledger. A saved example from the seeder looks like: yes.

**Method.** On the Gifts form this is the select a steward fills for Almsledger. A saved example from the seeder looks like: cash.

**Memo.** On the Gifts form this is the text a steward fills for Almsledger. A saved example from the seeder looks like: Notes for memo on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Giver | Sunday | Fund | Amount | Receipt sent | Method | Memo |
| --- | --- | --- | --- | --- | --- | --- |
| Giver 1 | 2026-12-02 | general | 18.50 | yes | cash | Notes for memo on record 1. |
| Giver 2 | 2026-12-03 | mission | 36.50 | no | check | Notes for memo on record 2. |
| Giver 3 | 2026-12-04 | building | 54.50 | yes | card | Notes for memo on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Gifts can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts gifts rows and households.
3. Open **Gifts**. Edit a seeded row or create one.
4. Fill Giver, Sunday, Fund, Amount, Receipt sent, Method, Memo.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Almsledger does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `offering_gifts` when a household asks for its own copy.
- Remind stewards the day before a dated **Sunday** falls due.
- Let two people edit the same Almsledger row without overwriting each other’s last note.
- Keep a weekly digest that lists open gifts rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

