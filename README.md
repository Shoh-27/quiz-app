# 🎯 Quiz Platforma

Laravel asosida ishlab chiqilgan onlayn quiz (test o‘yin) platformasi.  
Foydalanuvchilar savollarga vaqt cheklovida javob berishadi, ball yig‘ishadi va **leaderboard** (reyting jadvali) orqali natijalarni ko‘rishlari mumkin.  
Shuningdek, **multiplayer (xona yaratish)** funksiyasi ham qo‘shilgan.

---

## 🚀 Texnologiyalar
- **Backend**: Laravel 10+
- **Frontend**: Blade, Bootstrap, JavaScript
- **Realtime**: Laravel Echo + Pusher / Soket.io
- **Database**: MySQL
- **Auth**: Laravel Breeze / Jetstream (yoki standart auth)

---

## ⚙️ O‘rnatish
1. Repozitoriyani clone qiling:
   ```bash
   git clone https://github.com/username/quiz-app.git
   cd quiz-app
composer install
npm install && npm run build

## ⚙️ .env sozlash
  cp .env.example .env
php artisan key:generate
🕹️ Foydalanish

Admin panel orqali quiz va savollar qo‘shing.

Har bir savolga javob variantlari JSON shaklda saqlanadi:

["Option A", "Option B", "Option C", "Option D"]


Foydalanuvchilar Play tugmasi orqali testni boshlashadi.

Har bir savolda vaqt cheklovi bor.

Natijalar leaderboard orqali real-time yangilanadi.



