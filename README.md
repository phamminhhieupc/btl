# BTLWeb

Du an web ban quat theo mo hinh MVC (PHP thu cong, khong framework).

## Cau truc thu muc

```text
BTLWeb/
├─ app/
│  ├─ Controllers/         # Dieu huong request, goi Model, tra View/JSON
│  ├─ Models/              # Xu ly du lieu va truy van CSDL
│  ├─ Views/               # Giao dien (layouts, products, customers, orders, ...)
│  ├─ core/                # Thanh phan nen (neu co)
│  ├─ helpers/             # Ham ho tro dung chung
│  ├─ middlewares/         # Kiem tra quyen, xac thuc, ...
│  └─ services/            # SQL dump, service scripts
├─ config/
│  ├─ config.php           # Cau hinh ung dung (app_name, base_url, timezone...)
│  └─ database.php         # Ket noi CSDL (PDO)
├─ database/
│  ├─ migrations/          # Script tao/sua bang
│  └─ seeders/             # Du lieu mau
├─ public/
│  ├─ assets/              # CSS/JS/Images
│  └─ index.php            # Front Controller, diem vao chinh
├─ routes/                 # Dinh nghia route (neu tach rieng)
├─ storage/                # logs, cache, sessions, uploads
├─ tests/                  # Kiem thu
├─ docs/                   # Tai lieu du an
└─ vendor/                 # Thu vien composer (neu co)
```

## Luong MVC hien tai

1. Client goi vao `public/index.php`.
2. `index.php` doc `controller` va `action` tu query string.
3. Controller trong `app/Controllers` duoc tao instance va chay method.
4. Controller goi Model trong `app/Models` de xu ly du lieu.
5. Controller render View trong `app/Views` hoac tra JSON.

Vi du URL:

- `?controller=product&action=index`
- `?controller=customer&action=create`
- `?controller=order&action=edit&id=1`

## CSDL

- Ten CSDL: `quan_li_ban_quat`
- File dump: `app/services/quan_ly_ban_quat.sql`
- Ket noi hien tai su dung PDO trong `config/database.php`

## Quy uoc dat ten

- Controller: `ProductController`, `CustomerController`, ...
- Model: `ProductModel`, `CategoryModel`, ...
- View: `app/Views/<module>/<action>.php`

## Ghi chu

- `composer.json` hien dang trong (can cap nhat neu muon dung PSR-4 autoload).
- Co the tach router sang `routes/web.php` de de bao tri hon.
- Nen bo sung middleware auth/permission theo cac bang `users`, `roles`, `permissions`.
