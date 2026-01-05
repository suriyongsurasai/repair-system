
# ระบบแจ้งซ่อมคอมพิวเตอร์ (ส่วนที่ 1–2) — Starter (PHP + MySQL + LINE Login)

โฟลเดอร์นี้คือ Starter Project สำหรับส่วนที่ 1 และ 2:
- ส่วนที่ 1: หน้า Login (username/password + Login ด้วย LINE)
- ส่วนที่ 2: หน้าลงทะเบียน (สำหรับผู้ที่ Login ด้วย LINE ครั้งแรก) + สมัครแบบปกติ

## ติดตั้งแบบย่อ
1) ติดตั้ง PHP 8+, MySQL 5.7+/8+, Apache/Nginx
2) สร้างฐานข้อมูล `repair_system` แล้วนำเข้าไฟล์ `schema.sql`
3) เปิด `db.php` แล้วแก้ค่าต่อไปนี้ให้เหมาะสมกับเครื่องคุณ:
   - `$DB_HOST`, `$DB_USER`, `$DB_PASS`, `$DB_NAME`
   - `$BASE_URL` เช่น `http://localhost/repair-system-parts1-2`
   - `$LINE_CLIENT_ID`, `$LINE_CLIENT_SECRET`
   - ตั้งค่า Redirect URL ใน LINE Developers เป็น: `{$BASE_URL}/line_callback.php`
4) ตั้ง DocumentRoot/VirtualHost ให้เข้าถึงโฟลเดอร์นี้ได้
5) เปิด `index.php` เพื่อเริ่มใช้งาน (ลองสมัครผู้ใช้ปกติได้ที่ `register.php`)

> เมื่อ Login สำเร็จ จะนำไปยัง `welcome.php` (หน้าเช็คว่าเข้าได้จริง)
> ในส่วนจริงของโปรเจกต์คุณอาจเปลี่ยนปลายทางไปยังหน้าถัดไป เช่น `report.php`

## โครงสร้างไฟล์
```
repair-system-parts1-2/
│── README.md
│── schema.sql
│── db.php
│── index.php
│── register.php
│── line_login.php
│── line_callback.php
│── register_line.php
│── welcome.php
│── logout.php
└─ assets/
   ├─ css/style.css
   └─ js/app.js
```
