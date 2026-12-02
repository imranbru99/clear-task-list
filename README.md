# Clearlist

Clearlist holds only tasks with a visible next action. Vague tasks are sent back.

![List of Clear Task List records in Clearlist](docs/screenshots/list.svg)

![New Clear form in Clearlist](docs/screenshots/form.svg)

![Pocket view of Clearlist](docs/screenshots/pocket.svg)

Clearlist is the Clear Task List for a person in Auckland. The only working list in the admin is **Clear**. Records live in `clear_tasks`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Clearlist when they need task written down before the day moves on. Clearlist holds only tasks with a visible next action. Vague tasks are sent back. The city on the home page is Auckland because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Clear, and add a row. Each row is one clear task list entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Clearlist screens, not a shared mock. The list shows saved rows. The form shows a new clear entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Task, Next action, Clear enough, What is still vague.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Task | `task` | string | free value |
| Next action | `next_action` | string | free value |
| Clear enough | `clear` | bool | free value |
| What is still vague | `fog` | text | free value |

- **Task** (`task`) is the string a person fills when they are working in Clearlist. On the Clear screen it is not optional decoration. Example: Task 1.
- **Next action** (`next_action`) is the string a person fills when they are working in Clearlist. On the Clear screen it is not optional decoration. Example: Next action 1.
- **Clear enough** (`clear`) is the bool a person fills when they are working in Clearlist. On the Clear screen it is not optional decoration. Example: yes.
- **What is still vague** (`fog`) is the text a person fills when they are working in Clearlist. On the Clear screen it is not optional decoration. Example: Notes for what is still vague on record 1..

## Three saved records

| Task | Next action | Clear enough | What is still vague |
| --- | --- | --- | --- |
| Task 1 | Next action 1 | yes | Notes for what is still vague on record 1. |
| Task 2 | Next action 2 | no | Notes for what is still vague on record 2. |
| Task 3 | Next action 3 | yes | Notes for what is still vague on record 3. |

Read the first row as a real entry a person in Auckland would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many clear rows exist.
3. Open **Clear**.
4. Create a row. Start with **Task**.
5. Fill Next action, Clear enough, What is still vague.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Clearlist does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on clear task list.

## What ships next

- Export the `clear_tasks` table when a person asks for their own copy.
- Remind Auckland users the day before a dated **Next action** falls due.
- Let two people share one Clearlist login without overwriting each other's last edit.
- Add a quiet weekly email that lists open clear rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

