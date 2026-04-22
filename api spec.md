# Dokumentasi API News Portal

API yang digunakan di Project Laravel News Portal

## Base URL

```
http://127.0.0.1:8000
```

---

## Categories

### GET /categories

Mengambil semua data kategori.

**Response:**
- 200 (OK - Request Berhasil)
```
[
    {
        "id": 1,
        "name": "Teknologi",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    },
    {
        "id": 2,
        "name": "Olahraga",
        "created_at": "2024-01-02T00:00:00.000000Z",
        "updated_at": "2024-01-02T00:00:00.000000Z"
    }
]
```

---

### GET /categories/{id}

Mengambil data kategori berdasarkan ID.

**Parameter:**
- `id` (integer) - ID dari kategori

**Response:**
- 200 (OK - Request Berhasil)
```
{
    "id": 1,
    "name": "Teknologi",
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
}
```
- 404 (Not Found - Data Tidak Ditemukan)
```
{
    "message": "Data tidak ditemukan"
}
```

---

### POST /categories

Menambahkan kategori baru.

**Request Body:**
- `name` (string, wajib) - Nama kategori

**Contoh Request Body:**
```
{
    "name": "Politik"
}
```

**Response:**
- 200 (OK - Kategori Berhasil Ditambahkan)
```
{
    "message": "Kategori berhasil ditambahkan"
}
```
- 422 (Unprocessable Entity - Validasi Gagal)
```
{
    "message": "The name field is required.",
    "errors": {
        "name": ["The name field is required."]
    }
}
```

---

### PUT /categories/{id}

Mengupdate data kategori berdasarkan ID.

**Parameter:**
- `id` (integer) - ID dari kategori

**Request Body:**
- `name` (string, wajib) - Nama kategori baru

**Contoh Request Body:**
```
{
    "name": "Hiburan"
}
```

**Response:**
- 200 (OK - Kategori Berhasil Diupdate)
```
{
    "message": "Kategori berhasil diupdate"
}
```
- 404 (Not Found - Data Tidak Ditemukan)
```
{
    "message": "Data tidak ditemukan"
}
```
- 422 (Unprocessable Entity - Validasi Gagal)
```
{
    "message": "The name field is required.",
    "errors": {
        "name": ["The name field is required."]
    }
}
```

---

### DELETE /categories/{id}

Menghapus kategori berdasarkan ID.

**Parameter:**
- `id` (integer) - ID dari kategori

**Response:**
- 200 (OK - Kategori Berhasil Dihapus)
```
{
    "message": "Kategori berhasil dihapus"
}
```
- 404 (Not Found - Data Tidak Ditemukan)
```
{
    "message": "Data tidak ditemukan"
}
```

---

## News

### GET /news

Mengambil semua data berita, diurutkan dari yang terbaru.

**Response:**
- 200 (OK - Request Berhasil)
```
[
    {
        "id": 1,
        "title": "Judul Berita Pertama",
        "content": "Isi konten berita di sini...",
        "category_id": 1,
        "created_at": "2024-01-05T10:00:00.000000Z",
        "updated_at": "2024-01-05T10:00:00.000000Z"
    },
    {
        "id": 2,
        "title": "Judul Berita Kedua",
        "content": "Isi konten berita di sini...",
        "category_id": 2,
        "created_at": "2024-01-04T09:00:00.000000Z",
        "updated_at": "2024-01-04T09:00:00.000000Z"
    }
]
```

---

## HTTP Status Code

- 200 (OK - Request Berhasil)
- 404 (Not Found - Data Tidak Ditemukan)
- 422 (Unprocessable Entity - Validasi Request Gagal)
- 500 (Internal Server Error - Terjadi Kesalahan Server)