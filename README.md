# Bizspend

Bizspend logs a business expense with a vendor, a category, and a receipt flag.

![List of Expense Tracker Business records in Bizspend](docs/screenshots/list.svg)

![New Expenses form in Bizspend](docs/screenshots/form.svg)

![Pocket view of Bizspend](docs/screenshots/pocket.svg)

Bizspend is the Expense Tracker Business for a person in Accra. The only working list in the admin is **Expenses**. Records live in `biz_expenses`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Bizspend when they need vendor written down before the day moves on. Bizspend logs a business expense with a vendor, a category, and a receipt flag. The city on the home page is Accra because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Expenses, and add a row. Each row is one expense tracker business entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Bizspend screens, not a shared mock. The list shows saved rows. The form shows a new expenses entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Vendor, Amount, Category, Receipt filed.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Vendor | `vendor` | string | free value |
| Amount | `amount` | decimal | free value |
| Category | `category` | select | travel, supplies, rent, other |
| Receipt filed | `has_receipt` | bool | free value |

- **Vendor** (`vendor`) is the string a person fills when they are working in Bizspend. On the Expenses screen it is not optional decoration. Example: Vendor 1.
- **Amount** (`amount`) is the decimal a person fills when they are working in Bizspend. On the Expenses screen it is not optional decoration. Example: 18.50.
- **Category** (`category`) is the select a person fills when they are working in Bizspend. On the Expenses screen it is not optional decoration. Example: travel.
- **Receipt filed** (`has_receipt`) is the bool a person fills when they are working in Bizspend. On the Expenses screen it is not optional decoration. Example: yes.

## Sample entries

| Vendor | Amount | Category | Receipt filed |
| --- | --- | --- | --- |
| Vendor 1 | 18.50 | travel | yes |
| Vendor 2 | 36.50 | supplies | no |
| Vendor 3 | 54.50 | rent | yes |

Read the first row as a real entry a person in Accra would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many expenses rows exist.
3. Open **Expenses**.
4. Create a row. Start with **Vendor**.
5. Fill Amount, Category, Receipt filed.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Bizspend does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on expense tracker business.

## Later

- Export the `biz_expenses` table when a person asks for their own copy.
- Remind Accra users the day before a dated **Amount** falls due.
- Let two people share one Bizspend login without overwriting each other's last edit.
- Add a quiet weekly email that lists open expenses rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

