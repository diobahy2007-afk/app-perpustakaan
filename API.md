# Dokumentasi API - Perpustakaan Digital Kampus

Base URL: `http://127.0.0.1:8000/api`
Header wajib: `Accept: application/json`
Semua endpoint bersifat publik (tanpa autentikasi).

## Ringkasan Endpoint

| No | Method | URL | Body | Status | Contoh Response |
|----|--------|-----|------|--------|-----------------|
| 1 | GET | `/api/books` | - | 200 | [lihat 1](#1-get-apibooks) |
| 2 | GET | `/api/books/{id}` | - | 200, 404 | [lihat 2](#2-get-apibooksid) |
| 3 | POST | `/api/books` | JSON buku | 201, 422 | [lihat 3](#3-post-apibooks) |
| 4 | PUT | `/api/books/{id}` | JSON buku | 200, 422, 404 | [lihat 4](#4-put-apibooksid) |
| 5 | DELETE | `/api/books/{id}` | - | 200, 404 | [lihat 5](#5-delete-apibooksid) |
| 6 | GET | `/api/members` | - | 200 | [lihat 6](#6-get-apimembers) |
| 7 | GET | `/api/members/{id}` | - | 200, 404 | [lihat 7](#7-get-apimembersid) |
| 8 | GET | `/api/loans` | - | 200 | [lihat 8](#8-get-apiloans) |
| 9 | POST | `/api/loans` | JSON peminjaman | 201, 422 | [lihat 9](#9-post-apiloans) |
| 10 | PUT | `/api/loans/{id}/kembalikan` | - | 200, 404 | [lihat 10](#10-put-apiloansidkembalikan) |
| 11 | GET | `/api/stats` | - | 200 | [lihat 11](#11-get-apistats) |

## Detail Endpoint

### 1. GET /api/books
Query opsional: `judul`, `category_id`.

**Sukses (200 OK)**
```json
{
    "data": [
        {
            "id": 2,
            "judul": "WII",
            "penulis": "Ali",
            "penerbit": "ligma",
            "tahun_terbit": "2021",
            "isbn": null,
            "stok": 1,
            "sampul": null,
            "category": {
                "id": 1,
                "nama_kategori": "Fiksi"
            },
            "created_at": "2026-10-07T08:59:59.000000Z",
            "updated_at": "2026-10-07T08:59:59.000000Z"
        }
    ],
    "links": {
        "first": "http://127.0.0.1:8000/api/books?page=1",
        "last": "http://127.0.0.1:8000/api/books?page=1",
        "prev": null,
        "next": null
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 1,
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "page": null,
                "active": false
            },
            {
                "url": "http://127.0.0.1:8000/api/books?page=1",
                "label": "1",
                "page": 1,
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "page": null,
                "active": false
            }
        ],
        "path": "http://127.0.0.1:8000/api/books",
        "per_page": 10,
        "to": 1,
        "total": 1
    }
}
```

### 2. GET /api/books/{id}

**Sukses (200 OK)**
```json
{
    "data": {
        "id": 2,
        "judul": "WII",
        "penulis": "Ali",
        "penerbit": "ligma",
        "tahun_terbit": "2021",
        "isbn": null,
        "stok": 1,
        "sampul": null,
        "category": {
            "id": 1,
            "nama_kategori": "Fiksi"
        },
        "created_at": "2026-10-07T08:59:59.000000Z",
        "updated_at": "2026-10-07T08:59:59.000000Z"
    }
}
```

**Gagal (404 Not Found)**
```json
{
    "message": "No query results for model [App\\Models\\Book] 99999",
    "exception": "Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException",
    "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/Handler.php",
    "line": 668,
    "trace": [
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/Handler.php",
            "line": 616,
            "function": "prepareException",
            "class": "Illuminate\\Foundation\\Exceptions\\Handler",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Pipeline.php",
            "line": 51,
            "function": "render",
            "class": "Illuminate\\Foundation\\Exceptions\\Handler",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 182,
            "function": "handleException",
            "class": "Illuminate\\Routing\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php",
            "line": 50,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Routing\\Middleware\\SubstituteBindings",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 137,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 821,
            "function": "then",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 800,
            "function": "runRouteWithinStack",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 764,
            "function": "runRoute",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 753,
            "function": "dispatchToRoute",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php",
            "line": 200,
            "function": "dispatch",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 180,
            "function": "Illuminate\\Foundation\\Http\\{closure}",
            "class": "Illuminate\\Foundation\\Http\\Kernel",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php",
            "line": 21,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php",
            "line": 31,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\ConvertEmptyStringsToNull",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php",
            "line": 21,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php",
            "line": 51,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\TrimStrings",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php",
            "line": 27,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\ValidatePostSize",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php",
            "line": 109,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\PreventRequestsDuringMaintenance",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php",
            "line": 74,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\HandleCors",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php",
            "line": 58,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\TrustProxies",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php",
            "line": 22,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\InvokeDeferredCallbacks",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php",
            "line": 26,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\ValidatePathEncoding",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 137,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php",
            "line": 175,
            "function": "then",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php",
            "line": 144,
            "function": "sendRequestThroughRouter",
            "class": "Illuminate\\Foundation\\Http\\Kernel",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Application.php",
            "line": 1220,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Kernel",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/public/index.php",
            "line": 20,
            "function": "handleRequest",
            "class": "Illuminate\\Foundation\\Application",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php",
            "line": 23,
            "function": "require_once"
        }
    ]
}
```

### 3. POST /api/books

**Body**
```json
{
    "judul": "Buku Sukses",
    "penulis": "Saya",
    "penerbit": "Saya Juga",
    "tahun_terbit": 2026,
    "isbn": "1234567890",
    "stok": 5,
    "category_id": 1
}
```

**Sukses (201 Created)**
```json
{
    "data": {
        "id": 4,
        "judul": "Buku Sukses",
        "penulis": "Saya",
        "penerbit": "Saya Juga",
        "tahun_terbit": 2026,
        "isbn": "1234567890",
        "stok": 5,
        "sampul": null,
        "category": {
            "id": 1,
            "nama_kategori": "Fiksi"
        },
        "created_at": "2026-12-04T02:54:04.000000Z",
        "updated_at": "2026-12-04T02:54:04.000000Z"
    }
}
```

**Gagal (422 Unprocessable Content)**
```json
{
    "message": "Judul buku wajib diisi. (and 5 more errors)",
    "errors": {
        "judul": [
            "Judul buku wajib diisi."
        ],
        "penulis": [
            "Nama penulis wajib diisi."
        ],
        "penerbit": [
            "Nama penerbit wajib diisi."
        ],
        "tahun_terbit": [
            "Tahun terbit wajib diisi."
        ],
        "stok": [
            "Stok wajib diisi."
        ],
        "category_id": [
            "Kategori wajib dipilih."
        ]
    }
}
```

### 4. PUT /api/books/{id}

**Body**
```json
{
    "judul": "Buku Sukses 2",
    "penulis": "Saya",
    "penerbit": "Saya Juga",
    "tahun_terbit": 2026,
    "isbn": "0987654321",
    "stok": 10,
    "category_id": 1
}
```

**Sukses (200 OK)**
```json
{
    "data": {
        "id": 4,
        "judul": "Buku Sukses 2",
        "penulis": "Saya",
        "penerbit": "Saya Juga",
        "tahun_terbit": 2026,
        "isbn": "0987654321",
        "stok": 10,
        "sampul": null,
        "category": {
            "id": 1,
            "nama_kategori": "Fiksi"
        },
        "created_at": "2026-12-04T02:54:04.000000Z",
        "updated_at": "2026-12-04T03:23:02.000000Z"
    }
}
```

**Gagal (422 Unprocessable Content)**
```json
{
    "message": "The judul field is required. (and 5 more errors)",
    "errors": {
        "judul": [
            "The judul field is required."
        ],
        "penulis": [
            "The penulis field is required."
        ],
        "penerbit": [
            "The penerbit field is required."
        ],
        "tahun_terbit": [
            "The tahun terbit field is required."
        ],
        "stok": [
            "The stok field is required."
        ],
        "category_id": [
            "The category id field is required."
        ]
    }
}
```

### 5. DELETE /api/books/{id}

**Sukses (200 OK)**
```json
{
    "message": "Buku berhasil dihapus."
}
```

**Gagal (404 Not Found)**
```json
{
    "message": "No query results for model [App\\Models\\Book] 99999",
    "exception": "Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException",
    "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/Handler.php",
    "line": 668,
    "trace": [
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/Handler.php",
            "line": 616,
            "function": "prepareException",
            "class": "Illuminate\\Foundation\\Exceptions\\Handler",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Pipeline.php",
            "line": 51,
            "function": "render",
            "class": "Illuminate\\Foundation\\Exceptions\\Handler",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 182,
            "function": "handleException",
            "class": "Illuminate\\Routing\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php",
            "line": 50,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Routing\\Middleware\\SubstituteBindings",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 137,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 821,
            "function": "then",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 800,
            "function": "runRouteWithinStack",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 764,
            "function": "runRoute",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 753,
            "function": "dispatchToRoute",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php",
            "line": 200,
            "function": "dispatch",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 180,
            "function": "Illuminate\\Foundation\\Http\\{closure}",
            "class": "Illuminate\\Foundation\\Http\\Kernel",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php",
            "line": 21,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php",
            "line": 31,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\ConvertEmptyStringsToNull",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php",
            "line": 21,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php",
            "line": 51,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\TrimStrings",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php",
            "line": 27,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\ValidatePostSize",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php",
            "line": 109,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\PreventRequestsDuringMaintenance",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php",
            "line": 74,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\HandleCors",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php",
            "line": 58,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\TrustProxies",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php",
            "line": 22,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\InvokeDeferredCallbacks",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php",
            "line": 26,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\ValidatePathEncoding",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 137,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php",
            "line": 175,
            "function": "then",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php",
            "line": 144,
            "function": "sendRequestThroughRouter",
            "class": "Illuminate\\Foundation\\Http\\Kernel",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Application.php",
            "line": 1220,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Kernel",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/public/index.php",
            "line": 20,
            "function": "handleRequest",
            "class": "Illuminate\\Foundation\\Application",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php",
            "line": 23,
            "function": "require_once"
        }
    ]
}
```

### 6. GET /api/members

**Sukses (200 OK)**
```json
{
    "data": [
        {
            "id": 1,
            "nama": "yuyu",
            "nim": "1234",
            "email": "budi@gmail.com",
            "nomor_telepon": "0812345679",
            "alamat": "Surp",
            "status": "nonaktif",
            "created_at": "2026-10-07T09:11:03.000000Z",
            "updated_at": "2026-10-07T09:16:41.000000Z"
        },
        {
            "id": 2,
            "nama": "Hartono",
            "nim": "23456789",
            "email": "harto@gmail.com",
            "nomor_telepon": "082345678",
            "alamat": "Suri",
            "status": "aktif",
            "created_at": "2026-10-07T09:11:53.000000Z",
            "updated_at": "2026-10-07T09:11:53.000000Z"
        },
        {
            "id": 3,
            "nama": "Umi",
            "nim": "1235",
            "email": "umi@gmail.com",
            "nomor_telepon": "19048",
            "alamat": "Suro",
            "status": "nonaktif",
            "created_at": "2026-10-07T09:12:28.000000Z",
            "updated_at": "2026-10-07T09:12:28.000000Z"
        },
        {
            "id": 4,
            "nama": "Uri",
            "nim": "38593",
            "email": "urii@gmail.com",
            "nomor_telepon": "3342",
            "alamat": "Sure",
            "status": "aktif",
            "created_at": "2026-10-07T09:13:28.000000Z",
            "updated_at": "2026-10-07T09:13:28.000000Z"
        }
    ],
    "links": {
        "first": "http://127.0.0.1:8000/api/members?page=1",
        "last": "http://127.0.0.1:8000/api/members?page=1",
        "prev": null,
        "next": null
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 1,
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "page": null,
                "active": false
            },
            {
                "url": "http://127.0.0.1:8000/api/members?page=1",
                "label": "1",
                "page": 1,
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "page": null,
                "active": false
            }
        ],
        "path": "http://127.0.0.1:8000/api/members",
        "per_page": 10,
        "to": 4,
        "total": 4
    }
}
```

### 7. GET /api/members/{id}

**Sukses (200 OK)**
```json
{
    "data": {
        "id": 1,
        "nama": "yuyu",
        "nim": "1234",
        "email": "budi@gmail.com",
        "nomor_telepon": "0812345679",
        "alamat": "Surp",
        "status": "nonaktif",
        "created_at": "2026-10-07T09:11:03.000000Z",
        "updated_at": "2026-10-07T09:16:41.000000Z"
    }
}
```

**Gagal (404 Not Found)**
```json
{
    "message": "No query results for model [App\\Models\\Member] 99999",
    "exception": "Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException",
    "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/Handler.php",
    "line": 668,
    "trace": [
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/Handler.php",
            "line": 616,
            "function": "prepareException",
            "class": "Illuminate\\Foundation\\Exceptions\\Handler",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Pipeline.php",
            "line": 51,
            "function": "render",
            "class": "Illuminate\\Foundation\\Exceptions\\Handler",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 182,
            "function": "handleException",
            "class": "Illuminate\\Routing\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php",
            "line": 50,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Routing\\Middleware\\SubstituteBindings",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 137,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 821,
            "function": "then",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 800,
            "function": "runRouteWithinStack",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 764,
            "function": "runRoute",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 753,
            "function": "dispatchToRoute",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php",
            "line": 200,
            "function": "dispatch",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 180,
            "function": "Illuminate\\Foundation\\Http\\{closure}",
            "class": "Illuminate\\Foundation\\Http\\Kernel",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php",
            "line": 21,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php",
            "line": 31,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\ConvertEmptyStringsToNull",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php",
            "line": 21,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php",
            "line": 51,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\TrimStrings",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php",
            "line": 27,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\ValidatePostSize",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php",
            "line": 109,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\PreventRequestsDuringMaintenance",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php",
            "line": 74,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\HandleCors",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php",
            "line": 58,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\TrustProxies",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php",
            "line": 22,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\InvokeDeferredCallbacks",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php",
            "line": 26,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\ValidatePathEncoding",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 137,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php",
            "line": 175,
            "function": "then",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php",
            "line": 144,
            "function": "sendRequestThroughRouter",
            "class": "Illuminate\\Foundation\\Http\\Kernel",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Application.php",
            "line": 1220,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Kernel",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/public/index.php",
            "line": 20,
            "function": "handleRequest",
            "class": "Illuminate\\Foundation\\Application",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php",
            "line": 23,
            "function": "require_once"
        }
    ]
}
```

### 8. GET /api/loans

**Sukses (200 OK)**
```json
{
    "data": [
        {
            "id": 1,
            "member": {
                "id": 2,
                "nama": "Hartono"
            },
            "petugas": {
                "id": 1,
                "name": "Harmon Parisian"
            },
            "tanggal_pinjam": "2026-11-15",
            "tanggal_kembali": "2026-11-16",
            "tanggal_dikembalikan": "2026-11-15",
            "status": "dikembalikan",
            "books": [
                {
                    "id": 2,
                    "judul": "WII"
                }
            ]
        },
        {
            "id": 2,
            "member": {
                "id": 1,
                "nama": "yuyu"
            },
            "petugas": {
                "id": 1,
                "name": "Harmon Parisian"
            },
            "tanggal_pinjam": "2026-11-16",
            "tanggal_kembali": "2026-11-17",
            "tanggal_dikembalikan": null,
            "status": "terlambat",
            "books": [
                {
                    "id": 2,
                    "judul": "WII"
                }
            ]
        },
        {
            "id": 3,
            "member": {
                "id": 4,
                "nama": "Uri"
            },
            "petugas": {
                "id": 1,
                "name": "Harmon Parisian"
            },
            "tanggal_pinjam": "2026-11-15",
            "tanggal_kembali": "2026-11-16",
            "tanggal_dikembalikan": null,
            "status": "dipinjam",
            "books": [
                {
                    "id": 2,
                    "judul": "WII"
                }
            ]
        },
        {
            "id": 4,
            "member": {
                "id": 1,
                "nama": "yuyu"
            },
            "petugas": {
                "id": 3,
                "name": "Petugas Satu"
            },
            "tanggal_pinjam": "2026-11-01",
            "tanggal_kembali": "2026-11-04",
            "tanggal_dikembalikan": null,
            "status": "dipinjam",
            "books": [
                {
                    "id": 2,
                    "judul": "WII"
                }
            ]
        },
        {
            "id": 5,
            "member": {
                "id": 1,
                "nama": "yuyu"
            },
            "petugas": {
                "id": 3,
                "name": "Petugas Satu"
            },
            "tanggal_pinjam": "2026-11-20",
            "tanggal_kembali": "2026-11-22",
            "tanggal_dikembalikan": "2026-11-20",
            "status": "dikembalikan",
            "books": [
                {
                    "id": 2,
                    "judul": "WII"
                }
            ]
        }
    ],
    "links": {
        "first": "http://127.0.0.1:8000/api/loans?page=1",
        "last": "http://127.0.0.1:8000/api/loans?page=1",
        "prev": null,
        "next": null
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 1,
        "links": [
            {
                "url": null,
                "label": "&laquo; Previous",
                "page": null,
                "active": false
            },
            {
                "url": "http://127.0.0.1:8000/api/loans?page=1",
                "label": "1",
                "page": 1,
                "active": true
            },
            {
                "url": null,
                "label": "Next &raquo;",
                "page": null,
                "active": false
            }
        ],
        "path": "http://127.0.0.1:8000/api/loans",
        "per_page": 10,
        "to": 5,
        "total": 5
    }
}
```

### 9. POST /api/loans

**Body**
```json
{
    "member_id": 1,
    "user_id": 1,
    "tanggal_pinjam": "2026-11-15",
    "tanggal_kembali": "2026-11-22",
    "book_ids": [2]
}
```

**Sukses (201 Created)**
```json
{
    "data": {
        "id": 6,
        "member": {
            "id": 1,
            "nama": "yuyu"
        },
        "petugas": {
            "id": 1,
            "name": "Harmon Parisian"
        },
        "tanggal_pinjam": "2026-11-15",
        "tanggal_kembali": "2026-11-22",
        "tanggal_dikembalikan": null,
        "status": "dipinjam",
        "books": [
            {
                "id": 2,
                "judul": "WII"
            }
        ]
    }
}
```

**Gagal (422 Unprocessable Content)**
```json
{
    "message": "Anggota wajib dipilih. (and 4 more errors)",
    "errors": {
        "member_id": [
            "Anggota wajib dipilih."
        ],
        "user_id": [
            "Petugas (user_id) wajib diisi."
        ],
        "tanggal_pinjam": [
            "Tanggal pinjam wajib diisi."
        ],
        "tanggal_kembali": [
            "Tanggal kembali wajib diisi."
        ],
        "book_ids": [
            "Pilih minimal satu buku."
        ]
    }
}
```

### 10. PUT /api/loans/{id}/kembalikan

**Sukses (200 OK)**
```json
{
    "data": {
        "id": 6,
        "member": {
            "id": 1,
            "nama": "yuyu"
        },
        "petugas": {
            "id": 1,
            "name": "Harmon Parisian"
        },
        "tanggal_pinjam": "2026-11-15",
        "tanggal_kembali": "2026-11-22",
        "tanggal_dikembalikan": "2026-12-04",
        "status": "dikembalikan",
        "books": [
            {
                "id": 2,
                "judul": "WII"
            }
        ]
    }
}
```
**Gagal (404 Not Found)**
```json
{
    "message": "No query results for model [App\\Models\\Loan] 99999",
    "exception": "Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException",
    "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/Handler.php",
    "line": 668,
    "trace": [
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/Handler.php",
            "line": 616,
            "function": "prepareException",
            "class": "Illuminate\\Foundation\\Exceptions\\Handler",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Pipeline.php",
            "line": 51,
            "function": "render",
            "class": "Illuminate\\Foundation\\Exceptions\\Handler",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 182,
            "function": "handleException",
            "class": "Illuminate\\Routing\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php",
            "line": 50,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Routing\\Middleware\\SubstituteBindings",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 137,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 821,
            "function": "then",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 800,
            "function": "runRouteWithinStack",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 764,
            "function": "runRoute",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Routing/Router.php",
            "line": 753,
            "function": "dispatchToRoute",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php",
            "line": 200,
            "function": "dispatch",
            "class": "Illuminate\\Routing\\Router",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 180,
            "function": "Illuminate\\Foundation\\Http\\{closure}",
            "class": "Illuminate\\Foundation\\Http\\Kernel",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php",
            "line": 21,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php",
            "line": 31,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\ConvertEmptyStringsToNull",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php",
            "line": 21,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php",
            "line": 51,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\TrimStrings",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php",
            "line": 27,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\ValidatePostSize",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php",
            "line": 109,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\PreventRequestsDuringMaintenance",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php",
            "line": 74,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\HandleCors",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php",
            "line": 58,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\TrustProxies",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php",
            "line": 22,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Middleware\\InvokeDeferredCallbacks",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php",
            "line": 26,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 219,
            "function": "handle",
            "class": "Illuminate\\Http\\Middleware\\ValidatePathEncoding",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php",
            "line": 137,
            "function": "Illuminate\\Pipeline\\{closure}",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php",
            "line": 175,
            "function": "then",
            "class": "Illuminate\\Pipeline\\Pipeline",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php",
            "line": 144,
            "function": "sendRequestThroughRouter",
            "class": "Illuminate\\Foundation\\Http\\Kernel",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/Application.php",
            "line": 1220,
            "function": "handle",
            "class": "Illuminate\\Foundation\\Http\\Kernel",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/public/index.php",
            "line": 20,
            "function": "handleRequest",
            "class": "Illuminate\\Foundation\\Application",
            "type": "->"
        },
        {
            "file": "/home/dio/modul-framework/app-perpustakaan/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php",
            "line": 23,
            "function": "require_once"
        }
    ]
}
```

### 11. GET /api/stats

**Sukses (200 OK)**
```json
{
    "total_buku": 1,
    "total_anggota": 4,
    "peminjaman_aktif": 2
}
```