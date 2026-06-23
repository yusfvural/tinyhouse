# Tiny House Reservation System

Bu proje, PHP 8.2 ve Laravel 10 kullanılarak geliştirilmiş bir Tiny House rezervasyon ve yönetim sistemidir.

## Kurulum

### 1. Ortam Dosyasını Hazırlama

`.env.example` dosyasını kopyalayarak `.env` adında yeni bir dosya oluşturun:

```bash
cp .env.example .env
```

### 2. Docker Konteynerlerini Başlatma

Aşağıdaki komut ile Docker konteynerlerini arka planda başlatın:

```bash
docker-compose up -d --build
```

### 3. Laravel Projesini Oluşturma

`src` klasörü boş ise, aşağıdaki komut ile yeni bir Laravel projesi oluşturun. Eğer `src` klasöründe zaten bir Laravel projesi varsa bu adımı atlayın.

```bash
docker-compose exec app composer create-project --prefer-dist laravel/laravel .
```

### 4. Gerekli İzinleri Ayarlama

Laravel projesinin `storage` ve `bootstrap/cache` klasörlerine yazma izni verin:

```bash
docker-compose exec app chmod -R 777 storage bootstrap/cache
```

### 5. Uygulama Anahtarını Oluşturma

Laravel uygulama anahtarını (APP_KEY) oluşturun:

```bash
docker-compose exec app php artisan key:generate
```

Proje şimdi `http://localhost:8000` adresinde çalışıyor olmalıdır. PhpMyAdmin'e ise `http://localhost:8080` adresinden erişebilirsiniz. 