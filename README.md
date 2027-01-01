# Dominic Otieno portfolio

A custom WordPress theme for my portfolio. It needs no plugins, page builder or build step.

## Run it locally

Needs DDEV. From the project folder:

```bash
ddev start
ddev wp --path=/var/www/html/public core download        # first time only
ddev wp --path=/var/www/html/public core install --url=https://dominic-portfolio.ddev.site --title="Dominic Otieno" --admin_user=dominic --admin_email=you@example.com --skip-email   # first time only
ddev wp --path=/var/www/html/public theme activate dominic-otieno
ddev wp --path=/var/www/html/public rewrite structure '/%postname%/'
ddev wp --path=/var/www/html/public portfolio seed       # adds the starting content, safe to repeat
ddev launch
```

Emails sent locally are caught by Mailpit: `ddev mailpit`.

## Where to edit content

| What | Where in the dashboard |
|---|---|
| Projects | Projects |
| Services, and which half they belong to | Services |
| Jobs and education | Experience |
| Headline, about text, portrait, contact details | Appearance > Customize > Portfolio |
| Messages from the contact form | Messages |

Lower Order numbers appear first. A project needs a featured image: landscape images get a full-width row, and other shapes sit side by side.

## Where the code lives

`public/wp-content/themes/dominic-otieno/`

| Path | Job |
|---|---|
| `front-page.php`, `template-parts/` | Homepage, one file per section |
| `single-project.php`, `archive-project.php` | Project page and the full list at `/work/` |
| `inc/content-types.php` | Projects, services and experience |
| `inc/settings.php` | Homepage wording and contact details |
| `inc/contact.php` | Contact form, spam checks and saved messages |
| `inc/seo.php` | Descriptions, sharing tags and structured data |
| `assets/css/main.css` | All styles. Colours are in section 1 and motion is in section 7 |
| `assets/js/main.js` | Scroll reveals and the header line |

## Before going live

- Set up authenticated (SMTP) email on the host, then send a real message through the form.
- If a page cache is used, keep its lifetime under 12 hours so the form's security token stays valid.
- Replace screenshots of project work with the original files.
- Move the sample post and sample page to the trash.

## Credits

Raleway is used under the SIL Open Font License (`assets/fonts/OFL.txt`).
