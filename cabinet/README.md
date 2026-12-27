# Cabinet dentaire (PHP 8.1+, MySQL/MariaDB)
URL : http://localhost/cabinet/public/

## Windows (XAMPP)
1. Copier le dossier dans C:\xampp\htdocs\cabinet, démarrer Apache et MySQL.
2. phpMyAdmin > Importer > database.sql (base neuve uniquement).
3. Dans ce dossier : C:\xampp\php\php.exe creer_comptes.php (noter les mots de passe).

## Linux (Apache)
1. sudo apt install apache2 libapache2-mod-php php-mysql php-mbstring mariadb-server
2. Copier le dossier dans /var/www/html/cabinet
3. Base neuve : sudo mariadb < database.sql
4. sudo mariadb -e "CREATE USER 'cabinet'@'127.0.0.1' IDENTIFIED BY 'Cabinet2026'; GRANT ALL ON cabinet.* TO 'cabinet'@'127.0.0.1';"
5. Créer config/database.local.php :
   <?php return ['dsn'=>'mysql:host=127.0.0.1;dbname=cabinet;charset=utf8mb4','user'=>'cabinet','password'=>'Cabinet2026'];
6. printf '<Directory /var/www/html/cabinet>\nAllowOverride All\n</Directory>\n' | sudo tee /etc/apache2/conf-available/cabinet.conf
   sudo a2enconf cabinet && sudo systemctl restart apache2
7. php creer_comptes.php (une seule fois)
