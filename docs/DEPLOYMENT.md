# Put the site live on cPanel

For `dominic.co.ke`. Allow about an hour, plus waiting time for the domain. Your local site stays untouched, so you can repeat any step.

You need: your domain login, your cPanel login and the local site running with `ddev start`.

## 1. Point the domain at your hosting

1. In cPanel, open **Domains > Create A New Domain**, enter `dominic.co.ke` and note the **Document Root** it shows. If this domain is the main one on the account, the folder is `public_html` and you can skip this.
2. Where you bought the domain, set its nameservers to the ones your host gave you.
3. Wait for it to take effect, from a few minutes to 48 hours. Check with:

```bash
dig +short dominic.co.ke
```

It should print your server’s address, which cPanel shows as **Shared IP Address**. If it prints nothing, wait longer.

## 2. Turn on HTTPS and check PHP

1. **SSL/TLS Status**: select `dominic.co.ke` and `www.dominic.co.ke`, then **Run AutoSSL**. It fails if step 1 hasn’t finished.
2. **Domains**: switch on **Force HTTPS Redirect**, once the padlock works.
3. **MultiPHP Manager** or **Select PHP Version**: choose PHP 8.4. 8.2 or 8.3 also work. Switch on `mysqli`, `mbstring`, `intl`, `gd` or `imagick`, `curl`, `zip` and `exif`.

## 3. Create an empty database

In **MySQL Databases** (or **Database Wizard**):

1. Create a database, such as `portfolio`. cPanel adds your account name in front.
2. Create a user with a long generated password, and keep it in your password manager.
3. Add the user to the database with **All Privileges**.

## 4. Export the local site

On your computer:

```bash
cd ~/projects/dominic-portfolio
ddev start
ddev wp --path=/var/www/html/public search-replace 'https://dominic-portfolio.ddev.site' 'https://dominic.co.ke' --all-tables --skip-columns=guid --export=/var/www/html/live.sql
cd public
zip -qr ../live-files.zip . -x wp-config.php -x wp-config-ddev.php -x '*.log'
cd ..
ls -lh live.sql live-files.zip
```

You should see two files. The first command writes the new address into the copy only, not into your local site. Git ignores both files. Never commit them: `live.sql` holds your login details and any messages.

If you see `zip: command not found`, run `sudo apt install zip`.

## 5. Upload

1. **File Manager**: open the document root from step 1. Upload `live-files.zip`, choose **Extract**, then delete the zip from the server.
2. Check that `wp-admin`, `wp-content` and `index.php` sit directly in that folder, and not inside another one.
3. **phpMyAdmin**: select the new database, open **Import**, choose `live.sql` and run it. You should see a list of tables starting with `wp_`.

## 6. Connect WordPress to the database

In File Manager, copy `wp-config-sample.php` to `wp-config.php` and edit it:

1. Fill in `DB_NAME`, `DB_USER` and `DB_PASSWORD` from step 3. Leave `DB_HOST` as `localhost`.
2. Replace the block of eight keys with a new set from <https://api.wordpress.org/secret-key/1.1/salt/>.
3. Keep `$table_prefix = 'wp_';`, or match the start of the table names you saw in phpMyAdmin.
4. Above the line `/* That's all, stop editing! */`, add:

```php
define( 'DISALLOW_FILE_EDIT', true );
define( 'WP_ENVIRONMENT_TYPE', 'production' );
```

5. Set the file’s permissions to `640`. If the site then shows an error, use `644`.

## 7. First visit

1. Open `https://dominic.co.ke/wp-admin/` and log in with your local username and password.
2. **Users > Profile**: change the password straight away to a long new one.
3. **Settings > Permalinks**: press **Save Changes**, even if nothing changed. This creates the rules that make project pages work.
4. **Settings > Reading**: make sure “Discourage search engines” is **not** ticked.
5. **Settings > General**: check the administration email.

## 8. Make the contact form’s email work

Many hosts switch off PHP’s own email, so the theme can send through a real mailbox.

1. **Email Accounts**: create `hello@dominic.co.ke`.
2. Open **Connect Devices** beside it and note the outgoing server and port, usually `mail.dominic.co.ke` and `465`.
3. Add this to `wp-config.php` on the server, above the same “stop editing” line:

```php
define( 'DOMINIC_SMTP_HOST', 'mail.dominic.co.ke' );
define( 'DOMINIC_SMTP_PORT', 465 );
define( 'DOMINIC_SMTP_USER', 'hello@dominic.co.ke' );
define( 'DOMINIC_SMTP_PASS', 'the mailbox password' );
```

4. **Email Deliverability**: press **Repair** if SPF or DKIM shows a problem.
5. Send yourself a message through the form. It should reach your inbox, and appear under **Messages** with **Emailed to you: Yes**.

If it says **No**, the message is still saved. Check the password first, then try port `587`.

To change the address that receives messages, go to **Appearance > Customize > Portfolio > Contact details and links**.

## 9. Final checks

- Open the homepage, one project, `/work/` and the PDF, on a phone as well.
- Open `https://dominic.co.ke/?for=marketing`.
- Run Lighthouse on the live address, and update the scores on the homepage if they differ.
- Add the site to [Google Search Console](https://search.google.com/search-console) and submit `https://dominic.co.ke/wp-sitemap.xml`.
- **Redirects** in cPanel: send `dom.mactechdesignhub.co.ke` to `https://dominic.co.ke` permanently (301).
- **Backup**: download a full backup, and repeat monthly and before updates.
- If your host has a page cache, keep its lifetime under 12 hours so the form keeps working.
- Delete `live.sql` and `live-files.zip` from your computer.

## After launch

Edit words, projects and settings on the live site only. Importing your local database again would erase live messages and edits.

Theme changes still start locally, go through a pull request, and then reach the server in one of two ways:

- **By hand:** zip the `dominic-otieno` folder, then **Appearance > Themes > Add New > Upload Theme** and choose to replace the current version.
- **From GitHub:** run the **Deploy theme** action. To set it up:
  1. In cPanel, open **FTP Accounts** and create an account whose directory is exactly `…/wp-content/themes/dominic-otieno`. It then can’t touch anything else.
  2. In GitHub, open **Settings > Secrets and variables > Actions** and add `FTP_SERVER`, `FTP_USERNAME` and `FTP_PASSWORD`.
  3. Open **Actions > Deploy theme > Run workflow**.

## If something goes wrong

| You see | Likely reason |
|---|---|
| “Error establishing a database connection” | A name or password in `wp-config.php` is wrong, or the user wasn’t added to the database |
| The WordPress installation screen | `$table_prefix` doesn’t match the tables, or the import didn’t finish |
| The homepage works but projects show “not found” | Save the permalinks again (step 7) |
| A blank page or error 500 | PHP is older than 8.1, or a permission is wrong. Look in **Errors** in cPanel |
| It sends you to `ddev.site` | The export was made without the address change. Repeat step 4 and import again |
| Import file too large | Compress `live.sql` to `.zip` and import that |
