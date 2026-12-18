# Book Management System

A simple web app for managing books. Users can add, list, search, edit, and delete books, and organize them by category.

## Tech Stack
- PHP 8.2 (Apache)
- MySQL 8.0
- Docker and Docker Compose
- phpMyAdmin

## Setup
1. Clone the repo:
   git clone https://github.com/billy-jocson/book-management-group6.git
2. Go to the folder:
   cd book-management-group6
3. Copy the env file:
   cp .env.example .env
4. Start the app:
   docker compose up -d --build
5. Open the app at http://localhost:8080
6. Open phpMyAdmin at http://localhost:8081

## Features

### Homepage
![Homepage](docs/screenshots/home.jpg)

### Categories
![Categories](docs/screenshots/categories.jpg)

### Add Book
![Add Book](docs/screenshots/add-book.jpg)

### List Books
![List Books](docs/screenshots/list-books.jpg)

### Search / Filter
![Search Filter](docs/screenshots/search.jpg)

### Edit Book
![Edit Book](docs/screenshots/edit-book.jpg)

### Delete Book
![Delete Book](docs/screenshots/delete-book.jpg)

## Team Members
| Member | Role |
|---|---|
| Billy Jocson (#1) | Project Lead / Repo Maintainer |
| Crystel Labine | Database + DevOps |
| Billy Jocson (#3) | Backend A (Add book, List books) |
| Von Lagata | Backend B (Edit book, Delete book) |
| Jeremiah Jesalva | Frontend + QA + Docs |

## Merge Conflict Log
Von and I edited the same title line in `src/index.php`.
- Von changed it to "Book Management System".
- I changed it to "Library Book Manager".

Von's PR (#25) was merged first, so my PR (#24) had a conflict.

### Screenshot 1: Conflict
![Conflict](docs/screenshots/conflict-1.jpg)

### Screenshot 2: Resolved
![Resolved](docs/screenshots/conflict-2.jpg)

I fixed it locally by removing the conflict markers and keeping one title, then committed and pushed.