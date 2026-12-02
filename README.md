# Rehatabit

Rehatabit checks one daily practice from your rehat, the streak, and the day you missed it.

![List in Rehatabit](docs/screenshots/list.svg)

![Form in Rehatabit](docs/screenshots/form.svg)

![Pocket view of Rehatabit](docs/screenshots/pocket.svg)

Rehatabit is a Sikhism desk for **Sikh Habit Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Rehat** and **Families**.

## Why it exists now

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Rehatabit, that week is not a banner. You open **Rehat** and write **Practice** while the date is still true. Rehatabit checks one daily practice from your rehat, the streak, and the day you missed it.

## Pictures

The three pictures are this product. The list shows saved rehat rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Practice | `practice_name` | string | written by the steward |
| Day | `checked_on` | date | written by the steward |
| Kept | `kept` | bool | written by the steward |
| Streak | `streak` | int | written by the steward |
| Missed | `missed` | bool | written by the steward |
| Limb | `limb` | select | nitnem, seva, simran, honest_work, sharing |
| Note | `note` | text | written by the steward |

**Practice.** On the Rehat form this is the string a steward fills for Rehatabit. A saved example from the seeder looks like: Practice 1.

**Day.** On the Rehat form this is the date a steward fills for Rehatabit. A saved example from the seeder looks like: 2026-12-02.

**Kept.** On the Rehat form this is the bool a steward fills for Rehatabit. A saved example from the seeder looks like: yes.

**Streak.** On the Rehat form this is the int a steward fills for Rehatabit. A saved example from the seeder looks like: 3.

**Missed.** On the Rehat form this is the bool a steward fills for Rehatabit. A saved example from the seeder looks like: yes.

**Limb.** On the Rehat form this is the select a steward fills for Rehatabit. A saved example from the seeder looks like: nitnem.

**Note.** On the Rehat form this is the text a steward fills for Rehatabit. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Practice | Day | Kept | Streak | Missed | Limb | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Practice 1 | 2026-12-02 | yes | 3 | yes | nitnem | Notes for note on record 1. |
| Practice 2 | 2026-12-03 | no | 7 | no | seva | Notes for note on record 2. |
| Practice 3 | 2026-12-04 | yes | 11 | yes | simran | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Rehat can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts rehat rows and families.
3. Open **Rehat**. Edit a seeded row or create one.
4. Fill Practice, Day, Kept, Streak, Missed, Limb, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## What it will not decide

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Rehatabit does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `rehat_checks` when a household asks for its own copy.
- Remind stewards the day before a dated **Day** falls due.
- Let two people edit the same Rehatabit row without overwriting each other’s last note.
- Keep a weekly digest that lists open rehat rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

