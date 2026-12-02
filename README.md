# Stillminute

Stillminute records a sit: the minutes, the style, and whether the timer finished.

![List of Meditation Timer records in Stillminute](docs/screenshots/list.svg)

![New Sits form in Stillminute](docs/screenshots/form.svg)

![Pocket view of Stillminute](docs/screenshots/pocket.svg)

Stillminute is the Meditation Timer for a person in Taipei. The only working list in the admin is **Sits**. Records live in `sits`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Stillminute when they need minutes written down before the day moves on. Stillminute records a sit: the minutes, the style, and whether the timer finished. The city on the home page is Taipei because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Sits, and add a row. Each row is one meditation timer entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Stillminute screens, not a shared mock. The list shows saved rows. The form shows a new sits entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Minutes, Style, Finished, Note.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Minutes | `minutes` | int | free value |
| Style | `style` | select | breath, body, open |
| Finished | `finished` | bool | free value |
| Note | `note` | text | free value |

- **Minutes** (`minutes`) is the int a person fills when they are working in Stillminute. On the Sits screen it is not optional decoration. Example: 3.
- **Style** (`style`) is the select a person fills when they are working in Stillminute. On the Sits screen it is not optional decoration. Example: breath.
- **Finished** (`finished`) is the bool a person fills when they are working in Stillminute. On the Sits screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Stillminute. On the Sits screen it is not optional decoration. Example: Notes for note on record 1..

## A worked week

| Minutes | Style | Finished | Note |
| --- | --- | --- | --- |
| 3 | breath | yes | Notes for note on record 1. |
| 7 | body | no | Notes for note on record 2. |
| 11 | open | yes | Notes for note on record 3. |

Read the first row as a real entry a person in Taipei would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many sits rows exist.
3. Open **Sits**.
4. Create a row. Start with **Minutes**.
5. Fill Style, Finished, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Stillminute does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on meditation timer.

## Road ahead

- Export the `sits` table when a person asks for their own copy.
- Remind Taipei users the day before a dated **Style** falls due.
- Let two people share one Stillminute login without overwriting each other's last edit.
- Add a quiet weekly email that lists open sits rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

