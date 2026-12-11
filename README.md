# NEWS College News Management System

NEWS is a college project for publishing and browsing news. Visitors can explore published stories and search by title or content. Approved reporters write, edit, and manage their own stories through a dashboard. Administrators approve reporter registrations.

## Objectives

- Publish stories from a MySQL or MariaDB database using plain PHP.
- Give reporters a straightforward workflow for drafts, images, and publication.
- Show how sessions, prepared queries, ownership checks, and foreign keys support a web application.

## Features

- Homepage with a top headline, top stories across the three main categories, and latest news.
- Dedicated World, Sports, and Technology pages, plus an Environment section. Category pages include trending stories and topic links.
- Search by title or content, with result counts, optional category filtering, and sorting by relevance or date. Relevance places title matches first.
- Public articles with summaries, author names, publication dates, and optional images.
- Registration, login, logout, reporter approval, and a dashboard for each authorized role.
- Article creation, editing, draft and published states, image uploads, and confirmed deletion.
- Public pages show published stories only. Trending ranks published articles by page views, using publication date to break ties.

## Technologies

PHP 8.2 or newer with the `mysqli`, `mbstring`, and `fileinfo` extensions, MariaDB or MySQL, Apache through XAMPP, HTML, CSS, and JavaScript. The project includes Bootstrap 5.3.8 locally for offline demonstrations. [Bootstrap 5.3.8 release](https://blog.getbootstrap.com/2025/08/25/bootstrap-5-3-8/)

## Project structure

```text
news_project/
├── index.php                      Homepage
├── category_page.php              World and Environment news
├── sports_page.php                Sports news
├── tech_page.php                  Technology news
├── search_results.php             Published article search
├── article_page.php               Public article detail
├── media.php                      Image visibility and delivery
├── login.php / register.php       Account forms
├── *_process.php / logout.php     Account form handlers
├── admin_article_list.php         Reporter dashboard
├── add_edit_article_form.php      Article editor
├── save_article.php               Create and update handler
├── delete_article.php             Article deletion handler
├── reporter_approvals.php         Administrator dashboard
├── db.php / database.sql          Database connection, schema, and sample data
├── includes/                      Shared layout, authentication, and news functions
├── config/                        Example database configuration
├── tools/create_admin.php         Command-line account promotion
├── assets/                        Site styles, JavaScript, and Bootstrap
└── uploads/                       Uploaded images, served through media.php
```

The original homepage, category, search, and comma-named editor URLs still work. Navigation uses the current PHP routes.

## Install and run with XAMPP

1. Install XAMPP with Apache, PHP 8.2 or newer, and MariaDB. Place this folder at `C:\xampp\htdocs\news_project`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**. Ensure Apache permits `.htaccess` in `htdocs` and has `mod_rewrite` enabled. This lets the project block direct access to private files and support old URLs.
3. Open [phpMyAdmin](http://localhost/phpmyadmin/). On the server home page, choose **Import**, select `database.sql`, and run the import. The script creates `news_app`, three related tables, and ten articles marked **Sample content**.
4. For a stock XAMPP install, the project uses the local database at `127.0.0.1:3306`. If you use different settings, copy `config/local.example.php` to `config/local.php` and update the values. Keep the local configuration private.
5. Ensure Apache can write to the `uploads` directory. In `php.ini`, use an `upload_max_filesize` of at least `5M` and a larger `post_max_size` such as `8M`. Restart Apache after changing PHP settings.
6. Open [NEWS](http://localhost/news_project/). If you changed Apache's port, include it after localhost in both URLs.

The import is safe to repeat against this project's schema and leaves existing rows in place. If you already have an older `news_app` with a different structure, export it before making schema changes. To run this version alongside it, import a copy of `database.sql` with a different database name in its first two statements and set that name in `config/local.php`.

## Roles and demonstration accounts

| Role | Permissions |
| --- | --- |
| Guest | Browse and search published news. |
| Visitor | Browse published news and sign in or out. Visitor accounts are active after registration. |
| Reporter | After approval, sign in and create, edit, publish, or delete their own articles. |
| Administrator | Review and approve pending reporter accounts. |

1. Register a **Visitor** with an email address and password you choose. Use this visitor to demonstrate ordinary sign-in.
2. Register a second Visitor for the administrator. Open PowerShell in the project folder and promote that account using its registered email.
   ```powershell
   & 'C:/xampp/php/php.exe' tools/create_admin.php admin-demo@example.test
   ```
3. Register a **Media Reporter**. Sign in as the administrator, open **Dashboard**, and click **Approve** next to that reporter.
4. Sign out and sign in as the reporter. Open **Dashboard** and choose **Add New Article** to test the editor. There are no preset sign-in passwords.

## Demonstration checklist

- Open Home, World, Sports, and Tech. Follow a **Read More** link and verify the title, author, and publication date.
- Search for `cricket`, try a category filter, clear the query, and try a term that has no matches.
- Register a visitor and sign in. Check that the reporter dashboard is restricted.
- Register a reporter, confirm approval is required, approve the account from the administrator dashboard, and sign in as that reporter.
- Save a draft with a JPG, PNG, or WebP under 5 MB. Check that it appears in the dashboard and stays hidden from public search and article pages.
- Edit and publish the draft. Verify that the article and image appear in the correct category and search. Edit the summary and confirm the original image is retained.
- Use **Delete** and confirm the prompt on the test article. Check that its old public link returns a not-found page.
- At a narrow browser width, open the navigation menu, run a search, and check that cards stack vertically. Browse the dashboard on the same screen size.
- Run PHP syntax checks from the project folder.
  ```powershell
  Get-ChildItem -Recurse -File -Filter *.php | ForEach-Object { & 'C:/xampp/php/php.exe' -l $_.FullName }
  ```

## GitHub submission

Install Git for Windows if needed. From the project folder, initialize the repository and review the staged files. The ignore rules exclude local credentials, uploads, logs, and editor files. The SQL file creates sample articles without usable login credentials.

```powershell
git init -b main
git add .
git status --short
git diff --cached --stat
git commit -m "Complete NEWS college news management system"
```

When ready to publish, create an empty GitHub repository under your own account. Copy its HTTPS URL and use it in place of the example below. Submit the repository URL along with any materials required by your college.

```powershell
git remote add origin https://github.com/YOUR-ACCOUNT/news_project.git
git push -u origin main
```

## Future improvements

- Add editorial review and scheduled publication.
- Add pagination for larger search results and article lists.
- Offer read-only analytics and author-managed image captions.
- Add password resets and email notifications for reporter approvals.
