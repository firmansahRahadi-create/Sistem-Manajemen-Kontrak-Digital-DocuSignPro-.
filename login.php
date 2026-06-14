<?php
include 'koneksi.php';
session_start();

// Jika sudah login, langsung dialihkan ke index.php
if (isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Validasi akun admin
    if ($username == 'admin' && $password == 'admin123') {
        $_SESSION['admin'] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau Password Salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - DocuSignPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-900 via-purple-900 to-gray-900 min-h-screen flex justify-center items-center text-white font-sans p-6">

    <div class="glass p-8 rounded-2xl w-96 shadow-lg">
        <h2 class="text-2xl font-bold mb-6 text-center">Login Admin</h2>
        
        <?php if (isset($error)): ?>
            <div class="bg-red-500/20 text-red-300 border border-red-500/50 p-2 rounded text-sm text-center mb-4">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="space-y-4">
            <input type="text" name="username" placeholder="Username (admin)" class="w-full bg-black/30 border border-gray-500 rounded p-3 text-white focus:outline-none focus:border-blue-400" required>
            <input type="password" name="password" placeholder="Password (admin123)" class="w-full bg-black/30 border border-gray-500 rounded p-3 text-white focus:outline-none focus:border-blue-400" required>
            <button type="submit" name="login" class="w-full bg-blue-500 py-3 rounded font-bold hover:bg-blue-600 transition-all">Masuk</button>
        </form>
    </div>

</body>
</html>