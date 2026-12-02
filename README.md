# Referrallog

Referrallog names who referred, who arrived, and whether you thanked them.

![List of Referral Tracker records in Referrallog](docs/screenshots/list.svg)

![New Referrals form in Referrallog](docs/screenshots/form.svg)

![Pocket view of Referrallog](docs/screenshots/pocket.svg)

Referrallog is the Referral Tracker for a person in Kampala. The only working list in the admin is **Referrals**. Records live in `referrals`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Referrallog when they need referrer written down before the day moves on. Referrallog names who referred, who arrived, and whether you thanked them. The city on the home page is Kampala because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Referrals, and add a row. Each row is one referral tracker entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Referrallog screens, not a shared mock. The list shows saved rows. The form shows a new referrals entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Referrer, Arrived, Date, Thanked.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Referrer | `referrer` | string | free value |
| Arrived | `arrived` | string | free value |
| Date | `on_date` | date | free value |
| Thanked | `thanked` | bool | free value |

- **Referrer** (`referrer`) is the string a person fills when they are working in Referrallog. On the Referrals screen it is not optional decoration. Example: Referrer 1.
- **Arrived** (`arrived`) is the string a person fills when they are working in Referrallog. On the Referrals screen it is not optional decoration. Example: Arrived 1.
- **Date** (`on_date`) is the date a person fills when they are working in Referrallog. On the Referrals screen it is not optional decoration. Example: 2026-12-02.
- **Thanked** (`thanked`) is the bool a person fills when they are working in Referrallog. On the Referrals screen it is not optional decoration. Example: yes.

## Three saved records

| Referrer | Arrived | Date | Thanked |
| --- | --- | --- | --- |
| Referrer 1 | Arrived 1 | 2026-12-02 | yes |
| Referrer 2 | Arrived 2 | 2026-12-03 | no |
| Referrer 3 | Arrived 3 | 2026-12-04 | yes |

Read the first row as a real entry a person in Kampala would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many referrals rows exist.
3. Open **Referrals**.
4. Create a row. Start with **Referrer**.
5. Fill Arrived, Date, Thanked.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Referrallog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on referral tracker.

## What ships next

- Export the `referrals` table when a person asks for their own copy.
- Remind Kampala users the day before a dated **Arrived** falls due.
- Let two people share one Referrallog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open referrals rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

