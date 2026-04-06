<?php
$pageTitle = 'สั่งซื้อ';
require_once 'includes/header.php';
requireLogin();
require_once 'includes/db.php';

$product_id = intval($_GET['product_id'] ?? 0);
$product = $product_id ? fetchOne("SELECT * FROM products WHERE id = ?", [$product_id]) : null;
$user = currentUser();

if (!$product) {
    echo '<div class="container section"><div class="empty-state"><i class="fas fa-exclamation-triangle"></i><h3>ไม่พบสินค้า</h3><p>กรุณาเลือกสินค้าก่อน</p><a href="products.php" class="btn btn-primary">ดูสินค้า</a></div></div>';
    require_once 'includes/footer.php';
    exit;
}

$gameIcons = ['freefire' => '🔥', 'rov' => '⚔️', 'pubg' => '🎯'];
$hasEnoughPoints = $user['balance'] >= $product['price'];
?>

<div class="container order-page">
    <div class="order-card fade-in">
        <h1><i class="fas fa-shopping-cart"></i> ยืนยันการสั่งซื้อ</h1>

        <!-- Order Summary -->
        <div class="order-summary">
            <div class="order-summary-row">
                <span class="label">เกม</span>
                <span><?= $gameIcons[$product['game_slug']] ?? '🎮' ?> <?= htmlspecialchars($product['game_name']) ?></span>
            </div>
            <div class="order-summary-row">
                <span class="label">แพ็คเกจ</span>
                <span><?= htmlspecialchars($product['package_name']) ?></span>
            </div>
            <div class="order-summary-row">
                <span class="label">ราคา</span>
                <span style="color: var(--accent2);"><?= number_format($product['price'], 0) ?> Points</span>
            </div>
            <div class="order-summary-row">
                <span class="label">พ้อยคงเหลือ</span>
                <span style="color: <?= $hasEnoughPoints ? 'var(--success)' : 'var(--danger)' ?>;">
                    <i class="fas fa-coins"></i> <?= number_format($user['balance'], 0) ?> Points
                </span>
            </div>
            <div class="order-summary-row total">
                <span>หลังสั่งซื้อจะเหลือ</span>
                <span style="color: <?= $hasEnoughPoints ? 'var(--warning)' : 'var(--danger)' ?>; font-size: 1.3rem;">
                    <?= $hasEnoughPoints ? number_format($user['balance'] - $product['price'], 0) . ' Points' : 'ไม่เพียงพอ' ?>
                </span>
            </div>
        </div>

        <?php if (!$hasEnoughPoints): ?>
        <!-- Insufficient Points -->
        <div class="glass-card text-center mb-2" style="border-color: var(--danger);">
            <i class="fas fa-exclamation-circle" style="font-size: 2rem; color: var(--danger); margin-bottom: 10px;"></i>
            <h3 style="color: var(--danger);">พ้อยไม่เพียงพอ</h3>
            <p class="text-muted">คุณต้องเติมพ้อยอีกอย่างน้อย <strong style="color: var(--warning);"><?= number_format($product['price'] - $user['balance'], 0) ?> Points</strong></p>
            <a href="topup.php" class="btn btn-primary mt-1"><i class="fas fa-coins"></i> เติมพ้อยเลย</a>
        </div>
        <?php else: ?>
        <!-- Order Form -->
        <form id="orderForm">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

            <div class="form-group">
                <label class="form-label" for="gameUid">
                    <i class="fas fa-id-badge"></i>
                    <?php
                    $uidLabels = ['freefire' => 'Player ID (UID) Free Fire', 'rov' => 'OpenID / Player ID RoV', 'pubg' => 'Player ID (UID) PUBG'];
                    echo $uidLabels[$product['game_slug']] ?? 'Player ID (UID)';
                    ?>
                </label>
                <input type="text" class="form-input" id="gameUid" name="game_uid"
                       placeholder="กรอก UID ของคุณในเกม" required>
                <small class="text-muted mt-1" style="display: block;">
                    💡 สามารถดู UID ได้จากโปรไฟล์ภายในเกม กรุณาตรวจสอบให้ถูกต้องก่อนสั่งซื้อ
                </small>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">
                <i class="fas fa-coins"></i> ใช้ <?= number_format($product['price'], 0) ?> Points สั่งซื้อ
            </button>
        </form>
        <?php endif; ?>

        <div class="text-center mt-2">
            <a href="products.php" class="text-muted"><i class="fas fa-arrow-left"></i> กลับไปเลือกสินค้า</a>
        </div>
    </div>
</div>

<script>document.addEventListener('DOMContentLoaded', function() { App.Order.initForm(); });</script>
<?php require_once 'includes/footer.php'; ?>
