# Teamshare

Teamshare records a file shared with a team, the link label, and who shared it.

![List of File Sharing Team records in Teamshare](docs/screenshots/list.svg)

![New Shares form in Teamshare](docs/screenshots/form.svg)

![Pocket view of Teamshare](docs/screenshots/pocket.svg)

Teamshare is the File Sharing Team for a person in Colombo. The only working list in the admin is **Shares**. Records live in `shared_files`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Teamshare when they need file written down before the day moves on. Teamshare records a file shared with a team, the link label, and who shared it. The city on the home page is Colombo because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Shares, and add a row. Each row is one file sharing team entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Teamshare screens, not a shared mock. The list shows saved rows. The form shows a new shares entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: File, Team, Shared by, Date.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| File | `file_name` | string | free value |
| Team | `team` | string | free value |
| Shared by | `shared_by` | string | free value |
| Date | `on_date` | date | free value |

- **File** (`file_name`) is the string a person fills when they are working in Teamshare. On the Shares screen it is not optional decoration. Example: File 1.
- **Team** (`team`) is the string a person fills when they are working in Teamshare. On the Shares screen it is not optional decoration. Example: Team 1.
- **Shared by** (`shared_by`) is the string a person fills when they are working in Teamshare. On the Shares screen it is not optional decoration. Example: Shared by 1.
- **Date** (`on_date`) is the date a person fills when they are working in Teamshare. On the Shares screen it is not optional decoration. Example: 2026-12-02.

## Three saved records

| File | Team | Shared by | Date |
| --- | --- | --- | --- |
| File 1 | Team 1 | Shared by 1 | 2026-12-02 |
| File 2 | Team 2 | Shared by 2 | 2026-12-03 |
| File 3 | Team 3 | Shared by 3 | 2026-12-04 |

Read the first row as a real entry a person in Colombo would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many shares rows exist.
3. Open **Shares**.
4. Create a row. Start with **File**.
5. Fill Team, Shared by, Date.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Teamshare does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on file sharing team.

## What ships next

- Export the `shared_files` table when a person asks for their own copy.
- Remind Colombo users the day before a dated **Team** falls due.
- Let two people share one Teamshare login without overwriting each other's last edit.
- Add a quiet weekly email that lists open shares rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

