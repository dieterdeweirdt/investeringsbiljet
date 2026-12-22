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
