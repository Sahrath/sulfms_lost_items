# SULFMS — Lost Item Reporting & Management (Member 01)

PHP (PDO), MySQL, HTML, CSS, JavaScript — XAMPP.

## Pages
| File | Purpose |
| --- | --- |
| `lost_form.php` | Report a lost item (with image) |
| `my_lost_items.php` | List of your lost items |
| `view_lost.php` | Details, status update, delete |
| `edit_lost.php` | Edit a report |
| `lost_history.php` | Recovered / Closed items |

## Tables
`lost_items`, `lost_images`

## Run
1. Copy `sulfms_lost_items` to `C:\\xampp\\htdocs\\`.
2. Start Apache and MySQL.
3. In phpMyAdmin, import `database/schema.sql`.
4. Open `http://localhost/sulfms_lost_items/`.

DB settings: `config/database.php`. No login yet: `$_SESSION['user_id']`, default `1`.
