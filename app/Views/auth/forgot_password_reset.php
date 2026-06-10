<?php require ROOT_PATH . '/app/Views/layouts/auth_header.php'; ?>

<h2>Đặt mật khẩu mới</h2>
<?php
    $expiresAt = (int)($_SESSION['pwd_reset']['expires_at'] ?? 0);
    $remaining = max(0, $expiresAt - time());
    $minutes   = floor($remaining / 60);
    $seconds   = $remaining % 60;
?>
<p class="muted">
    Danh tính đã được xác minh ✅ &nbsp;—&nbsp;
    Phiên còn hiệu lực: <strong id="reset-countdown"><?= $minutes ?>:<?= str_pad($seconds, 2, '0', STR_PAD_LEFT) ?></strong>
</p>

<form method="post" action="?controller=auth&action=forgotPassword">
    <input type="hidden" name="step" value="reset">

    <label for="rp-password">Mật khẩu mới</label>
    <input id="rp-password" type="password" name="password" required minlength="6"
           placeholder="Ít nhất 6 ký tự">

    <label for="rp-confirm">Nhập lại mật khẩu mới</label>
    <input id="rp-confirm" type="password" name="confirm_password" required minlength="6"
           placeholder="Nhập lại mật khẩu mới">

    <div class="form-actions">
        <button type="submit">Lưu mật khẩu mới</button>
        <a class="btn secondary" href="?controller=auth&action=forgotPassword">Xác minh lại</a>
    </div>
</form>

<script>
(function () {
    var el = document.getElementById('reset-countdown');
    if (!el) return;
    var remaining = <?= $remaining ?>;
    var timer = setInterval(function () {
        remaining--;
        if (remaining <= 0) {
            clearInterval(timer);
            el.textContent = '0:00';
            el.style.color = 'var(--danger, #b42318)';
            return;
        }
        var m = Math.floor(remaining / 60);
        var s = remaining % 60;
        el.textContent = m + ':' + (s < 10 ? '0' : '') + s;
    }, 1000);
})();
</script>

<?php require ROOT_PATH . '/app/Views/layouts/auth_footer.php'; ?>
