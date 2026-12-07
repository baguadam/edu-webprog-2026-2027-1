# Szondi utcai garázsfesztivál

Kipufogófürdőben teljes a káosz! Villám McQueen a Quimby előtt szeretne gumit melegíteni, Matuka a 30Y fellépésére trélerrel hozná a hangfalakat, Sally pedig az Elefánt koncertje előtt próbál helyet találni a színpadnak. A garázsban három konnektor van. Az egyik a kávéfőzőé.

Készíts belső nyilvántartást, ahol a szervezők megnézhetik a rájuk bízott fellépéseket, a fesztivál adminisztrátora pedig jóváhagyhatja vagy törölheti a függőben lévő fellépéseket. A változások SQLite-adatbázisban maradjanak meg.

## Indítás

A `starter` mappában futtasd az alábbi parancsokat

```sh
php setup.php
php -S localhost:8000
```

A setup.php újrafuttatása visszaállítja a mintaadatokat. A public mappában megtalálod az oldalak HTML-vázát és a logout.php kiinduló állományt. Az adatbázis-kapcsolat és a munkamenet indítása elő van készítve.

| Felhasználónév | Jelszó     | Szerepkör |
| -------------- | ---------- | --------- |
| `sally`        | `garazs`   | `admin`   |
| `villam`       | `padlogaz` | `member`  |
| `matuka`       | `vontatas` | `member`  |

## Adatmodell

![A users és a performances táblák 1–N kapcsolata](assets/database.svg)

| Tábla          | Mezők                                                                  |
| -------------- | ---------------------------------------------------------------------- |
| `users`        | `id`, `username`, `display_name`, `password_hash`, `role`              |
| `performances` | `id`, `user_id`, `band`, `title`, `description`, `approved` (0 vagy 1) |

A `performances.user_id` a felelős szervező `users.id` értékére mutat. Egy felhasználóhoz több fellépés tartozhat. Használhatod a mellékelt `Db` osztályt vagy a PDO-t. A kérésekből és a munkamenetből származó értékeket SQL-paraméterként add át. Az adatbázisból HTML-be írt szövegeknél használd az `htmlspecialchars()` függvényt.

## Feladatok

1. **Autentication, authorization** A `login.php` POST űrlapján keresd ki a felhasználót a megadott név alapján. A jelszót `password_verify()`-jal ellenőrizd. Sikeres belépéskor tárold a felhasználó azonosítóját a munkamenetben, és irányíts át az `index.php` oldalra. Hibás adatoknál jelenjen meg üzenet. Az `index.php` és a `performance.php` elején ellenőrizd, hogy a munkamenethez tartozik-e felhasználó. Be nem jelentkezett felhasználó kerüljön a belépőoldalra. A felhasználó szerepkörét az adatbázisból olvasd ki.

2. **Kilépés** A főoldali Kilépés gomb POST kérést küld a logout.php oldalnak. Töröld a munkamenet adatait, szüntesd meg a munkamenetet, és irányíts vissza a belépőoldalra.

3. **Lista és 1–N lekérdezés** Az `index.php` mutassa a belépett szervező nevét, a fellépések címét, zenekarát és állapotát. Tagnál a `WHERE user_id = :user_id` feltételben a belépett felhasználó azonosítójával szűrj. Az admin az összes fellépést látja. Üres listánál jelenjen meg üzenet. A cím linkeljen a `performance.php?id=…` oldalra.

4. **Részletek** A `performance.php` kérje le a fellépést az URL-ben kapott `id` alapján, és jelenítse meg a címet, a zenekart, a leírást és az állapotot. Ha a lekérdezés nem ad találatot, adj 404-es választ. Egy tag a másik szervező fellépését közvetlen linkkel sem érheti el. Ilyenkor adj 403-as választ.

5. **Adminműveletek** Az admin a részletező oldalon jóváhagyhatja vagy törölheti a függőben lévő fellépést. A gombok csak ilyenkor látszódjanak. A szerver POST esetén is ellenőrizze a szerepkört. Tag esetén adj 403-as választ. A jóváhagyás után irányíts vissza a részletezőre, törlés után a listára. Az SQL-művelet csak függőben lévő rekordot módosíthat vagy törölhet.

6. **Ellenőrzés** Vendégként nyisd meg a lista és egy részletező oldal címét. Villámként ellenőrizd a saját listádat és nyisd meg közvetlenül a `performance.php?id=2` címet. Lépj ki, és ellenőrizd, hogy a főoldal újra a belépőoldalra irányít. Sallyként hagyd jóvá az 1-es, majd töröld a 2-es fellépést. Az oldal újratöltése után is maradjon meg az eredmény.
