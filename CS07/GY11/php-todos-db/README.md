# PHP 3 - Todos in a database

In PHP 2 every new todo was lost on the next reload, because the list lived in a PHP array. Now we move the todos into an SQLite database, so they stay. We keep the page of PHP 2 and change it in six steps.

![The finished page: the links All, Open, Done and Important, a search box, the list with Done, Raise and Delete buttons, a Clear done button, and the add form with a priority select](/tasks/php-todos-db/final.png)

The [PHP 3 article](/en/web-programming/classes/php-3) explains each step in detail, and the slides are at [/en/slides/php-database](/en/slides/php-database). Every step ends with a checkpoint, the full `index.php` at that point. If you get lost, copy it into your file and carry on from there.

### Before you start

1. Download the starter with the button below the title, and open a terminal in its folder.
2. Run `php check.php`. If the last line is not "Ready for PHP 3", run `php fix.php` and check again.
3. Install the VS Code extensions SQLite3 Editor (by yy0931) and SQLite Viewer (by Florian Klampfer).
4. Start the server with `php -S localhost:8080` and open `http://localhost:8080/setup.php`. It creates `todos.db` with five todos.
5. Click `todos.db` in VS Code to see the table.

Use the extensions only to look at the data. We change it from PHP, with SQL. If you break the data, open `setup.php` again and you get the five todos back.

## Tasks

### a. Read the list from the database

The list should come from the database instead of the array.

- Connect at the top of `index.php` with `new PDO("sqlite:./todos.db")`, and turn on `PDO::ERRMODE_EXCEPTION` so that SQL errors show up.
- Delete the `$todos` array and read the same list with `SELECT * FROM todos`, using `query` and `fetchAll(PDO::FETCH_ASSOC)`.
- Show the priority after each title as (low), (normal) or (high). The lookup array is `[1 => "low", 2 => "normal", 3 => "high"]`.

Change a title in SQLite3 Editor and reload, and the page follows. Adding a todo with the form still doesn't last, we fix that in step d.

![Step a: the list from the database, every title followed by its priority in brackets](/tasks/php-todos-db/step-a.png)

[Article, step a](/en/web-programming/classes/php-3#step-a-read-the-list-from-the-database) · [checkpoint-a.txt](/tasks/php-todos-db/checkpoint-a.txt)

### b. Filter and search with SQL

The filter loop of PHP 2 goes away, and the database does the filtering. We also add an Important link, which shows the open todos with normal or high priority.

- Build one `SELECT` that keeps the todos whose title is `LIKE` the search text.
- Depending on `$show`, add `AND done = 0`, `AND done = 1`, or `AND done = 0 AND priority >= 2`.
- Sort with `ORDER BY done, priority DESC`.
- Add the Important link (`?show=important`), in bold when it is selected.

Put the search text straight into the SQL first, then search for `'` and for `' OR 1=1 --` with Open selected, and see what happens. Then fix it with a prepared statement: write `:q` in the SQL, call `prepare`, and pass the value to `execute`. Try the two searches again.

![Step b: the Important link is bold, and the list shows Learn PHP arrays (high) and Read chapter 3 (normal)](/tasks/php-todos-db/step-b.png)

[Article, step b](/en/web-programming/classes/php-3#step-b-filter-and-search-with-sql) · [checkpoint-b.txt](/tasks/php-todos-db/checkpoint-b.txt)

### c. The Db class

The page stays the same, but it now uses the `Db` class from the lecture instead of PDO directly.

- Replace the two PDO lines with these three:

  ```php
  require_once "db.class.php";
  use Webprogramming\Db;
  $db = new Db("sqlite:./todos.db");
  ```

- Read `$todos` and `$visible` with `$db->query($sql, $params)`.

Remove the `use` line once, look at the error, and put it back.

[Article, step c](/en/web-programming/classes/php-3#step-c-the-db-class) · [checkpoint-c.txt](/tasks/php-todos-db/checkpoint-c.txt)

### d. Add a todo with INSERT

The form now saves the new todo in the database, with a priority, and says which id it got.

- Add a priority `select` to the form, built from the lookup array, with normal chosen by default. After an error it keeps what the user chose.
- Check the priority with `filter_var` and `FILTER_VALIDATE_INT`, between 1 and 3. If it is wrong, show "Pick a priority from the list."
- Save the todo with `INSERT INTO` and `$db->execute`. SQLite has no true and false, so send `done` as 1 or 0.
- Show "Added todo #6." above the form, with the id from `$db->getLastInsertedId()`.
- Read `$todos` after the POST block, so the list already contains the new todo.

Add a todo and reload the page: it is still there. Then add one and press F5 straight away, and see what the browser does.

![Step d: Walk the dog was added with high priority, and the message Added todo #6. is above the form](/tasks/php-todos-db/step-d.png)

[Article, step d](/en/web-programming/classes/php-3#step-d-add-a-todo-with-insert) · [checkpoint-d.txt](/tasks/php-todos-db/checkpoint-d.txt)

### e. Done and Delete buttons

Every open todo gets a Done button, every todo gets a Delete button, and below the list there is a Clear done button that removes all done todos.

- Each todo has its own small POST form, with the id of the todo in a hidden field.
- Every button has `name="action"` and its own value: `done`, `delete`, `clear`, and `add` for the add form.
- The POST block reads `$_POST["action"]` and runs the matching `UPDATE` or `DELETE`. The code of step d moves into the `add` branch.

Open the Network tab in the developer tools, click Done, and look at what the form sent.

![Step e: every open todo has Done and Delete buttons, the done ones only Delete, and Clear done is below the list](/tasks/php-todos-db/step-e.png)

[Article, step e](/en/web-programming/classes/php-3#step-e-done-and-delete-buttons) · [checkpoint-e.txt](/tasks/php-todos-db/checkpoint-e.txt)

### f. Raise the priority

Open todos that are not high yet get a Raise button, which moves them up one level. It sends the action `up` with the id, like Done does, and runs an `UPDATE` that adds 1 to the priority but never goes above 3.

Finally, delete the todo with the highest id, add a new one, and look at the id it gets.

[Article, step f](/en/web-programming/classes/php-3#step-f-raise-the-priority) · [checkpoint-f.txt](/tasks/php-todos-db/checkpoint-f.txt)

## Requirements

- Open `setup.php` once before `index.php`.
- Values from the user always go into the SQL as parameters.
- Text from the user is printed with `htmlspecialchars`.
- A step is done when the page works like its screenshot, without warnings.
