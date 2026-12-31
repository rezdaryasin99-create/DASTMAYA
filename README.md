# DASTMAYA

A website for DASTMAYA, a real estate office at 32 Park, Erbil, that buys and sells land and houses. It is built with Laravel and Blade, in Kurdish (Sorani), English and Arabic.

## The client and the problems

| Problem in the office | What the site does |
| --- | --- |
| A buyer asks for something that is not available. Weeks later it arrives, and nobody can tell the buyer. | Saves what the buyer wants and sends a Telegram message when a property fits. |
| Every offer from an owner is a sticker, and there are too many stickers. | Shows every offer on one property board, with its owner and its status. |
| People must visit the office to know what is for sale. | Everyone can search the available land and houses without an account. |
| Many customers do not use websites often. | Uses big pictures, few and simple words, one question at a time and a call button. |
| An old offer may already be sold somewhere else. | Reminds the office to ask the owner again after 30 days. |

## Interview and feedback notes

We asked the client, the owner of DASTMAYA, three questions. Rezdar wrote down the answers on 29 December 2026.

| Question | Answer |
| --- | --- |
| What was hard in the office before? | The stickers. Every offer from an owner was written on a sticker. |
| What do you like in the website? | The Telegram message that tells a buyer when a property fits. |
| What do you want to change? | Nothing. The client said the website is nice. |

## Setup

You need PHP 8.3 or newer (with the `gd` and `exif` extensions), Composer, Node.js and MySQL.

1. `git clone` this repository and open its folder.
2. `composer install`
3. `npm install`
4. Copy `.env.example` to `.env`, and write your MySQL details in it.
5. Make an empty MySQL database called `dastmaya`.
6. `php artisan key:generate`
7. `php artisan migrate --seed`
8. `php artisan storage:link`
9. `npm run build`
10. `php artisan serve`

For photos up to 4 MB, open `php.ini` (`php --ini` shows where it is) and set `upload_max_filesize=5M` and `post_max_size=30M`. Then start the site again.

Optional lines in `.env`:

- `DASTMAYA_CONTACT_NAME` and `DASTMAYA_PHONE` show the office contact on every page.
- `TELEGRAM_BOT_TOKEN` and `TELEGRAM_BOT_USERNAME` come from @BotFather in Telegram. To connect buyers, keep `php artisan telegram:listen` running.
- `DEMO_PASSWORD` is the password of the demo accounts. Without this line it is `password`. If the site goes online, put a long secret password here before you run the seeder, and also set `APP_ENV=production` and `APP_DEBUG=false`.
- `DASTMAYA_LANGUAGE` is the first language: `ckb` (Kurdish), `en` or `ar`. Without this line it is Kurdish.

Run the tests with `php artisan test`. They use a separate database in memory and never send a real message.

## Roles and demo accounts

On your own computer, the password of every demo account is `password`.

| Account | Role | Can do |
| --- | --- | --- |
| admin@example.com | Admin | Everything, also users and areas |
| agent@example.com | Agent | Owners, buyers and their own properties |
| customer@example.com | Customer | No office pages |
| No account | Visitor | See available properties, save a request |

The `role` middleware guards each group of pages. `PropertyPolicy` stops an agent from changing the property of another agent.

## Database diagram (ERD)

```mermaid
erDiagram
    USER ||--o{ PROPERTY : "looks after"
    OWNER ||--o{ PROPERTY : offers
    AREA ||--o{ PROPERTY : contains
    AREA |o--o{ BUYER_REQUEST : "wanted in"
    PROPERTY ||--o{ PROPERTY_IMAGE : has
    PROPERTY }o--o{ FEATURE : feature_property
    PROPERTY }o--o{ BUYER_REQUEST : "buyer_request_property (notified_at)"

    USER { string name  string email  string phone  string role }
    OWNER { string name  string phone }
    AREA { string name  string name_ku  string name_ar }
    FEATURE { string name }
    PROPERTY_IMAGE { int property_id  string path }
    PROPERTY { int agent_id  int area_id  int owner_id  text description  string type  string address  int size_m2  int street_width_m  int price  int bedrooms  int bathrooms  string status  datetime checked_at }
    BUYER_REQUEST { string name  string phone  string type  int area_id  int min_size_m2  int max_price  string language  string status  string telegram_token  int telegram_chat_id }
```

## Who built what

| Student | Parts |
| --- | --- |
| Rezdar Yasin Aziz | Login and roles, database, first design and three languages, owner and area pages, property board, buyer matching, Telegram messages, Today page |
| Balla Salar Kamal | Home page, search and property pages, photos, the form for visitors, menu and contact page, logo, new login page design |

Claude (AI) wrote most of the code. We copied each part, ran it, tested it and committed it. The details, and what we changed by hand, are in `AI_LOG.md`.
