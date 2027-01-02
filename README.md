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
| Projects, with their numbers and links | Projects |
| Services for each kind of work | Services |
| Jobs and education. The timeline is drawn from the dates | Experience |
| Skills. The counts come from the projects and jobs you tag | Projects > Skills |
| Headlines, numbers, markets, certificates, test scores, portrait | Appearance > Customize > Portfolio > Homepage wording |
| Email, phone, LinkedIn, GitHub and the PDF | Appearance > Customize > Portfolio > Contact details and links |
| Messages from the contact form | Messages |

## Links for job applications

| Applying for | Send |
|---|---|
| Marketing | `/?for=marketing` |
| Web development | `/?for=web` |
| IT support | `/?for=it` |

## Update the PDF

1. Log in and open `/portfolio-print/`.
2. Print, choose **Save as PDF**, paper size A4, and turn on **Background graphics**.
3. Upload it under Appearance > Customize > Portfolio > Contact details and links > Portfolio PDF.

Lower Order numbers appear first. Give each project a featured image, ideally 1280 by 800 pixels.

## Where the code lives

`public/wp-content/themes/dominic-otieno/`

| Path | Job |
|---|---|
| `front-page.php`, `template-parts/` | Homepage, one file per section |
| `single-project.php`, `archive-project.php` | Project page and the full list at `/work/` |
| `inc/content-types.php` | Projects, services, experience and skills |
| `inc/portfolio-data.php` | Works out years, timeline positions and skill counts |
| `inc/print.php`, `print-portfolio.php` | The A4 version used for the PDF |
| `inc/settings.php` | Homepage wording and contact details |
| `inc/contact.php` | Contact form, spam checks and saved messages |
| `inc/seo.php` | Descriptions, sharing tags and structured data |
| `assets/css/main.css` | All styles. Colours for both themes are in section 1 and motion is in section 12 |
| `assets/js/main.js` | Theme button, role switch, timeline, skills, map and reveals |

## Before going live

- Set up authenticated (SMTP) email on the host, then send a real message through the form.
- If a page cache is used, keep its lifetime under 12 hours so the form's security token stays valid.
- Test the live homepage with Lighthouse and update the scores shown on it.
- Replace screenshots of project work with the original files.
- Move the sample post and sample page to the trash.

## Credits

Raleway is used under the SIL Open Font License (`assets/fonts/OFL.txt`).
