# Nexus Intranet – Késztermék modul

## Telepítés
1. Hozz létre egy adatbázist, futtasd a `/sql/init.sql` scriptet!
2. Másold be a fájlokat a szerverre, állítsd be az adatokat a `/includes/db.php`-ban!
3. Nyisd meg a `products.php`-t böngészőben.
4. A CSV export/import és a CRUD végpontok elérhetők a főoldalról.

## Biztonság/jogosultság
A minták demo célra készültek, autentikáció/jogosultság-kezelés fejleszthető!

# Nexus Intranet – Rendelés modul

## Telepítés
1. Futtasd a rendelés tábla SQL-t az adatbázisban!
2. Másold be a PHP fájlokat a szerveredre.
3. `orders.php` betölti a teljes CRUD felületet, CSV export/import is működik.

## Színezés
- Zöld: teljesen "verschickt/unterwegs"
- Barna: teljesen "verpackt"
- Egyéb: nincs extra szín

## Jogosultság
A demo-ban mindenki szerkeszthet, de autentikáció hozzáadható!

# Nexus Intranet – Alapanyag modul

## Telepítés
1. Futtasd az `init.sql`-t az adatbázisban (ha még nincs)!
2. Másold be a PHP fájlokat a szerveredre.
3. Az `materials.php` a teljes CRUD/CSV/kereső felület.
4. CSV import: minimum a fejlécet és 9 mezőt kell tartalmazzon.

## Biztonság
A minták nyitottak, jogosultság/jelszavas védelem beépíthető.

# Belépés/regisztráció Nexus Intranethez

1. Futtasd a users táblát tartalmazó SQL-t!
2. Nyisd meg a login.php-t böngészőben.
3. Sikeres belépés után a főmenü oldalra irányít.
4. Ha nincs admin: SQL-ből hozz létre admin jogú user-t!