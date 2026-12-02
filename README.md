# Myday

Myday is a private daily list with a mood for the day and a personal stake, not a shared assignment.

![List of My Daily Tasks records in Myday](docs/screenshots/list.svg)

![New Mine form in Myday](docs/screenshots/form.svg)

![Pocket view of Myday](docs/screenshots/pocket.svg)

Myday is the My Daily Tasks for a person in Taipei. The only working list in the admin is **Mine**. Records live in `mine_tasks`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Myday when they need task written down before the day moves on. Myday is a private daily list with a mood for the day and a personal stake, not a shared assignment. The city on the home page is Taipei because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Mine, and add a row. Each row is one my daily tasks entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Myday screens, not a shared mock. The list shows saved rows. The form shows a new mine entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Task, Mood, Why I care, Done.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Task | `task` | string | free value |
| Mood | `mood` | select | heavy, even, light |
| Why I care | `stake` | string | free value |
| Done | `done` | bool | free value |
| Private note | `private_note` | text | free value |

- **Task** (`task`) is the string a person fills when they are working in Myday. On the Mine screen it is not optional decoration. Example: Task 1.
- **Mood** (`mood`) is the select a person fills when they are working in Myday. On the Mine screen it is not optional decoration. Example: heavy.
- **Why I care** (`stake`) is the string a person fills when they are working in Myday. On the Mine screen it is not optional decoration. Example: Why I care 1.
- **Done** (`done`) is the bool a person fills when they are working in Myday. On the Mine screen it is not optional decoration. Example: yes.
- **Private note** (`private_note`) is the text a person fills when they are working in Myday. On the Mine screen it is not optional decoration. Example: Notes for private note on record 1..

## Three saved records

| Task | Mood | Why I care | Done | Private note |
| --- | --- | --- | --- | --- |
| Task 1 | heavy | Why I care 1 | yes | Notes for private note on record 1. |
| Task 2 | even | Why I care 2 | no | Notes for private note on record 2. |
| Task 3 | light | Why I care 3 | yes | Notes for private note on record 3. |

Read the first row as a real entry a person in Taipei would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many mine rows exist.
3. Open **Mine**.
4. Create a row. Start with **Task**.
5. Fill Mood, Why I care, Done, Private note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Myday does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on my daily tasks.

## What ships next

- Export the `mine_tasks` table when a person asks for their own copy.
- Remind Taipei users the day before a dated **Mood** falls due.
- Let two people share one Myday login without overwriting each other's last edit.
- Add a quiet weekly email that lists open mine rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

