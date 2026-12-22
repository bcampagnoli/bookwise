# Bookwise 📚

[![Tests](https://github.com/bcampagnoli/bookwise/actions/workflows/tests.yml/badge.svg)](https://github.com/bcampagnoli/bookwise/actions/workflows/tests.yml)
![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
[![License: MIT](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

A book catalog with reviews, written in plain PHP. Routing, validation, flash
messages, authentication and models are all built by hand, with no framework,
to practice what frameworks usually hide. The interface is in Portuguese.

![Book list with covers, authors and star ratings](docs/screenshots/home.png)

## Features

- Browse and search books by title
- Sign up, log in and log out
- Add your own books, with an optional cover image
- Rate books from 1 to 5 and write reviews

![Book page with its reviews](docs/screenshots/book.png)

## Getting started

You need PHP 8.3+ with the `curl`, `fileinfo`, `mbstring` and `pdo_sqlite`
extensions, and [Composer](https://getcomposer.org).

```bash
git clone https://github.com/bcampagnoli/bookwise.git
cd bookwise
composer install
composer setup   # creates the SQLite database with demo data
composer start   # http://localhost:8888
```

Log in with the demo account `ana@example.com` and password `Bookwise#123`.

To start over, delete `database/database.sqlite` and run `composer setup` again.

## How it works

Every request goes through `public/index.php`, and `routes.php` maps the URL to
a file: `/meus-livros` runs `controllers/meus-livros.controller.php`.

```
public/        Front controller and uploaded covers (the only public folder)
controllers/   One file per route
src/           Database, Validacao, Flash, Imagem and the models
views/         PHP templates
database/      Schema and demo data script
tests/         Unit and end-to-end tests
```

### Security

- Prepared statements for all user input
- Output escaped with `e()` against XSS
- CSRF token required on every POST ([`routes.php`](routes.php))
- Uploads checked by content, with a generated name and extension
  ([`src/Imagem.php`](src/Imagem.php))
- Passwords hashed with `password_hash`, and a new session ID after login

## Tests

```bash
composer test
```

The end-to-end tests start PHP's built-in server with a temporary database and
use the app over HTTP. GitHub Actions runs everything on PHP 8.3 and 8.4.

## Possible improvements

- Edit and delete books
- Pagination
- Login rate limiting

## License

[MIT](LICENSE)

## Author

Developed by Bruno Campagnoli as a study and portfolio project.
