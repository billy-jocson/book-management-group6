# PLAN.md: Book Management System

**Group name:** Group 6
**Repository:** `book-management-group1`
**Tech stack:** PHP 8.x (Apache), MySQL 8.x, Docker + Docker Compose
**Tools:** Git, GitHub (Issues, Projects, Pull Requests)

## Team Members

| #   | Member           | GitHub username         | Role                                         |
| --- | ---------------- | ----------------------- | -------------------------------------------- |
| 1   | Billy Jocson     | billy-jocson            | Project Lead / Repo Maintainer               |
| 2   | Crystel Labine   | labine_cjade            | Database Engineer + DevOps / Docker Engineer |
| 3   | Billy Jocson     | billy-jocson            | Backend Developer A                          |
| 4   | Von Lagata       | VonLagata               | Backend Developer B                          |
| 5   | Jeremiah Jesalva | jeremiahjesalva33-pixel | Frontend / UI Developer + QA / Documentation |

## Task Distribution Plan

| Member name      | Role                           | Assigned tasks / features                                                                                   | Branch name(s)                                   | Target date |
| ---------------- | ------------------------------ | ----------------------------------------------------------------------------------------------------------- | ------------------------------------------------ | ----------- |
| Billy Jocson     | Project Lead / Repo Maintainer | Repo setup, collaborators, branch protection, Issues, Projects board, PLAN.md, Categories (add / list)      | `feature/categories`                             | 13/12/2026  |
| Crystel Labine   | Database + DevOps              | Dockerfile, docker-compose.yml, .env.example, `database/init.sql` (tables + seed data), `src/config/db.php` | `feature/docker`, `feature/database`             | 13/12/2026  |
| Billy Jocson     | Backend Developer A            | Add book, List books                                                                                        | `feature/add-book`, `feature/list-books`         | 14/12/2026  |
| Von Lagata       | Backend Developer B            | Edit book, Delete book (with confirmation prompt)                                                           | `feature/edit-book`, `feature/delete-book`       | 15/12/2026  |
| Jeremiah Jesalva | Frontend + QA + Docs           | Search / filter, CSS, form validation, QA testing, README                                                   | `feature/search`, `feature/ui`, `feature/readme` | 16/12/2026  |

## GitHub Issues

| Issue                                    | Assignee          |
| ---------------------------------------- | ----------------- |
| Docker setup                             | Crystel Labine    |
| Database schema + seed data + connection | Crystel Labine    |
| Categories add / list                    | Billy Jocson (#1) |
| Add book                                 | Billy Jocson (#3) |
| List books                               | Billy Jocson (#3) |
| Edit book                                | Von Lagata        |
| Delete book with confirmation            | Von Lagata        |
| Search / filter                          | Jeremiah Jesalva  |
| CSS + form validation                    | Jeremiah Jesalva  |
| README + QA testing                      | Jeremiah Jesalva  |

## Team Agreements

- **Branch naming:** `feature/<short-name>` and `fix/<short-name>` (example: `feature/add-book`)
- **Commit message format:** short, verb-first message (example: `Add search by author on book list`)
- **Review rule:** every Pull Request needs at least 1 approval from another member before merging
- **No direct pushes to `main`.** All changes go through a Pull Request.
- **Merge method:** "Create a merge commit" (not squash), then delete the branch after merging
- **Pull Request description:** include `Closes #<issue-number>` and a screenshot if the change is visible
- **Board workflow:** To Do, In Progress, In Review, Done. Move your own card at each stage.
- **Database access:** PDO prepared statements for all queries
- **Secrets:** never commit `.env` or real passwords. Commit only `.env.example`.
- **Communication:** group chat for daily updates, plus a meeting before each deadline

## Review Rotation

| Reviewer              | Reviews PRs of        |
| --------------------- | --------------------- |
| Crystel Labine (#2)   | Billy Jocson (#1)     |
| Billy Jocson (#3)     | Crystel Labine (#2)   |
| Von Lagata (#4)       | Billy Jocson (#3)     |
| Jeremiah Jesalva (#5) | Von Lagata (#4)       |
| Billy Jocson (#1)     | Jeremiah Jesalva (#5) |

## Order of Work

1. Billy #1 creates the repo, protects `main` and creates Issues and the board.
2. Crystel merges Docker and database first. Everyone pulls `main` and runs `docker compose up -d --build`.
3. Categories, add book and edit book are built in parallel.
4. List books is merged before Jeremiah starts the search / filter branch (both edit `books/index.php`).
5. Delete book, CSS and validation follow.
6. Merge conflict exercise: Von and Jeremiah, documented in the README under "Merge Conflict Log".
7. README, QA testing, bug fixes and the final check before the lab.
