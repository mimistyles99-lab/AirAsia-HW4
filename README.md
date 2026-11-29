# AirAsia Rewards — HW4
Requires PHP 8+ with PDO SQLite. From project root run `php -S localhost:8000` and open login.php. The included database is initialized. To reset, remove rewards.db and execute schema.sql followed by seed.sql using SQLite.

Demo accounts: Admin `bsmith` / `mysecret`; Customer `pjones` / `acrobat`. Demo only. Existing five customer names and 20 cards are retained; the new schema has no email column. Starting points of 10,000 for seeded accounts and zero for new customers are assumptions.

| Use case | Page | Role |
|---|---|---|
| Login | login, authenticate | Both |
| List cards | card-list | Both |
| Card details | card-details | Both |
| Add card | card-add | Admin |
| Update card | card-update | Admin |
| Delete card | card-delete | Admin |
| Add customer | cust-add | Admin |
| Redeem | redeem, process-redemption | Both |
| Profile | customer-profile | Customer |
| Logout | logout | Both |

Run `php tests/validation-tests.php`. See test-report.md for remaining integration checks. Do not deploy this classroom demo publicly with default passwords.
