# A ka rrymë?

A web app where people in Kosovo can report a power outage in their neighbourhood and see when the power came back. Built with PHP and MySQL.

## What it does

- Shows 25 cities, and how many neighbourhoods in each have no power now
- Lets people report "Më iku rryma" (power is out) or "U kthye rryma" (power is back)
- Shows the last 7 days for each neighbourhood, hour by hour
- Counts all outages, the total time without power and the longest one

## How it works

- `qytetet`, `lagjet` and `nderprerjet` are the three tables in `database.sql`
- `veprimi.php` saves the reports with prepared statements
- A neighbourhood can have only one open outage at a time

## Run it on your computer

1. Install XAMPP and start Apache and MySQL
2. Copy this folder to `htdocs/a-ka-rryme`
3. Create a database named `a_ka_rryme` in phpMyAdmin
4. Check the port and user in `db.php` (this project uses port 3307)
5. Open `http://localhost/a-ka-rryme/instalo.php` once. It creates the tables

## Next steps

- Limit repeated reports, so nobody can send false ones
- Put the app online

## Note

A student project by [Ensar Rudi](https://github.com/EnsarRudi), built with help from Claude AI. Photo authors are listed in `autoret.php`.
