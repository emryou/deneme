# OSOS / OBIS Elektrik Sayaç Paneli (PHP)

Bu örnek proje, elektrik sayaçlarından gelen OSOS/OBIS okumalarını yönetmek için PHP tabanlı bir arayüz ve basit bir veri altyapısı sağlar.

## Seçilen Veri Kaynağı
Veri kaynağı olarak **CSV aktarımı** seçilmiştir. Sayaçlardan veya sayaç gateway'inden günlük/saatlik CSV dosyası alınarak `scripts/import_readings.php` ile içeri aktarılır. Bu yaklaşım yüzlerce sayaç için hızlı başlangıç sağlar ve ileride API/MQTT entegrasyonuna kolay geçiş yapılabilir.

## Kurulum

```bash
php -S 0.0.0.0:8000 -t public
```

Tarayıcıda `http://localhost:8000` adresini açın.

> SQLite dosyası `data/app.db` altında tutulur ve ilk çalıştırmada otomatik oluşturulur.

## CSV İçe Aktarım

Örnek başlık yapısı:

```csv
meter_serial,location,obis_code,value,read_at
EL-0004,Ankara 1,1.8.0,123456.789,2024-04-10T10:00:00+03:00
```

Komut:

```bash
php scripts/import_readings.php veriler.csv
```

## Örnek Ekranlar
- Özet KPI'lar ve son okumalar
- OBIS kodları listesi
- Sayaç envanteri
- Okumalar listesi
