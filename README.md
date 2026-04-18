# 📋 Vazifalar Boshqaruvi - PHP Mini Loyihasi

Zamonaviy PHP-da yozilgan oddiy ammo kuchli vazifa boshqaruvi tizimi.

## 🎯 Xususiyatlar

- ✅ REST API (GET, POST, PUT, DELETE)
- ✅ SQLite ma'lumotlar bazasi
- ✅ JSON formatida ma'lumot almashinishi
- ✅ Oddiy va chiroyli web-interfeys
- ✅ Vazifalarni status bo'yicha filtrlash
- ✅ Muhimlik darajasi ta'yinlash (Kam, Odiy, Yuqori)
- ✅ CORS qo'llabi

## 📁 Papka Strukturasi

```
php/
├── index.php          # API router va endpoyntlari
├── config.php         # Database konfiguratsiyasi
├── TaskAPI.php        # API klassikasi
├── app.html           # Web-interfeys
├── tasks.db           # SQLite ma'lumotlar bazasi (avtomatik yaratiladi)
└── README.md          # Bu fayl
```

## 🚀 Ishga tushirish

### 1-usul: PHP o'rnatilgan kompyuterdan

```bash
cd c:\Users\USER\Desktop\php
php -S localhost:8000
```

Keyin brauzerda `http://localhost:8000/app.html` ni oching.

### 2-usul: Apache yoki Nginx orqali

Agar Apache/Nginx o'rnatilgan bo'lsa, loyiha papkasini web-root papkasiga ko'chiring.

## 📡 API Endpoyntlari

### Barcha vazifalarni olish
```
GET /index.php/api/tasks
```

### Bitta vazifani olish
```
GET /index.php/api/tasks/1
```

### Statusga asosan filtrlash
```
GET /index.php/api/tasks?status=pending
```

### Yangi vazifa qo'shish
```
POST /index.php/api/tasks
Content-Type: application/json

{
  "title": "Vazifa sarlavhasi",
  "description": "Tafsilotlar",
  "priority": "high"
}
```

### Vazifani yangilash
```
PUT /index.php/api/tasks/1
Content-Type: application/json

{
  "status": "completed",
  "priority": "normal"
}
```

### Vazifani o'chirish
```
DELETE /index.php/api/tasks/1
```

## 🗂️ Ma'lumotlar Bazasi

Vazifalar jadval:
- `id` - Raqamli identifikator
- `title` - Vazifaning sarlavhasi
- `description` - Tafsilotlar
- `status` - Status (pending/completed)
- `priority` - Muhimlik (low/normal/high)
- `created_at` - Yaratilgan vaqti
- `updated_at` - Yangilangan vaqti

## 🛠️ Texnologiyalar

- **PHP 7.4+** - Server-side
- **SQLite** - Ma'lumotlar bazasi
- **HTML5/CSS3** - Frontend
- **JavaScript (Vanilla)** - Frontend logikasi
- **JSON** - Ma'lumot almashinishi

## 💡 Konfiguratsiya

Agar ma'lumotlar bazasini boshqa joyga ko'chirmoqchi bo'lsangiz, `config.php` faylida `DB_PATH` o'zgaruvchisini o'zgartiring.

```php
define('DB_PATH', '/path/to/your/tasks.db');
```

## 📝 Misol: cURL bilan ma'lumot jo'natish

```bash
# Yangi vazifa qo'shish
curl -X POST http://localhost:8000/index.php/api/tasks \
  -H "Content-Type: application/json" \
  -d '{"title":"Mening vazifam","description":"Test","priority":"high"}'

# Barcha vazifalarni olish
curl http://localhost:8000/index.php/api/tasks

# Vazifani yangilash
curl -X PUT http://localhost:8000/index.php/api/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{"status":"completed"}'

# Vazifani o'chirish
curl -X DELETE http://localhost:8000/index.php/api/tasks/1
```

## 🔒 Xavfsizlik Eslatmalari

Ushbu proyekt o'quv maqsadiga mos. Production-da qo'llanish uchun:
- Kiritilgan ma'lumotlarni validation qilish
- SQL injection-dan himoya qilish (PDO foydalanilyapti)
- Authentication qo'shish
- Rate limiting qo'shish
- HTTPS foydalanish

## 📄 Litsenziya

MIT Litsenziyasi

## 👨‍💻 Muallif
Sanjarbek Otabekov

Modern PHP Loyihasi - 2026

---

**Barchaga omad!** 🎉
