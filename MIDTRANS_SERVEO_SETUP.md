# Setup Midtrans dengan Serveo untuk Testing di Localhost

## URL Serveo Anda

```
https://501f7ec5c29f215b-182-8-226-19.serveousercontent.com
```

## Langkah-langkah Setup

### 1. Update `.env`

Tambahkan atau update baris berikut di file `.env`:

```env
APP_URL=https://501f7ec5c29f215b-182-8-226-19.serveousercontent.com

# Midtrans Configuration
MIDTRANS_SERVER_KEY=your-server-key-here
MIDTRANS_CLIENT_KEY=your-client-key-here
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

### 2. Clear Config Cache

```bash
php artisan config:clear
php artisan cache:clear
```

### 3. Setup Midtrans Dashboard

Login ke **Midtrans Sandbox Dashboard**: https://dashboard.sandbox.midtrans.com/

Pergi ke: **Settings → Configuration**

Set URL berikut:

**Payment Notification URL:**

```
https://501f7ec5c29f215b-182-8-226-19.serveousercontent.com/payment/notification
```

**Finish Redirect URL:**

```
https://501f7ec5c29f215b-182-8-226-19.serveousercontent.com/payment/finish
```

**Unfinish Redirect URL:**

```
https://501f7ec5c29f215b-182-8-226-19.serveousercontent.com/payment/unfinish
```

**Error Redirect URL:**

```
https://501f7ec5c29f215b-182-8-226-19.serveousercontent.com/payment/error
```

### 4. Testing Flow

1. **Buka aplikasi via Serveo URL:**

    ```
    https://501f7ec5c29f215b-182-8-226-19.serveousercontent.com
    ```

2. **Scan QR Code** (gunakan URL Serveo di QR)

3. **Tambah menu ke cart**

4. **Checkout dan bayar**

5. **Gunakan test card:**

    - Success: `4811 1111 1111 1114`
    - CVV: `123`
    - Expiry: `01/25`

6. **Cek status order** - Seharusnya berubah jadi "lunas"!

### 5. Monitoring Webhook

Untuk melihat webhook yang masuk, bisa cek di:

-   Laravel log: `storage/logs/laravel.log`
-   Atau tambahkan logging di `CheckoutController@callback`

## ⚠️ Catatan Penting

1. **URL Serveo berubah setiap restart**

    - Setiap kali restart `ssh -R 80:localhost:8000 serveo.net`, URL akan berbeda
    - Harus update `.env` dan Midtrans dashboard lagi

2. **Keep Terminal Running**

    - Jangan close terminal yang menjalankan Serveo
    - Serveo harus tetap running selama testing

3. **Laravel Serve harus tetap jalan**
    - `php artisan serve` di port 8000
    - Serveo akan forward ke port ini

## Troubleshooting

**Jika webhook tidak masuk:**

1. Cek Serveo masih running
2. Cek `APP_URL` di `.env` sudah benar
3. Cek Midtrans dashboard URL sudah disave
4. Cek Laravel log untuk error

**Jika payment popup tidak muncul:**

1. Cek `MIDTRANS_CLIENT_KEY` sudah benar
2. Cek browser console untuk error
3. Clear browser cache

## Command Reference

**Start Serveo:**

```bash
ssh -R 80:localhost:8000 serveo.net
```

**Clear Config:**

```bash
php artisan config:clear
```

**Check Logs:**

```bash
tail -f storage/logs/laravel.log
```
