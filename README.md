<div align="center">

# 📚 Bookwise

**A book catalog with reviews, built in plain PHP.**<br>
Routing, validation, authentication, flash messages and models written by hand, with no framework.

[![Tests](https://github.com/bcampagnoli/bookwise/actions/workflows/tests.yml/badge.svg)](https://github.com/bcampagnoli/bookwise/actions/workflows/tests.yml)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?logo=sqlite&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38BDF8?logo=tailwindcss&logoColor=white)
![PHPUnit](https://img.shields.io/badge/tested_with-PHPUnit-3C9CD7)
![License](https://img.shields.io/badge/license-MIT-green)

<br>

<img src="docs/screenshots/home.png" alt="Book list with authors, years and star ratings" width="900">

</div>

---

## 📖 Table of contents

- [About](#-about)
- [Features](#-features)
- [Screenshots](#-screenshots)
- [How it works](#-how-it-works)
- [Technical highlights](#-technical-highlights)
- [Tech stack](#️-tech-stack)
- [Getting started](#-getting-started)
- [Tests](#-tests)
- [Project structure](#-project-structure)
- [Roadmap](#️-roadmap)
- [License](#-license)

---

## 💡 About

Bookwise is a small web app where people share books and review them. It was built **without a framework on purpose**, to practice what frameworks usually hide:

- how a **request** travels from the URL to a controller and a view;
- how **sessions, login and flash messages** work;
- how to **validate input** and protect forms, uploads and output.

The app has **no third-party PHP packages at runtime**. Composer is used only for class autoloading and for PHPUnit.

> This is a study and portfolio project. The interface is in Portuguese.

## ✨ Features

| | |
|---|---|
| 🔎 **Browse and search** | Anyone can list the books, search by title and read the reviews. |
| 👤 **Accounts** | Sign up, log in and log out, with hashed passwords. |
| 📕 **My books** | Logged-in users add books with title, author, description, year and an optional cover. |
| ⭐ **Reviews** | Rate a book from 1 to 5 and write a review. Each book shows its average rating. |
| ✅ **Form validation** | Reusable rules such as `required`, `min:8`, `between:1,5` and `unique:usuarios`. |

## 📸 Screenshots

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/book.png" alt="Book page with reviews and the review form"><p align="center"><sub><b>Book page</b> with reviews and the review form</sub></p></td>
    <td width="50%"><img src="docs/screenshots/my-books.png" alt="My books page with the new book form"><p align="center"><sub><b>My books</b>, with the form to add a new one</sub></p></td>
  </tr>
  <tr>
    <td colspan="2"><img src="docs/screenshots/login.png" alt="Login and sign-up forms showing validation errors"><p align="center"><sub><b>Login and sign-up</b>, with validation errors kept separate per form</sub></p></td>
  </tr>
</table>

## 🔄 How it works

Every request enters through `public/index.php`. The router turns the URL into a controller file, so `/meus-livros` runs `controllers/meus-livros.controller.php`.

```mermaid
sequenceDiagram
    autonumber
    actor U as User
    participant I as public/index.php
    participant R as routes.php
    participant C as Controller
    participant M as Model
    participant V as View

    U->>I: GET /livro?id=1
    I->>R: Autoload and session
    R->>C: livro.controller.php (or 404)
    C->>M: Livro::get(1)
    M-->>C: Livro object (or 404)
    C->>V: view('livro', data)
    V-->>U: Escaped HTML
    U->>R: POST /avaliacao-criar (through index.php)
    R->>R: Checks the CSRF token
    R->>C: avaliacao-criar.controller.php
    C->>C: Checks login and validates
    C-->>U: Redirect with a flash message
```

**Data model**

```mermaid
erDiagram
    USUARIOS ||--o{ LIVROS : adds
    USUARIOS ||--o{ AVALIACOES : writes
    LIVROS ||--o{ AVALIACOES : receives

    USUARIOS {
        int id
        string nome
        string email
        string senha
    }
    LIVROS {
        int id
        string titulo
        string autor
        text descricao
        int ano_de_lancamento
        string imagem
        int usuario_id
    }
    AVALIACOES {
        int id
        text avaliacao
        int nota
        int usuario_id
        int livro_id
    }
```

## 🧠 Technical highlights

Some decisions worth looking at in the code:

- **Small router, safe by default.** URLs map to controller files, and only lowercase letters and hyphens are accepted, so a URL can't point outside `controllers/`. The CSRF check also lives here, so every POST is covered, including future ones. → [`routes.php`](routes.php)
- **Uploads that can't become code.** The cover type is detected from the file's content, never from the name the user sent. The file gets a random name and an extension from a fixed list. → [`src/Imagem.php`](src/Imagem.php)
- **Validation with a rule syntax.** Rules are plain strings (`'nota' => ['required', 'between:1,5']`), each handled by one small method. → [`src/Validacao.php`](src/Validacao.php)
- **Ratings in the same query.** Each book's average and review count come from one SQL query with a join, which avoids an extra query per book. → [`src/Models/Livro.php`](src/Models/Livro.php)
- **Careful login.** The session ID changes after login, the password hash is not kept in the session, and the error message is the same whether or not the e-mail exists. → [`login.controller.php`](controllers/login.controller.php)
- **Tests against the real app.** The end-to-end tests start PHP's built-in server with a temporary database and use the site over HTTP. → [`tests/AplicacaoTest.php`](tests/AplicacaoTest.php)

## 🛠️ Tech stack

| Layer | Tools |
|---|---|
| **Backend** | PHP 8.3+, PDO, sessions |
| **Frontend** | PHP templates, Tailwind CSS (CDN) |
| **Database** | SQLite |
| **Quality** | PHPUnit 12, GitHub Actions (PHP 8.3 and 8.4) |

## 🚀 Getting started

**Requirements:** PHP 8.3+ (with `curl`, `fileinfo`, `mbstring` and `pdo_sqlite`) and [Composer](https://getcomposer.org).

```bash
git clone https://github.com/bcampagnoli/bookwise.git
cd bookwise

composer install
composer setup   # creates the database with demo data
composer start
```

Open **http://localhost:8888** and sign in with the demo account:

| E-mail | Password |
|---|---|
| `ana@example.com` | `Bookwise#123` |

The demo data has 2 users, 6 Brazilian classics and 7 reviews.

> [!TIP]
> To start over, delete `database/database.sqlite` and run `composer setup` again.

## ✅ Tests

```bash
composer test
```

The suite covers the validation rules and the main flows: sign-up, login, search, books, reviews and uploads. It also checks the security rules (CSRF, XSS, malicious uploads and access without login). It runs on **PHP 8.3 and 8.4** on every pull request and on every push to `master`.

## 📁 Project structure

```
public/            # Front controller and uploaded covers (the only public folder)
controllers/       # One file per route
src/
├── Models/        # Livro, Avaliacao, Usuario
├── Database.php   # Thin PDO wrapper
├── Flash.php      # One-time session messages
├── Imagem.php     # Cover validation and storage
└── Validacao.php  # Validation rules
views/             # PHP templates, partials and the layout
database/          # Schema and demo data script
tests/             # Unit and end-to-end tests
functions.php      # Helpers: view, auth, e, csrf_field…
routes.php         # Router
```

## 🗺️ Roadmap

- [ ] Edit and delete books
- [ ] Pagination
- [ ] One review per user for each book
- [ ] Login rate limiting

## 📄 License

Released under the [MIT License](LICENSE).

<div align="center">
<sub>Made by <a href="https://github.com/bcampagnoli">@bcampagnoli</a></sub>
</div>
