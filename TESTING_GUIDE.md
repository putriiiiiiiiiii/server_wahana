# Testing Guide - Staff Login & CRUD API

## Setup Awal

Sebelum testing, pastikan:
1. Laravel server berjalan: `php artisan serve` (biasanya di http://localhost:8000)
2. Database sudah di-migrate: `php artisan migrate`
3. Database sudah di-seed: `php artisan db:seed`

---

## Test Cases

### 1. LOGIN TEST

#### ✅ Successful Login (Staff)
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "staff@wahana.com",
    "password": "password123"
  }'
```

**Expected Response (200 OK):**
```json
{
    "success": true,
    "message": "Login berhasil",
    "data": {
        "user": {
            "id": 2,
            "name": "Staff Wahana",
            "email": "staff@wahana.com",
            "role": "staff",
            "created_at": "2025-01-11T00:00:00.000000Z",
            "updated_at": "2025-01-11T00:00:00.000000Z"
        },
        "token": "YOUR_TOKEN_HERE"
    }
}
```

#### ❌ Failed Login - Wrong Password
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "staff@wahana.com",
    "password": "wrongpassword"
  }'
```

**Expected Response (401 Unauthorized):**
```json
{
    "success": false,
    "message": "Email atau password salah"
}
```

#### ❌ Failed Login - Not Staff Account
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password"
  }'
```

**Expected Response (403 Forbidden):**
```json
{
    "success": false,
    "message": "Anda tidak memiliki akses sebagai staff"
}
```

#### ❌ Failed Login - Validation Error
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "invalid-email",
    "password": "123"
  }'
```

**Expected Response (422 Unprocessable Entity):**
```json
{
    "success": false,
    "message": "Validation failed",
    "errors": {
        "email": ["Email harus berupa email yang valid"],
        "password": ["Password harus minimal 6 karakter"]
    }
}
```

---

### 2. GET CURRENT USER TEST

```bash
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**Expected Response (200 OK):**
```json
{
    "success": true,
    "data": {
        "id": 2,
        "name": "Staff Wahana",
        "email": "staff@wahana.com",
        "role": "staff",
        "created_at": "2025-01-11T00:00:00.000000Z",
        "updated_at": "2025-01-11T00:00:00.000000Z"
    }
}
```

---

### 3. WAHANA CRUD TEST

#### ✅ Create Wahana (Staff Only)
```bash
curl -X POST http://localhost:8000/api/staff/wahana \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "nama": "Roller Coaster Extreme",
    "kapasitas": 50,
    "harga": 75000
  }'
```

**Expected Response (201 Created):**
```json
{
    "success": true,
    "message": "Wahana berhasil ditambahkan",
    "data": {
        "id": 1,
        "nama": "Roller Coaster Extreme",
        "kapasitas": 50,
        "harga": 75000,
        "created_at": "2025-01-11T10:00:00.000000Z",
        "updated_at": "2025-01-11T10:00:00.000000Z"
    }
}
```

#### ✅ Read All Wahana (Public)
```bash
curl -X GET http://localhost:8000/api/wahana
```

#### ✅ Read Single Wahana (Public)
```bash
curl -X GET http://localhost:8000/api/wahana/1
```

#### ✅ Update Wahana (Staff Only)
```bash
curl -X PUT http://localhost:8000/api/staff/wahana/1 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "nama": "Roller Coaster Extreme V2",
    "kapasitas": 60,
    "harga": 85000
  }'
```

#### ✅ Delete Wahana (Staff Only)
```bash
curl -X DELETE http://localhost:8000/api/staff/wahana/1 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

#### ❌ Create Wahana without Authentication
```bash
curl -X POST http://localhost:8000/api/staff/wahana \
  -H "Content-Type: application/json" \
  -d '{
    "nama": "Wahana Baru",
    "kapasitas": 50,
    "harga": 75000
  }'
```

**Expected Response (401 Unauthorized):**
```json
{
    "message": "Unauthenticated."
}
```

#### ❌ Create Wahana with Invalid Token
```bash
curl -X POST http://localhost:8000/api/staff/wahana \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer INVALID_TOKEN" \
  -d '{
    "nama": "Wahana Baru",
    "kapasitas": 50,
    "harga": 75000
  }'
```

**Expected Response (401 Unauthorized):**
```json
{
    "message": "Unauthenticated."
}
```

---

### 4. TIKET CRUD TEST

#### ✅ Create Tiket (Staff Only)
```bash
curl -X POST http://localhost:8000/api/staff/tiket \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "id_pengunjung": 1,
    "id_wahana": 1,
    "tipe": "reguler",
    "total_bayar": 75000
  }'
```

#### ✅ Read All Tiket (Public)
```bash
curl -X GET http://localhost:8000/api/tiket
```

#### ✅ Update Tiket (Staff Only)
```bash
curl -X PUT http://localhost:8000/api/staff/tiket/1 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "id_pengunjung": 1,
    "id_wahana": 1,
    "tipe": "student",
    "total_bayar": 50000
  }'
```

#### ✅ Delete Tiket (Staff Only)
```bash
curl -X DELETE http://localhost:8000/api/staff/tiket/1 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

---

### 5. TRANSAKSI CRUD TEST

#### ✅ Create Transaksi (Staff Only)
```bash
curl -X POST http://localhost:8000/api/staff/transaksi \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "id_tiket": 1,
    "metode_pembayaran": "cash",
    "jumlah_bayar": 75000
  }'
```

#### ✅ Read All Transaksi (Public)
```bash
curl -X GET http://localhost:8000/api/transaksi
```

#### ✅ Update Transaksi (Staff Only)
```bash
curl -X PUT http://localhost:8000/api/staff/transaksi/1 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "id_tiket": 1,
    "metode_pembayaran": "debit",
    "jumlah_bayar": 75000
  }'
```

#### ✅ Delete Transaksi (Staff Only)
```bash
curl -X DELETE http://localhost:8000/api/staff/transaksi/1 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

---

### 6. LOGOUT TEST

```bash
curl -X POST http://localhost:8000/api/logout \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

**Expected Response (200 OK):**
```json
{
    "success": true,
    "message": "Logout berhasil"
}
```

---

## Test Sequence Recommendation

1. **Login Staff** → Copy token
2. **Get Current User** → Verify authentication works
3. **Create Wahana** → Test staff CRUD create
4. **Read All Wahana** → Verify public access
5. **Update Wahana** → Test staff CRUD update
6. **Delete Wahana** → Test staff CRUD delete
7. **Repeat 3-6 untuk Tiket & Transaksi**
8. **Logout** → Verify token invalidation

---

## Postman Collection (JSON)

Anda bisa import collection ini ke Postman untuk kemudahan testing:

```json
{
  "info": {
    "name": "Staff Login & CRUD API",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "item": [
    {
      "name": "Login",
      "request": {
        "method": "POST",
        "url": "http://localhost:8000/api/login",
        "body": {
          "mode": "raw",
          "raw": "{\"email\":\"staff@wahana.com\",\"password\":\"password123\"}"
        }
      }
    },
    {
      "name": "Get Me",
      "request": {
        "method": "GET",
        "url": "http://localhost:8000/api/me",
        "header": [
          {
            "key": "Authorization",
            "value": "Bearer {{token}}"
          }
        ]
      }
    },
    {
      "name": "Logout",
      "request": {
        "method": "POST",
        "url": "http://localhost:8000/api/logout",
        "header": [
          {
            "key": "Authorization",
            "value": "Bearer {{token}}"
          }
        ]
      }
    }
  ]
}
```

---

## Notes

- Ganti `http://localhost:8000` dengan base URL aplikasi Anda
- Ganti `YOUR_TOKEN_HERE` dengan token yang diperoleh dari endpoint login
- Pastikan `Content-Type: application/json` di semua request body
- Semua response dilengkapi dengan `success` flag dan `message` untuk kemudahan debugging
