# Vormlab: webshop voor een 3D-printbedrijf

Webshop op PHP + MySQL, lokaal draaiend met Laravel Herd. Website in het Nederlands.

## Starten

1. Kopieer `config/config.example.php` naar `config/config.php` en vul de databasegegevens in.
2. Importeer `sql/schema.sql` via phpMyAdmin (nodig voor de backend).
3. Open http://webshop3dprint.test (Herd serveert automatisch de map `public/`).

## Pagina's

| URL | Bestand | Inhoud |
| --- | --- | --- |
| `/` | `src/pages/home.php` | Homepage: hero, diensten, populaire producten, werkwijze |
| `/shop` | `src/pages/shop.php` | Productoverzicht met zoeken, filters (categorie, prijs, materiaal) en sorteren |
| `/product/{slug}` | `src/pages/product.php` | Productdetail met kleuren, materiaal, afmetingen |
| `/over-ons` | `src/pages/over-ons.php` | Wie zijn we, diensten, materialen, waarom Vormlab |
| `/contact` | `src/pages/contact.php` | Contactformulier met validatie |
| `/offerte` | `src/pages/offerte.php` | Offerte aanvragen met upload van STL/3MF |

## Structuur

- `public/index.php`: front controller, stuurt elke URL naar de juiste pagina in `src/pages/`
- `public/assets/`: CSS, JS en afbeeldingen
- `src/pages/`: de pagina's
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
