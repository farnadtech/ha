# راهنمای نصب Cron Jobs

## دو Cron Job مورد نیاز

سیستم به **دو Cron Job جداگانه** نیاز دارد که هر دو باید با زمان‌بندی **هر دقیقه** اجرا شوند.

---

## 1️⃣ Cron Job اول: Laravel Schedule (اصلی)

این Cron Job مسئول مدیریت مزایده‌ها، پرداخت‌ها، و تمام تسک‌های زمان‌بندی شده Laravel است.

### زمان‌بندی:
```
Minute: *
Hour: *
Day: *
Month: *
Weekday: *
```

### دستور (با lsphp):
```bash
/usr/local/bin/lsphp /home/farnad/public_html/harajino/artisan schedule:run >> /dev/null 2>&1
```

### دستور ساده (اگر هاست خطای chaining داد):
```bash
/usr/local/bin/lsphp /home/farnad/public_html/harajino/artisan schedule:run
```

### دستور برای پارس‌پک (فقط PHP file):
```bash
/usr/local/bin/lsphp /home/farnad/public_html/harajino/cron.php
```

---

## 2️⃣ Cron Job دوم: پردازش صف اعلان‌ها

این Cron Job مسئول ارسال اعلان‌های ایمیل و SMS از صف است.

### زمان‌بندی:
```
Minute: *
Hour: *
Day: *
Month: *
Weekday: *
```

### دستور:
```bash
/usr/local/bin/lsphp /home/farnad/public_html/harajino/public/process-notifications.php
```

---

## چرا دو Cron Job؟

- **Cron اول**: مدیریت کلی سیستم (مزایده‌ها، پرداخت‌ها، تسک‌های Laravel)
- **Cron دوم**: پردازش ناهمزمان اعلان‌ها (جلوگیری از کند شدن سایت)

---

## نحوه اضافه کردن در cPanel

1. وارد **cPanel** شوید
2. بخش **Cron Jobs** را باز کنید (در قسمت Advanced)
3. برای **Cron Job اول**:
   - زمان‌بندی: `* * * * *` (Every Minute)
   - Command: دستور اول را کپی کنید
   - روی **Add New Cron Job** کلیک کنید
4. برای **Cron Job دوم**:
   - زمان‌بندی: `* * * * *` (Every Minute)
   - Command: دستور دوم را کپی کنید
   - روی **Add New Cron Job** کلیک کنید

---

## نحوه اضافه کردن در DirectAdmin

1. وارد **DirectAdmin** شوید
2. **Advanced Features** → **Cronjobs**
3. برای هر Cron Job:
   - روی **Add Another Cronjob** کلیک کنید
   - تمام فیلدها را `*` بگذارید
   - Command مربوطه را وارد کنید
   - ذخیره کنید

---

## تصویر نهایی در پنل Cron Jobs شما

پس از تنظیم، باید **دو Cron Job** فعال ببینید:

| Minute | Hour | Day | Month | Weekday | Command |
|--------|------|-----|-------|---------|---------|
| * | * | * | * | * | `/usr/local/bin/lsphp /home/farnad/public_html/harajino/artisan schedule:run` |
| * | * | * | * | * | `/usr/local/bin/lsphp /home/farnad/public_html/harajino/public/process-notifications.php` |

---

## بررسی عملکرد

بعد از تنظیم Cron Jobs:

1. صبر کنید تا یک دقیقه بگذرد
2. وارد پنل مدیریت شوید
3. بخش **لاگ‌ها** یا **اعلان‌ها** را چک کنید
4. اگر Cron Jobs درست کار کنند، باید فعالیت ببینید

---

## عیب‌یابی

### اگر Cron Job اجرا نمی‌شود:

1. **مسیر PHP را چک کنید**: ممکن است `/usr/bin/php` یا `/usr/local/bin/php` باشد
2. **مسیر artisan را چک کنید**: باید مسیر کامل پوشه نصب + `/artisan` باشد
3. **دسترسی‌ها را چک کنید**: فایل‌ها باید قابل اجرا باشند
4. **لاگ Cron را چک کنید**: در cPanel معمولاً در قسمت Cron Jobs لینک لاگ وجود دارد

### خطاهای رایج:

- **"Command chaining operators are not allowed"**: از نسخه ساده بدون `>> /dev/null 2>&1` استفاده کنید
- **"Only PHP scripts are allowed"**: از فایل `cron.php` استفاده کنید
- **"Permission denied"**: دسترسی فایل‌ها را چک کنید (`chmod 755`)

---

## پشتیبانی

اگر مشکلی داشتید:
1. از پشتیبانی هاستینگ مسیر دقیق PHP را بپرسید
2. لاگ‌های Cron را بررسی کنید
3. از پنل مدیریت سایت بخش "راه‌اندازی Cron Job" را مشاهده کنید
