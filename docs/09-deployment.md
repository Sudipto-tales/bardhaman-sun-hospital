# Deployment

Hostinger shared hosting, SQLite, deployed by GitHub Actions over SSH. Everything
— code, database, uploads — lives inside `public_html`.

```
git push origin main
    ↓
.github/workflows/deploy.yml
    composer install --no-dev → php -l → back up the live database
    → rsync the tree into public_html → php vayu migrate
```

A push to `main` is a deploy. Work happens on feature branches and reaches
`main` when it is ready to go live. The workflow can also be started by hand
from the Actions tab (*Deploy → Run workflow*).

Composer runs in the workflow, so `vendor/` is not committed, and migrations
run after every upload, so a schema change needs no manual step. hPanel's own
Git deploy does neither — leave it disconnected.

### What it never touches

`rsync --delete` makes the server match the repository, with these protected:
`.env`, `database/*.sqlite*` (and its `-wal`/`-shm`), `database/backups/`,
`assets/uploads/**`, `storage/**`, `.well-known/`. `html/` and
`design-preview/` are not uploaded.

Before every upload the live database is copied to
`database/backups/<timestamp>.sqlite` (the ten newest are kept). `.htaccess`
refuses `database/` and every `*.sqlite*` path, so neither the database nor the
backups are reachable over HTTP.

## One-time setup

1. **SSH.** hPanel → Advanced → SSH Access: enable it. Generate a key pair
   locally and add the public half under *SSH keys* on the same screen:

   ```bash
   ssh-keygen -t ed25519 -f ~/.ssh/tsh_deploy -N "" -C "tsh-github-deploy"
   cat ~/.ssh/tsh_deploy.pub
   ```

2. **Repository secrets** (GitHub → Settings → Secrets and variables →
   Actions, or `gh secret set`):

   | Secret | Value |
   |---|---|
   | `SSH_HOST` | `46.202.161.33` |
   | `SSH_PORT` | `65002` |
   | `SSH_USER` | `u402700136` |
   | `SSH_KEY` | contents of the private key `~/.ssh/tsh_deploy` |
   | `DEPLOY_PATH` | `/home/u402700136/domains/thesunhospital.com/public_html` |

   Optional variable `PHP_BIN` if the CLI `php` is not 8.2+ (for example
   `/opt/alt/php82/usr/bin/php`).

3. **`.env`** — upload once to `public_html/.env` with the File Manager. Copy
   `.env.example` and change:

   ```ini
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://thesunhospital.com
   DB_TYPE=sqlite
   DB_DATABASE=
   APP_KEY=<php -r "echo bin2hex(random_bytes(32)), PHP_EOL;">
   JWT_SECRET=<run it again — a different value>
   ```

   plus the `MAIL_*` keys for help@thesunhospital.com. Quote any value
   containing `#`.

4. **The database** — upload your local `database/database.sqlite` to
   `public_html/database/database.sqlite`. It already holds the schema and the
   content. `DB_DATABASE` empty points there.

5. Run the workflow once from the Actions tab.

### `APP_URL`

`base_url()` is built from it and every stylesheet, script and link is an
absolute URL built by `base_url()` — an `APP_URL` naming a domain that is not
serving the page gives unstyled HTML. Scheme included, no trailing slash.

`APP_DEBUG=false` matters: with it on, a fatal prints server paths and the
failing query to whoever loaded the page.

### `seed`

**Run `php vayu seed` exactly once, on an empty database, if ever.** It empties
every seeded table before it loads `database/seeds/*.json`. Against a live
database it deletes real content, and the `redirects.hits` counters with it.
The deploy never runs it.

### When the path is wrong

`new PDO('sqlite:' . $path)` on a path that does not exist **creates** the file
and connects to it — an empty database that answers every query with "no such
table: pages". `config/db.php` refuses that over HTTP: a missing file is a hard
error naming the path it looked for. If you see it, the database was not
uploaded to `public_html/database/database.sqlite`.

Re-uploading `database.sqlite` from your machine once the site is live replaces
real content — enquiries, appointments, panel edits — with your local copy. It
is for the first deploy only.

## Content packs

The gap above has a floor under it now, for content if not for schema.

A **content pack** is a tracked bundle — binaries plus rows — applied to a live
database without emptying anything. It exists because the two halves of a
content drop are exactly the two things a deploy cannot carry:

| | Why a deploy misses it |
|---|---|
| Photos and clips | `assets/uploads/` is gitignored, so a checkout cannot put a file there |
| The rows describing them | `database.sqlite` is gitignored, and `seed` empties tables |

A pack lives in `database/content/`, which `.htaccess` refuses to serve. It
holds its own copy of every file, checksummed, and one or more sets of rows
keyed by a column. Applying it copies any file not already in place and
upserts each row by its key.

**It is additive.** Nothing in `core/ContentPack.php` issues a DELETE. A row
whose key is already present is updated; a file already at the target path is
left alone and reported. Applying the same pack twice changes nothing the
second time, which is what makes it safe to retry when a response hangs.

### Applying one — no shell

**1. Put a token in `public_html/.env`** through the File Manager:

```ini
CONTENT_IMPORT_TOKEN=<php -r "echo bin2hex(random_bytes(32));">
```

Until that line exists the route answers 404, and so does a wrong token — the
endpoint is invisible rather than merely closed. Under 32 characters is refused
and logged.

**2. Ask what it would do.** Nothing is written by a GET:

```bash
curl -H "X-Content-Token: $TOKEN" \
  "https://<site>/api/content/packs?pack=gallery-2026-08"
```

Read the counts back before continuing. `inserted` is new rows, `updated` is
rows whose key is already on the live site — an `updated` you did not expect
means the pack is about to overwrite something an editor owns.

**3. Apply it:**

```bash
curl -X POST -H "X-Content-Token: $TOKEN" -H "Content-Type: application/json" \
  -d '{"pack":"gallery-2026-08"}' https://<site>/api/content/import
```

**4. Empty `CONTENT_IMPORT_TOKEN` again.** The route closes with it. A token
that stays in `.env` after the import is a write endpoint left open for the
convenience of never having to paste it twice.

The header, not a query string: shared hosting writes URLs to access logs that
support staff can read.

### Applying one — with a shell

```bash
php tools/import-content.php                    # what packs exist
php tools/import-content.php <pack> --dry-run   # what it would change
php tools/import-content.php <pack>             # do it
```

Same class, no token — a shell on the server is already the credential.

### What a pack may not do

The repository is the trusted part and the request is not: a caller picks a
pack by name from a directory listing, and cannot supply one. The constraints
are enforced anyway, because a generator bug should not be able to do these
things either:

- Writes only under `assets/uploads/`, and only `.jpg .jpeg .png .gif .webp
  .avif .mp4 .webm`. No SVG — it is a document that can carry script — and
  nothing that the server would execute.
- Writes only to the tables in `ContentPack::TABLES`, currently `gallery` and
  `media`. Extend that list only for tables holding authored content: an upsert
  into `enquiries` would be editing a message somebody sent.
- Every column named in a row must exist on the table, and every file must
  match the SHA-256 in its manifest, or the whole pack is refused before the
  first write.
- 20 requests per hour per IP, and every rejection is logged.

### Building one

`database/content/<name>.json` — files with checksums, then sets of rows:

```json
{
  "pack": "gallery-2026-08",
  "files": [
    {"source": "media/ab12.mp4", "target": "assets/uploads/2026/08/ab12.mp4",
     "bytes": 907994, "sha256": "..."}
  ],
  "sets": [
    {"table": "media", "key": "url", "idPrefix": "med", "rows": [...]},
    {"table": "gallery", "key": "slug", "rows": [...]}
  ]
}
```

`idPrefix` fills a `public_id` at import time from the numbers the *destination*
is using. A pack cannot carry those: it was built against one database and
`med-004` is taken on the live site by whatever was uploaded last Tuesday.

Two things worth getting right when generating the rows:

- **Pick keys that cannot collide.** The gallery pack uses `cathlab-01`, not
  `gal-001`, precisely so it cannot overwrite the seeded placeholders or an
  editor's row. A key you invent is an insert; a key that already exists is a
  silent edit to somebody else's record.
- **Strip anything local to your database** — `id`, `created_at`,
  `updated_by`, `public_id`. Those describe the row where it was built, not
  where it is going.

Packs are cheap to keep and worth keeping: the pack is the record of what was
imported and when, and re-running it repairs a file somebody deleted.

## Backups

Each deploy snapshots the database into `database/backups/`, but deploys are
not a schedule. Add a daily cron in hPanel → Advanced → Cron Jobs:

```bash
sqlite3 /home/u402700136/domains/thesunhospital.com/public_html/database/database.sqlite ".backup '/home/u402700136/backups/db-$(date +\%F).sqlite'"
```

`.backup` rather than `cp`: copying a live SQLite file mid-write gives a
corrupt one. `storage/cv/` needs backing up too — a CV is not in git and is not
regenerable.

## Why SQLite here, and where it stops

The site is read-heavy — visitors read, a handful of staff write. SQLite in WAL
mode serves that shape well, and `config/db.php` sets it up accordingly:
`journal_mode=WAL` so a save in the panel does not block a visitor's page load,
`busy_timeout=5000` so two colliding writes wait instead of returning "database
is locked", and `synchronous=NORMAL` for the write speed, which trades
durability across a power cut for durability across a process crash. That last
trade is why the backup cron above is not optional.

Writes still serialise: SQLite locks the database, not the row. Concurrent
editors in the admin panel are fine; hundreds of simultaneous enquiry
submissions would not be. If that day arrives, `DB_TYPE=mysql` and the four
keys beneath it are the whole migration path — `config/db.php` switches on that
one value, and the migrations already run on both engines.
