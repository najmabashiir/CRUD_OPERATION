# PHP CRUD (XAMPP)

Place these files in `c:/xampp/htdocs/CRUD-Operations/` and open `http://localhost/CRUD-Operations/`.

Database setup (run in phpMyAdmin or MySQL CLI):

```sql
CREATE DATABASE IF NOT EXISTS `crud` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `crud`;
CREATE TABLE IF NOT EXISTS `user` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

Quick notes:
- DB connection is in `config.php` (host `127.0.0.1`, user `root`, empty password by default on XAMPP).
- Basic server-side validation and prepared statements are used.
- Next steps: add CSRF tokens, stronger validation, pagination, and search.
