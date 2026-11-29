# HW4 test report
PHP syntax and standalone validation tests were run locally. PDO SQLite is unavailable in the local PHP runtime, so HTTP integration tests below are pending, not claimed as passes.

| ID | Steps | Expected | Actual / status |
|---|---|---|---|
| T09 | Login bsmith/mysecret | List and admin links | Not run / pending |
| T10 | Login pjones/acrobat | List and profile, no admin links | Not run / pending |
| T11 | Enter wrong password | Generic error | Not run / pending |
| T12 | Open card-list logged out | Redirect to login | Not run / pending |
| T13 | Customer opens card-add | 403 | Not run / pending |
| T14 | Admin creates unique customer | Confirmation, hashed password, account | Not run / pending |
| T15 | Customer redeems Amazon | Balance 7500 from 10000, one redemption | Not run / pending |
| T16 | Redeem card costing 10000 after T15 | Failure, no changes | Not run / pending |

HW3 regression: list/details/add/update/delete also pending browser verification. No integration defects or retests recorded yet.
