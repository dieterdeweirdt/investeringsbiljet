# Investeringsbiljet

Dynamisch biljet als SVG. De gegevens komen uit de link:

`https://dieterdeweirdt.github.io/investeringsbiljet/biljet.svg#bedrag=1000&project=Projectnaam&klant=Naam`

- `bedrag` kiest het dier en de kleur (grenzen: `vanaf` in `biljet.svg`)
- `project` en `klant` moeten URL-encoded zijn
- `id` is optioneel en houdt de kleine details van een biljet vast

Alles na `#` blijft in de browser en gaat niet naar de server.

| Vanaf | Dier |
|---|---|
| € 500 | Uil |
| € 1.000 | Kat |
| € 1.500 | Hond |
| € 2.500 | Vos |
| € 5.000 | Eend |
| € 10.000 | Leeuw |

## Als afbeelding (Slack, mail)

Slack toont geen SVG. De map `php` maakt van dezelfde gegevens een jpg. Zet de volledige map op een
hosting met PHP 7.4 of hoger en GD met FreeType:

`https://jouwdomein.be/biljet/biljet.php?bedrag=1000&project=Projectnaam&klant=Naam`

- Hier gebruik je `?` in plaats van `#`, dus de gegevens gaan wel naar de server
- Moet de link op `.jpg` eindigen, gebruik dan `biljet.php/biljet.jpg?...` (als de server dat toelaat)
- De bedraggrenzen staan zowel in `biljet.svg` als in `php/biljet.php`: hou ze gelijk
- Wijzig je het ontwerp in `biljet.svg`, dan moeten de beelden in `php/achtergrond` opnieuw gemaakt worden
