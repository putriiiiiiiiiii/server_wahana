# API Documentation - Staff Login & CRUD

## Persiapan

1. Jalankan migration untuk menambah role ke users table:
```bash
php artisan migrate
```

2. Jalankan seeder untuk membuat staff user:
```bash
php artisan db:seed
```

Akun staff untuk testing:
- **Email**: staff@wahana.com
- **Password**: password123

Akun admin untuk testing:
- **Email**: admin@wahana.com
- **Password**: admin123

---

## 1. Authentication Endpoints

### Login (Public)
```
POST /api/login
```

**Request Body:**
```json
{
    "email": "staff@wahana.com",
    "password": "password123"
}
```

**Response (Success):**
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
        "token": "1|abcdefghijklmnopqrstuvwxyz..."
    }
}
```

**Response (Error - Invalid credentials):**
```json
{
    "success": false,
    "message": "Email atau password salah"
}
```

**Response (Error - Not a staff):**
```json
{
    "success": false,
    "message": "Anda tidak memiliki akses sebagai staff"
}
```

---

### Logout (Protected)
```
POST /api/logout
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "message": "Logout berhasil"
}
```

---

### Get Current User (Protected)
```
GET /api/me
Authorization: Bearer {token}
```

**Response:**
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

## 2. Wahana CRUD Endpoints (Staff Only)

### Create Wahana
```
POST /api/staff/wahana
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "nama": "Roller Coaster",
    "kapasitas": 50,
    "harga": 75000
}
```

**Response:**
```json
{
    "success": true,
    "message": "Wahana berhasil ditambahkan",
    "data": {
        "id": 1,
        "nama": "Roller Coaster",
        "kapasitas": 50,
        "harga": 75000,
        "created_at": "2025-01-11T10:00:00.000000Z",
        "updated_at": "2025-01-11T10:00:00.000000Z"
    }
}
```

---

### Read All Wahana
```
GET /api/wahana
```

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "nama": "Roller Coaster",
            "kapasitas": 50,
            "harga": 75000,
            "created_at": "2025-01-11T10:00:00.000000Z",
            "updated_at": "2025-01-11T10:00:00.000000Z"
        }
    ]
}
```

---

### Read Single Wahana
```
GET /api/wahana/{id}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "nama": "Roller Coaster",
        "kapasitas": 50,
        "harga": 75000,
        "created_at": "2025-01-11T10:00:00.000000Z",
        "updated_at": "2025-01-11T10:00:00.000000Z"
    }
}
```

---

### Update Wahana
```
PUT /api/staff/wahana/{id}
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "nama": "Roller Coaster 2.0",
    "kapasitas": 60,
    "harga": 85000
}
```

**Response:**
```json
{
    "success": true,
    "message": "Wahana berhasil diperbarui",
    "data": {
        "id": 1,
        "nama": "Roller Coaster 2.0",
        "kapasitas": 60,
        "harga": 85000,
        "created_at": "2025-01-11T10:00:00.000000Z",
        "updated_at": "2025-01-11T11:00:00.000000Z"
    }
}
```

---

### Delete Wahana
```
DELETE /api/staff/wahana/{id}
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "message": "Wahana berhasil dihapus"
}
```

---

## 3. Tiket CRUD Endpoints (Staff Only)

### Create Tiket
```
POST /api/staff/tiket
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "id_pengunjung": 1,
    "id_wahana": 1,
    "tipe": "reguler",
    "total_bayar": 75000
}
```

---

### Read All Tiket
```
GET /api/tiket
```

---

### Read Single Tiket
```
GET /api/tiket/{id}
```

---

### Update Tiket
```
PUT /api/staff/tiket/{id}
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "id_pengunjung": 1,
    "id_wahana": 1,
    "tipe": "student",
    "total_bayar": 50000
}
```

---

### Delete Tiket
```
DELETE /api/staff/tiket/{id}
Authorization: Bearer {token}
```

---

## 4. Transaksi CRUD Endpoints (Staff Only)

### Create Transaksi
```
POST /api/staff/transaksi
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "id_tiket": 1,
    "metode_pembayaran": "cash",
    "jumlah_bayar": 75000
}
```

---

### Read All Transaksi
```
GET /api/transaksi
```

---

### Read Single Transaksi
```
GET /api/transaksi/{id}
```

---

### Update Transaksi
```
PUT /api/staff/transaksi/{id}
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "id_tiket": 1,
    "metode_pembayaran": "debit",
    "jumlah_bayar": 75000
}
```

---

### Delete Transaksi
```
DELETE /api/staff/transaksi/{id}
Authorization: Bearer {token}
```

---

## Error Responses

### 401 Unauthorized (Invalid Token)
```json
{
    "success": false,
    "message": "Unauthenticated."
}
```

### 403 Forbidden (Not a Staff)
```json
{
    "success": false,
    "message": "Anda tidak memiliki akses sebagai staff"
}
```

### 422 Validation Error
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

## Catatan Penting

1. Semua endpoint CRUD yang dilindungi staff memerlukan authentication token
2. Token diperoleh dari endpoint login dan harus disertakan di header: `Authorization: Bearer {token}`
3. Hanya user dengan role 'staff' atau 'admin' yang dapat mengakses endpoint CRUD
4. Endpoint read (GET) untuk wahana, tiket, dan transaksi bersifat public (tidak memerlukan authentication)
