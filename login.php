<?php $pageTitle = 'เข้าสู่ระบบ'; require_once 'includes/header.php'; ?>

<div class="auth-page">
    <div class="auth-card fade-in">
        <div class="text-center mb-3">
            <i class="fas fa-gamepad" style="font-size: 2.5rem; color: var(--primary);"></i>
        </div>
        <h1>เข้าสู่ระบบ</h1>
        <p class="auth-sub">ยินดีต้อนรับกลับ! กรุณากรอกข้อมูลเพื่อเข้าสู่ระบบ</p>

        <form id="loginForm">
            <div class="form-group">
                <label class="form-label" for="username"><i class="fas fa-user"></i> ชื่อผู้ใช้หรืออีเมล</label>
                <input type="text" class="form-input" id="username" name="username" placeholder="กรอกชื่อผู้ใช้หรืออีเมล" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="password"><i class="fas fa-lock"></i> รหัสผ่าน</label>
                <input type="password" class="form-input" id="password" name="password" placeholder="กรอกรหัสผ่าน" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg btn-block">
                <i class="fas fa-sign-in-alt"></i> เข้าสู่ระบบ
            </button>
        </form>
        <div class="auth-footer">
            ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a>
        </div>
    </div>
</div>

<script>document.addEventListener('DOMContentLoaded', () => App.Auth.initLogin());</script>
<?php require_once 'includes/footer.php'; ?>
