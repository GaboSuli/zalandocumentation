Laravel készitése:
- laravel new (neve a projectnek)
vagy
- composer create-project --prefer-dist laravel/laravel (neve a projectnek) "12.*"

Hogy ha nincs "vendor" mappa, akkor:

- composer install

Api:
- php artisan install:api

Modellek készitése (ha database first, ami azt jelenti hogy meg van adva az adatbázis sql):
- php artisan make:model (tábla neve) -cr

Különben:
- php artisan make:model (tábla neve) -mcr

A modellek azért fontosak hogy a kódban classként elérjed a tábláidat

Database firstnél konfigurálnod kell a modelljeiket az app/models/-ben, vannak ott példák, nézd meg a szintaktikáját.

Az app/http/controllers-ben iród meg a végpontok funkcióit. Rakok bele példákat és kommentálok neked.

A routes/api.php -ban tudod a végpontjaidat kezelni.