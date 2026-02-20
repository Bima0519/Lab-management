Lab Management Full (PHP + Node)
--------------------------------
Setup steps:
1. Import sql/lab_management_full.sql into phpMyAdmin (create database lab_management).
2. Copy folder to C:\xampp\htdocs\lab-management-full
3. Edit includes/config.php DB credentials if needed.
4. Start XAMPP (Apache + MySQL).
5. Create admin: open http://localhost/lab-management-full/public/create_admin.php and create admin account, then delete that file.
6. Start Node server:
   - cd to node/
   - npm install
   - node server.js
7. Open frontend: http://localhost/lab-management-full/public/booking_cards.php
Admin panel: http://localhost/lab-management-full/public/admin/dashboard.php (login as admin)
