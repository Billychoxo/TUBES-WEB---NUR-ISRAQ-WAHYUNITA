<?php 
include 'config/database.php';
include 'includes/header.php'; 

if (isset($_SESSION['username'])) {
    header("Location: dashboard.php?token=" . session_id());
    exit;
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (md5($password) === $row['password']) {
            session_regenerate_id(true);
            $_SESSION['username'] = $row['username'];
            header("Location: dashboard.php?token=" . session_id());
            exit;
        }
    }
    $error = "Akses ditolak! Kredensial staf salah.";
}
?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 75vh;">
    <div class="form-box w-100" style="max-width: 450px;">
        <h2 class="text-center mb-4 fw-bold text-dark">Staff Authentication</h2>
        <?php if($error): ?>
            <div class="alert alert-danger text-center small" role="alert"><?= $error; ?></div>
        <?php endif; ?>
        
        <form id="loginForm" action="" method="POST" onsubmit="return validasiLoginPet()">
            <div class="form-group mb-3">
                <label class="form-label fw-medium">Admin Username</label>
                <input type="text" name="username" id="userPet" class="form-control" autocomplete="off">
            </div>
            <div class="form-group mb-4">
                <label class="form-label fw-medium">Password</label>
                <input type="password" name="password" id="passPet" class="form-control" autocomplete="off">
            </div>
            <button type="submit" class="btn btn-cute-purple w-100 py-2 rounded-pill fw-bold">Sign In</button>
        </form>
    </div>
</div>

<script>
function validasiLoginPet() {
    var u = document.getElementById('userPet').value;
    var p = document.getElementById('passPet').value;
    if (u.trim() == "" || p.trim() == "") {
        alert("Peringatan: Semua data akun staf wajib diisi lengkap!");
        return false;
    }
    return true;
}
</script>

<?php include 'includes/footer.php'; ?>