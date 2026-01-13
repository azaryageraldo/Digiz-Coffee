# Troubleshooting Midtrans Payment Status

## Masalah yang Ditemukan

1. **Status pembayaran tidak update ke "lunas"**
2. **Data payment tidak muncul di menu pembayaran**
3. **Riwayat transaksi menunjukkan status "belum lunas"**

## Penyebab

Webhook Midtrans tidak bisa memanggil callback karena:

1. **CSRF Protection** - Laravel memblokir POST request dari external (Midtrans)
2. **Webhook URL** belum dikonfigurasi dengan benar di Midtrans Dashboard

## Solusi yang Diterapkan

### 1. Disable CSRF untuk Webhook Route ✅

File: `bootstrap/app.php`

```php
$middleware->validateCsrfTokens(except: [
    '/payment/notification',
]);
```

### 2. Added Comprehensive Logging ✅

File: `app/Http/Controllers/Customer/CheckoutController.php`

-   Log setiap incoming webhook
-   Log signature verification
-   Log payment status updates
-   Log errors dengan stack trace

### 3. Konfigurasi Midtrans Dashboard

**URL Serveo Anda:**

```
https://501f7ec5c29f215b-182-8-226-19.serveousercontent.com
```

**Setup di Midtrans Dashboard:**

1. Login: https://dashboard.sandbox.midtrans.com/
2. Settings → Configuration
3. **Payment Notification URL:**
    ```
    https://501f7ec5c29f215b-182-8-226-19.serveousercontent.com/payment/notification
    ```
4. **Finish Redirect URL:**
    ```
    https://501f7ec5c29f215b-182-8-226-19.serveousercontent.com/payment/finish
    ```
5. **Unfinish Redirect URL:**
    ```
    https://501f7ec5c29f215b-182-8-226-19.serveousercontent.com/payment/unfinish
    ```
6. **Error Redirect URL:**
    ```
    https://501f7ec5c29f215b-182-8-226-19.serveousercontent.com/payment/error
    ```

## Testing

### 1. Test Payment Flow

1. Buka aplikasi via Serveo URL
2. Scan QR Code
3. Tambah menu ke cart
4. Checkout
5. Bayar dengan test card: `4811 1111 1111 1114`
6. Setelah payment success, cek:
    - Admin → Manajemen Pesanan (status harus "lunas")
    - Admin → Pembayaran (data payment harus muncul)
    - Customer → Riwayat Pesanan (status harus "lunas")

### 2. Monitor Logs

```bash
# Watch logs real-time
tail -f storage/logs/laravel.log | grep Midtrans

# Check last 50 lines
tail -n 50 storage/logs/laravel.log
```

**Log yang Harus Muncul:**

```
[timestamp] local.INFO: Midtrans Callback Received {"order_id":"ORDER-X-XXXXX","transaction_status":"settlement",...}
[timestamp] local.INFO: Payment Success {"order_id":X,"payment_id":X,"status":"lunas"}
```

### 3. Manual Test Webhook (Development)

Jika webhook tidak sampai, test manual dengan curl:

```bash
curl -X POST https://501f7ec5c29f215b-182-8-226-19.serveousercontent.com/payment/notification \
  -H "Content-Type: application/json" \
  -d '{
    "order_id": "ORDER-1-1234567890",
    "transaction_status": "settlement",
    "status_code": "200",
    "gross_amount": "50000",
    "signature_key": "YOUR_SIGNATURE_HERE",
    "payment_type": "credit_card"
  }'
```

## Verifikasi Status

### Check Database

```sql
-- Check order status
SELECT id, table_id, customer_name, total, status, payment_status
FROM orders
ORDER BY created_at DESC
LIMIT 5;

-- Check payment status
SELECT id, order_id, amount, status, paid_at
FROM payments
ORDER BY created_at DESC
LIMIT 5;
```

### Expected Results

**Setelah Payment Success:**

-   `orders.status` = `'diproses'`
-   `orders.payment_status` = `'lunas'`
-   `payments.status` = `'success'`
-   `payments.paid_at` = timestamp

## Troubleshooting

### Webhook Tidak Sampai

**Cek:**

1. ✅ Serveo masih running
2. ✅ URL di Midtrans Dashboard benar
3. ✅ CSRF exception sudah ditambahkan
4. ✅ Route `/payment/notification` ada

**Test:**

```bash
# Test route accessible
curl -X POST https://501f7ec5c29f215b-182-8-226-19.serveousercontent.com/payment/notification

# Should return: {"message":"Invalid signature"} or similar
```

### Status Tidak Update

**Cek Log:**

```bash
grep "Midtrans" storage/logs/laravel.log
```

**Kemungkinan:**

1. Signature tidak valid
2. Transaction ID tidak ditemukan
3. Transaction status tidak recognized

### Payment Tidak Muncul di Admin

**Cek:**

1. Payment record ada di database
2. Status payment = 'success'
3. Filter di admin panel

## Important Notes

⚠️ **URL Serveo Berubah Setiap Restart**

-   Setiap restart Serveo, URL akan berbeda
-   Harus update Midtrans Dashboard dengan URL baru
-   Harus update `.env` APP_URL

⚠️ **Keep Serveo Running**

-   Jangan close terminal Serveo
-   Webhook tidak akan sampai jika Serveo mati

⚠️ **Production**

-   Untuk production, gunakan domain permanent
-   Set `MIDTRANS_IS_PRODUCTION=true`
-   Gunakan Production credentials

## Next Steps

1. ✅ CSRF exception added
2. ✅ Logging added
3. ⏳ Test payment dengan Midtrans
4. ⏳ Verify webhook received
5. ⏳ Verify status updated

Silakan test payment lagi dan monitor logs!
