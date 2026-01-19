# E-Commerce Cart System

Profesionalan e-commerce sistem sa korpom napravljen sa Laravel i React (Inertia.js).

## Funkcionalnosti

- ✅ Pregled proizvoda
- ✅ Dodavanje proizvoda u korpu
- ✅ Menjanje količina proizvoda u korpi
- ✅ Uklanjanje proizvoda iz korpe
- ✅ Finalizacija kupovine (checkout)
- ✅ Automatsko obaveštenje o niskom stanju zaliha (email)
- ✅ Dnevni izveštaj o prodaji (cron job)
- ✅ Autentifikacija korisnika (Laravel Breeze + Sanctum)

## Tehnologije

- **Backend:** Laravel 12
- **Frontend:** React 18 + Inertia.js
- **Styling:** Tailwind CSS
- **Database:** SQLite (default) / MySQL / PostgreSQL
- **Authentication:** Laravel Sanctum
- **Queue System:** Database Queue

## Instalacija

### 1. Kloniraj projekat

```bash
git clone <repository-url>
cd ecommerce-cart
```

### 2. Instaliraj PHP zavisnosti

```bash
composer install
```

### 3. Instaliraj Node.js zavisnosti

```bash
npm install
```

### 4. Konfiguriši okruženje

```bash
cp .env.example .env
php artisan key:generate
```

### 5. Konfiguriši bazu podataka

U `.env` fajlu podesite konfiguraciju baze podataka:

```env
DB_CONNECTION=sqlite
# ili
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_cart
DB_USERNAME=root
DB_PASSWORD=
```

Ako koristite SQLite, kreirajte fajl:

```bash
touch database/database.sqlite
```

### 6. Pokreni migracije i seedere

```bash
php artisan migrate
php artisan db:seed
```

### 7. Pokreni queue worker (za email obaveštenja)

```bash
php artisan queue:work
```

### 8. Pokreni scheduler (za dnevni izveštaj)

Dodajte u `crontab`:

```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

Ili za lokalni razvoj koristite:

```bash
php artisan schedule:work
```

### 9. Build frontend asete

```bash
npm run dev
# ili za produkciju
npm run build
```

### 10. Pokreni server

```bash
php artisan serve
```

Aplikacija će biti dostupna na `http://localhost:8000`

## Test korisnici

Nakon pokretanja seedera, možete se prijaviti sa:

**Admin korisnik:**
- Email: `admin@example.com`
- Password: `password`

**Test korisnik:**
- Email: `test@example.com`
- Password: `password`

## API Endpoints

### Proizvodi

- `GET /api/products` - Lista svih proizvoda
- `GET /api/products/{id}` - Detalji proizvoda

### Korpa (zahtevaju autentifikaciju)

- `GET /api/cart` - Vraća korpu korisnika
- `POST /api/cart` - Dodaje proizvod u korpu
- `GET /api/cart/{id}` - Vraća određenu stavku korpe
- `PUT /api/cart/{id}` - Ažurira količinu proizvoda u korpi
- `DELETE /api/cart/{id}` - Uklanja proizvod iz korpe
- `POST /api/cart/checkout` - Finalizira kupovinu

## Email Obaveštenja

### Nisko stanje zaliha

Kada količina proizvoda padne na ≤ 5 komada, automatski se šalje email obaveštenje admin korisniku.

Job se pokreće automatski kada se ažurira proizvod:

```php
\App\Jobs\SendLowStockNotification::dispatch($product);
```

### Dnevni izveštaj o prodaji

Svake večeri u 23:00 se šalje email sa dnevnim izveštajem o prodaji.

Možete ga ručno pokrenuti:

```bash
php artisan sales:send-daily-report
# ili sa određenim datumom
php artisan sales:send-daily-report --date=2024-01-15
```

## Konfiguracija Email-a

U `.env` fajlu konfigurišite email:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

Za lokalni razvoj možete koristiti [Mailtrap](https://mailtrap.io/).

## Struktura projekta

```
ecommerce-cart/
├── app/
│   ├── Console/Commands/          # Console komande
│   ├── Http/Controllers/Api/      # API kontroleri
│   ├── Jobs/                      # Queue job-ovi
│   ├── Mail/                      # Email klase
│   └── Models/                    # Eloquent modeli
├── database/
│   ├── migrations/                # Migracije
│   └── seeders/                   # Seeders
├── resources/
│   ├── js/
│   │   ├── Pages/                 # React komponente
│   │   │   ├── Products/          # Proizvodi stranica
│   │   │   └── Cart/              # Korpa stranica
│   │   └── Layouts/               # Layout komponente
│   └── views/
│       └── emails/                # Email template-ovi
└── routes/
    ├── api.php                    # API rute
    ├── web.php                    # Web rute
    └── console.php                # Scheduler rute
```

## Testiranje

Pokrenite testove:

```bash
php artisan test
```

## Produkcija

### Build aseta

```bash
npm run build
```

### Optimizacija

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Queue Worker (produkcija)

Koristite supervisor ili systemd za pokretanje queue workera:

```ini
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path-to-project/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path-to-project/storage/logs/worker.log
stopwaitsecs=3600
```

## Licenca

Ovaj projekat je kreiran za demonstrativne svrhe.

## Autor

Kreirano sa ❤️ koristeći Laravel i React
