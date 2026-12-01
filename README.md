# Vormlab: webshop voor een 3D-printbedrijf

Webshop op PHP + MySQL (XAMPP). Website in het Nederlands.

## Starten

1. Kopieer `config/config.example.php` naar `config/config.php` en vul de databasegegevens in.
2. Importeer `sql/schema.sql` via phpMyAdmin (nodig voor de backend).
3. Open http://localhost/web/webshop3Dprint/public/

## Pagina's

| URL | Bestand | Inhoud |
| --- | --- | --- |
| `/` | `public/index.php` | Homepage: hero, diensten, populaire producten, werkwijze |
| `/shop` | `public/shop.php` | Productoverzicht met zoeken, filters (categorie, prijs, materiaal) en sorteren |
| `/product/{slug}` | `public/product.php` | Productdetail met kleuren, materiaal, afmetingen |
| `/over-ons` | `public/over-ons.php` | Wie zijn we, diensten, materialen, waarom Vormlab |
| `/contact` | `public/contact.php` | Contactformulier met validatie |
| `/offerte` | `public/offerte.php` | Offerte aanvragen met upload van STL/3MF |

## Structuur

- `public/`: wat in de browser opent (pagina's, `assets/`, `.htaccess` voor nette URL's)
- `src/bootstrap.php`: helpers (`url()`, `e()`, `price()`)
- `src/data/products.php`: tijdelijke productdata (later uit de database)
- `src/includes/`: header, footer, productkaart, SVG-productafbeeldingen
- `config/`: instellingen (`config.php` staat niet in git)
- `sql/`: databaseschema

## Nog te doen

- Backend: formulieren verwerken en per e-mail versturen, uploads opslaan
- Producten uit de database halen
- `sitemap.xml`, `robots.txt`, Schema.org-data, `og-image.png`
- Echte productfoto's in plaats van de SVG-illustraties
