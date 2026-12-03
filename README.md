# Vormlab: webshop voor een 3D-printbedrijf

Webshop op PHP + MySQL, lokaal draaiend met Laravel Herd. Website in het Nederlands.
Geen frameworks of externe libraries: PHP (PDO), HTML, CSS en JavaScript.

## Starten

1. Kopieer `config/config.example.php` naar `config/config.php` en vul de databasegegevens in.
2. Maak de database aan en vul de producten:
   ```bash
   php bin/setup.php
   ```
   Met `php bin/setup.php --fresh` wordt alles (ook gebruikers en bestellingen) gewist en opnieuw aangemaakt.
3. Open http://webshop3dprint.test (Herd serveert automatisch de map `public/`).

## Pagina's

| URL | Bestand | Inhoud |
| --- | --- | --- |
| `/` | `src/pages/home.php` | Homepage |
| `/shop` | `src/pages/shop.php` | Productoverzicht met zoeken, filters en sorteren |
| `/product/{slug}` | `src/pages/product.php` | Productdetail, kleur en aantal kiezen, in winkelwagen |
| `/winkelwagen` | `src/pages/cart.php` | Winkelwagen: aantallen wijzigen, verwijderen, totaal |
| `/afrekenen` | `src/pages/checkout.php` | Gegevens, verzending en betaling, bestelling plaatsen |
| `/bestelling/{nummer}` | `src/pages/order.php` | Bevestiging na het bestellen |
| `/inloggen`, `/registreren` | `src/pages/login.php`, `register.php` | Klantaccount |
| `/account` | `src/pages/account.php` | Bestellingen, gegevens en wachtwoord |
| `/account/bestellingen/{nummer}` | `src/pages/account-order.php` | Details van een bestelling |
| `/over-ons`, `/contact`, `/offerte` | `src/pages/…` | Informatie en formulieren |
| `/algemene-voorwaarden`, `/privacy`, `/retourneren` | `src/pages/legal-*.php` | Juridische pagina's |
| alles anders | `src/pages/404.php` | Pagina niet gevonden |

## Structuur

- `public/index.php`: front controller, stuurt elke URL naar de juiste pagina en controleert CSRF-tokens
- `public/assets/`: CSS, JS en afbeeldingen
- `src/pages/`: de pagina's
- `src/lib/`: logica
  - `catalog.php`: producten uit de database
  - `cart.php`: winkelwagen in de sessie, verzendkosten en totalen
  - `orders.php`: bestelling plaatsen (transactie, voorraadcontrole) en opvragen
  - `auth.php`: registreren, inloggen, uitloggen
  - `mailer.php`: orderbevestiging per e-mail
  - `http.php`: CSRF, meldingen, doorsturen, formulierhulp
- `src/includes/`: header, footer, productkaart, bestelling-overzicht
- `sql/schema.sql`: databaseschema
- `bin/setup.php`: installatiescript
- `config/`: instellingen (`config.php` staat niet in git)
- `storage/logs/`: lokaal worden e-mails hier in `mail.log` geschreven

## Hoe de winkel werkt

- **Winkelwagen**: opgeslagen in de PHP-sessie, werkt ook zonder account. Toevoegen gaat met JavaScript zonder herladen; zonder JavaScript werkt het als gewoon formulier.
- **Prijzen en voorraad** komen altijd uit de database. Bij het plaatsen van een bestelling worden de producten vergrendeld (`SELECT … FOR UPDATE`), wordt de voorraad gecontroleerd en verlaagd, allemaal in één transactie.
- **Verzending**: PostNL €4,95, gratis vanaf €50. Afhalen in Eindhoven is gratis.
- **Betalen** is een demo: iDEAL, op factuur of bij afhalen. Er wordt niet echt betaald.
- **Beveiliging**: prepared statements, CSRF-token op elk formulier, wachtwoorden met `password_hash`, nieuwe sessie-id na inloggen, maximaal 5 inlogpogingen per minuut.
- **E-mail**: met `'mail' => ['enabled' => true]` in `config/config.php` gaat de orderbevestiging via PHP `mail()`. Lokaal staat dit uit en komt de mail in `storage/logs/mail.log`.

## Nog te doen

- Beheeromgeving (`/admin`): bestellingen en producten beheren
- Contact- en offerteformulier op de server verwerken en mailen
- `sitemap.xml`, `robots.txt`, Schema.org-data, `og-image.png`
- Echte productfoto's in plaats van de SVG-illustraties
