<?php
       $host = 'localhost';
            $dbname = 'ranj7473_antarjemput';
            $username = 'ranj7473_antarjemput';
            $password = 'ranj7473_antarjemput';
            
            // Buat koneksi
            $conn = new mysqli($host, $username, $password, $dbname);
            
            // Periksa koneksi
            if ($conn->connect_error) {
                die("Koneksi gagal: " . $conn->connect_error);
            }
?>