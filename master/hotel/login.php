
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antarjemput.id</title>
        <link rel="icon" href="logoaj1.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #ff0000;
            --primary-dark: #cc0000;
            --primary-light: #ff3333;
            --secondary: #ffffff;
            --secondary-dark: #f5f5f5;
            --secondary-light: #fafafa;
            --success: #2ecc71;
            --danger: #e74c3c;
            --warning: #f39c12;
            --info: #1abc9c;
            --light: #ffffff;
            --dark: #333333;
            --gray: #95a5a6;
        }

        * {
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--secondary-dark);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden !important;
        }

        .login-container {
            background-color: var(--secondary);
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 100%;
            max-width: 400px;
            border-left: 4px solid var(--primary);
            position: relative;
            overflow: hidden;
            margin: 10px 0;
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 0, 0, 0.05) 0%, rgba(255, 255, 255, 0.1) 100%);
            z-index: 0;
        }

        .login-form {
            position: relative;
            z-index: 1;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h2 {
            color: var(--primary);
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .login-header p {
            color: var(--gray);
            font-size: 14px;
            line-height: 1.4;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-weight: 500;
            color: var(--dark);
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid rgba(255, 0, 0, 0.1);
            border-radius: 6px;
            font-size: 14px;
            color: var(--dark);
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(255, 0, 0, 0.25);
            outline: none;
        }

        .form-control::placeholder {
            font-size: 14px;
            color: var(--gray);
        }

        .error-message {
            display: none;
            font-size: 12px;
            color: var(--danger);
            margin-top: 10px;
            text-align: center;
            line-height: 1.4;
        }

        .error-message.show {
            display: block;
        }

        .btn {
            padding: 12px 20px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            gap: 8px;
        }

        .btn i {
            font-size: 14px;
        }

        .btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(255, 0, 0, 0.3);
        }

        .link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .link a:hover {
            text-decoration: underline;
        }

        footer {
            width: 100%;
            text-align: center;
            padding: 10px 0;
            color: var(--primary);
            font-size: 14px;
            margin-top: 10px;
        }

        /* Responsive */
        @media (max-width: 576px) {
            body {
                padding: 15px 10px;
                justify-content: flex-start;
            }

            .login-container {
                padding: 25px 20px;
                max-width: 95%;
                margin: 5px 0;
            }

            .login-header h2 {
                font-size: 20px;
            }

            .login-header p {
                font-size: 13px;
            }

            .form-label {
                font-size: 13px;
            }

            .form-control {
                padding: 10px 12px;
                font-size: 13px;
            }

            .form-control::placeholder {
                font-size: 13px;
            }

            .error-message {
                font-size: 11px;
            }

            .btn {
                padding: 10px 15px;
                font-size: 13px;
            }

            .btn i {
                font-size: 13px;
            }

            .link {
                font-size: 13px;
            }

            footer {
                padding: 8px 0;
                font-size: 12px;
            }
        }

        @media (max-width: 400px) {
            body {
                padding: 12px 8px;
            }

            .login-container {
                padding: 20px 15px;
                max-width: 98%;
            }

            .login-header h2 {
                font-size: 18px;
            }

            .login-header p {
                font-size: 12px;
            }

            .form-label {
                font-size: 12px;
            }

            .form-control {
                padding: 8px 10px;
                font-size: 12px;
            }

            .form-control::placeholder {
                font-size: 12px;
            }

            .error-message {
                font-size: 10px;
            }

            .btn {
                padding: 8px 12px;
                font-size: 12px;
            }

            .btn i {
                font-size: 12px;
            }

            .link {
                font-size: 12px;
            }

            footer {
                font-size: 11px;
            }
        }
          .form-logo {
            margin-bottom: 10px;
        }

        .form-logo h2 {
            color: var(--primary);
            font-size: 2rem;
            font-weight: 700;
        }

        .form-logo h2 span {
            color: var(--dark);
        }
            .form-logo img {
                height: 30px;
            }
            
         

    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-form">
            <div class="login-header">
               <div class="form-logo">
                   <a href="https://antarjemput.id" style="text-decoration: none;">     <img src="logoaj1.png" alt="Antarjemput.id Logo">
                    <h2>antar<span>jemput</span>.id</h2></a>
                </div>
            </div>
            <form id="loginForm" action="auth" method="post">
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <div class="error-message" id="errorMessage"></div>
                <button type="submit" class="btn"><i class="fas fa-sign-in-alt"></i> Login</button>
                <div class="link">
                    Belum punya akun? <a href="register">Daftar di sini</a>
                    <p><a href="lupapassword">Lupa password?</a></p>
                </div>
            </form>
        </div>
    </div>
    <footer>
        <p>antarjemput.id All Rights Reserved</p>
    </footer>

    <script>
        // Form submission handler
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const errorMessage = document.getElementById('errorMessage');
            
            // Reset error message
            errorMessage.classList.remove('show');
            
            // Simple validation
            if (username === '' || password === '') {
                e.preventDefault();
                errorMessage.textContent = 'Silakan isi username dan password';
                errorMessage.classList.add('show');
                return;
            }
            
            // Jika validasi berhasil, form akan dikirim ke auth.php
        });
        
        // Menangani parameter error dari URL
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const error = urlParams.get('error');
            const message = urlParams.get('message');
            const errorMessage = document.getElementById('errorMessage');
            
            if (error) {
                let errorText = '';
                
                switch (error) {
                    case 'empty_fields':
                        errorText = 'Username atau password tidak boleh kosong';
                        break;
                    case 'invalid_credentials':
                        errorText = 'Username atau password salah';
                        break;
                    case 'db_connection':
                        errorText = 'Koneksi database gagal: ' + (message || '');
                        break;
                    case 'query_error':
                        errorText = 'Terjadi kesalahan sistem: ' + (message || '');
                        break;
                    default:
                        errorText = 'Terjadi kesalahan saat login';
                }
                
                errorMessage.textContent = errorText;
                errorMessage.classList.add('show');
            }
        });
    </script>
</body>
</html>
