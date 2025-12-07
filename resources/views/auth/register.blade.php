<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Sistem Pembelajaran Online</title>

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    
    <style>
        .register-page {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .register-box {
            width: 450px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 30px 20px;
        }
        .register-logo {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 12px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .form-control {
            border-radius: 25px;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .input-group-text {
            border-radius: 25px 0 0 25px;
            border: 2px solid #e0e0e0;
            border-right: none;
            background: white;
        }
        .input-group .form-control {
            border-left: none;
            border-radius: 0 25px 25px 0;
        }
        .role-selection {
            margin: 20px 0;
        }
        .role-card {
            border: 3px solid #e0e0e0;
            border-radius: 15px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }
        .role-card:hover {
            border-color: #667eea;
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        .role-card.active {
            border-color: #667eea;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        }
        .role-card i {
            font-size: 3rem;
            margin-bottom: 10px;
            color: #667eea;
        }
        .role-card h5 {
            margin: 0;
            font-weight: 600;
        }
        .role-card p {
            margin: 5px 0 0 0;
            font-size: 0.9rem;
            color: #666;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }
        .login-link a {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body class="hold-transition register-page">
<div class="register-box">
    <div class="card">
        <div class="card-header text-center">
            <div class="register-logo">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h3 class="mb-0"><b>Daftar Akun Baru</b></h3>
            <p class="mb-0">Bergabung dengan Sistem Pembelajaran</p>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf

                <!-- Name -->
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fas fa-user"></i>
                        </span>
                    </div>
                    <input type="text" 
                           name="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           placeholder="Nama Lengkap"
                           value="{{ old('name') }}"
                           required 
                           autofocus>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Email -->
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fas fa-envelope"></i>
                        </span>
                    </div>
                    <input type="email" 
                           name="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           placeholder="Email"
                           value="{{ old('email') }}"
                           required>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                    </div>
                    <input type="password" 
                           name="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           placeholder="Password"
                           required>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                    </div>
                    <input type="password" 
                           name="password_confirmation" 
                           class="form-control" 
                           placeholder="Konfirmasi Password"
                           required>
                </div>

                <!-- Role Selection -->
                <div class="role-selection">
                    <label class="mb-2"><strong>Daftar Sebagai:</strong></label>
                    <div class="row">
                        <div class="col-6">
                            <div class="role-card" data-role="teacher">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <h5>Guru</h5>
                                <p>Mengajar & Mengelola Kelas</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="role-card" data-role="student">
                                <i class="fas fa-user-graduate"></i>
                                <h5>Siswa</h5>
                                <p>Belajar & Mengikuti Kelas</p>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="role" id="roleInput" value="{{ old('role', 'student') }}">
                    @error('role')
                        <span class="text-danger d-block mt-2" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-user-plus mr-2"></i> Daftar Sekarang
                        </button>
                    </div>
                </div>
            </form>

            <!-- Login Link -->
            <div class="login-link">
                <p class="mb-0">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}">
                        Masuk Disini
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
    // Set initial active role
    var initialRole = $('#roleInput').val();
    $('.role-card[data-role="' + initialRole + '"]').addClass('active');
    
    // Handle role card click
    $('.role-card').click(function() {
        $('.role-card').removeClass('active');
        $(this).addClass('active');
        var role = $(this).data('role');
        $('#roleInput').val(role);
    });
});
</script>
</body>
</html>
