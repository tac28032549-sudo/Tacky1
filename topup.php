<?php
$pageTitle = 'เติมพ้อย';
require_once 'includes/header.php';
requireLogin();
require_once 'includes/db.php';

$user = currentUser();

$topupHistory = fetchAll(
    "SELECT * FROM topup_requests WHERE user_id = ? ORDER BY created_at DESC LIMIT 20",
    [$user['id']]
);

$statusLabels = ['pending' => 'รอตรวจสอบ', 'approved' => 'อนุมัติ', 'rejected' => 'ปฏิเสธ'];
$statusBadge = ['pending' => 'badge-pending', 'approved' => 'badge-completed', 'rejected' => 'badge-cancelled'];
?>

<div class="container section">
    <div class="page-header fade-in">
        <h1>💰 เติมพ้อย</h1>
        <p>เติมพ้อยเข้ากระเป๋าเพื่อนำไปซื้อแพ็คเกจเกม</p>
    </div>

    <!-- Balance Card -->
    <div class="glass-card mb-3 fade-in" style="text-align: center; border-color: var(--warning);">
        <i class="fas fa-coins" style="font-size: 3rem; color: var(--warning); margin-bottom: 12px;"></i>
        <h2 style="font-size: 2.5rem; font-weight: 800; color: var(--warning);">
            <?= number_format($user['balance'], 0) ?> <small style="font-size: 1rem;">Points</small></h2>
        <p class="text-muted">พ้อยคงเหลือในบัญชีของคุณ</p>
    </div>

    <!-- Top-up Options -->
    <div class="section-header fade-in" style="margin-bottom: 30px;">
        <h2>เลือกจำนวนพ้อยที่ต้องการเติม</h2>
        <p class="section-sub">SELECT AMOUNT</p>
    </div>

    <div class="product-grid stagger mb-3">
        <?php
        $topupPackages = [
            ['amount' => 50, 'bonus' => 0],
            ['amount' => 100, 'bonus' => 5],
            ['amount' => 200, 'bonus' => 15],
            ['amount' => 500, 'bonus' => 50],
            ['amount' => 1000, 'bonus' => 120],
            ['amount' => 2000, 'bonus' => 300],
        ];
        foreach ($topupPackages as $pkg):
            $total = $pkg['amount'] + $pkg['bonus'];
            ?>
            <div class="product-card" onclick="selectAmount(<?= $pkg['amount'] ?>, <?= $pkg['bonus'] ?>)"
                id="pkg-<?= $pkg['amount'] ?>" style="cursor: pointer;">
                <div>
                    <div class="product-amount"><?= number_format($total) ?> Points</div>
                    <div class="product-name">
                        <?php if ($pkg['bonus'] > 0): ?>
                            <span style="color: var(--success);">🎁 โบนัส +<?= $pkg['bonus'] ?> Points</span>
                        <?php else: ?>
                            ไม่มีโบนัส
                        <?php endif; ?>
                    </div>
                </div>
                <div>
                    <div class="product-price"><?= number_format($pkg['amount']) ?> ฿ <span>THB</span></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Payment Form -->
    <div class="order-card fade-in" style="max-width: 700px; margin: 0 auto;" id="paymentSection">
        <h2 class="mb-2" style="text-align: center;"><i class="fas fa-credit-card"></i> ช่องทางการชำระเงิน</h2>

        <!-- Payment Methods -->
        <div class="game-tabs mb-3" style="justify-content: center;">
            <button class="game-tab active" onclick="selectPayment('promptpay', this)">
                <i class="fas fa-qrcode"></i> พร้อมเพย์
            </button>
            <button class="game-tab" onclick="selectPayment('bank', this)">
                <i class="fas fa-university"></i> โอนธนาคาร
            </button>
            <button class="game-tab" onclick="selectPayment('truewallet', this)">
                <i class="fas fa-wallet"></i> TrueMoney
            </button>
        </div>

        <!-- PromptPay -->
        <div id="payDetail-promptpay" class="glass-card mb-2" style="text-align: center;">
            <h3 class="mb-1">📱 พร้อมเพย์ (PromptPay)</h3>
            <div style="background: #fff; padding: 12px; border-radius: var(--radius); display: inline-block; margin: 12px 0;">
                <img src="https://img1.pic.in.th/images/1775506733678.md.jpg" alt="QR Code พร้อมเพย์" style="width: 200px; height: auto; border-radius: 8px;">
            </div>
            <p style="color: var(--text-secondary);">หมายเลข: <strong
                    style="color: var(--accent2);">092-579-7065</strong></p>
            <p class="text-muted" style="font-size: 0.8rem;">ชื่อบัญชี: ธีรภัทร จำปาทอง</p>
        </div>

        <!-- Bank Transfer - กดเลือกได้ -->
        <div id="payDetail-bank" class="glass-card mb-2" style="display: none;">
            <h3 class="mb-1">🏦 เลือกธนาคารที่ต้องการโอน</h3>
            <p class="text-muted mb-2" style="font-size: 0.85rem;">กดเลือกธนาคารที่คุณโอนเงินเข้า</p>
            <div style="display: grid; gap: 12px; margin-top: 12px;">
                <div class="bank-option" onclick="selectBank('ktb', this)"
                    style="display: flex; align-items: center; gap: 14px; padding: 14px; background: var(--bg-input); border-radius: var(--radius); border: 2px solid var(--border); cursor: pointer; transition: all 0.3s;">
                    <div
                        style="width: 40px; height: 40px; background: #1e4d9b; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 800; font-size: 0.7rem; flex-shrink: 0;">
                        KTB</div>
                    <div style="flex: 1;">
                        <div style="font-weight: 600;">ธนาคารกรุงไทย</div>
                        <div style="color: var(--text-muted); font-size: 0.85rem;">331-080567-0 ชื่อ ธีรภัทร จำปาทอง
                        </div>
                    </div>
                    <div class="bank-check"
                        style="width: 24px; height: 24px; border-radius: 50%; border: 2px solid var(--border); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    </div>
                </div>
                <div class="bank-option" onclick="selectBank('scb', this)"
                    style="display: flex; align-items: center; gap: 14px; padding: 14px; background: var(--bg-input); border-radius: var(--radius); border: 2px solid var(--border); cursor: pointer; transition: all 0.3s;">
                    <div
                        style="width: 40px; height: 40px; background: #4e2a84; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 800; font-size: 0.7rem; flex-shrink: 0;">
                        SCB</div>
                    <div style="flex: 1;">
                        <div style="font-weight: 600;">ธนาคารไทยพาณิชย์</div>
                        <div style="color: var(--text-muted); font-size: 0.85rem;">899-273259-1 ชื่อ ธีรภัทร จำปาทอง
                        </div>
                    </div>
                    <div class="bank-check"
                        style="width: 24px; height: 24px; border-radius: 50%; border: 2px solid var(--border); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    </div>
                </div>
            </div>
        </div>

        <!-- TrueMoney -->
        <div id="payDetail-truewallet" class="glass-card mb-2" style="display: none;">
            <h3 class="mb-1">📲 TrueMoney Wallet</h3>
            <div style="text-align: center; margin-top: 12px;">
                <div
                    style="display: inline-flex; align-items: center; gap: 14px; padding: 20px 30px; background: var(--bg-input); border-radius: var(--radius); border: 1px solid var(--border);">
                    <div
                        style="width: 50px; height: 50px; background: #f68b1f; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 800;">
                        TW</div>
                    <div style="text-align: left;">
                        <div style="font-weight: 600;">TrueMoney Wallet</div>
                        <div style="color: var(--accent2); font-size: 1.1rem; font-weight: 700;">0925797065</div>
                        <div style="color: var(--text-muted); font-size: 0.8rem;">ชื่อ ธีรภัทร จำปาทอง</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Form -->
        <form id="topupForm" class="mt-2" enctype="multipart/form-data">
            <input type="hidden" name="payment_method" id="paymentMethod" value="promptpay">
            <input type="hidden" name="bank_name" id="bankName" value="">
            <input type="hidden" name="amount" id="topupAmount" value="50">

            <div class="order-summary mb-2">
                <div class="order-summary-row">
                    <span class="label">จำนวนเงิน</span>
                    <span id="displayAmount">50 ฿</span>
                </div>
                <div class="order-summary-row">
                    <span class="label">โบนัส</span>
                    <span id="displayBonus" style="color: var(--success);">+0 Points</span>
                </div>
                <div class="order-summary-row">
                    <span class="label">ช่องทาง</span>
                    <span id="displayMethod">พร้อมเพย์</span>
                </div>
                <div class="order-summary-row total">
                    <span>จะได้รับ</span>
                    <span id="displayTotal" style="color: var(--warning); font-size: 1.3rem;">50 Points</span>
                </div>
            </div>

            <!-- Slip Upload -->
            <div class="form-group">
                <label class="form-label" for="slipImage">
                    <i class="fas fa-receipt"></i> แนบสลิปการโอนเงิน <span style="color: var(--danger);">*</span>
                </label>
                <div id="slipDropZone"
                    style="border: 2px dashed var(--border); border-radius: var(--radius); padding: 30px; text-align: center; cursor: pointer; transition: all 0.3s; background: var(--bg-input);">
                    <input type="file" name="slip_image" id="slipImage" accept="image/*" style="display: none;"
                        required>
                    <div id="slipPreview" style="display: none; margin-bottom: 12px;">
                        <img id="slipPreviewImg"
                            style="max-width: 200px; max-height: 250px; border-radius: 8px; border: 2px solid var(--primary);" />
                    </div>
                    <div id="slipPlaceholder">
                        <i class="fas fa-cloud-upload-alt"
                            style="font-size: 2.5rem; color: var(--primary-light); margin-bottom: 10px;"></i>
                        <p style="color: var(--text-secondary); margin-bottom: 4px;">คลิกหรือลากไฟล์มาวาง</p>
                        <p class="text-muted" style="font-size: 0.8rem;">รองรับ JPG, PNG, WEBP (สูงสุด 5MB)</p>
                    </div>
                    <div id="slipFileName" style="display: none; color: var(--success); margin-top: 8px;">
                        <i class="fas fa-check-circle"></i> <span></span>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">
                <i class="fas fa-paper-plane"></i> ส่งสลิปแจ้งชำระเงิน
            </button>
            <p class="text-muted text-center mt-1" style="font-size: 0.8rem;">
                💡 หลังจากส่งสลิป Admin จะตรวจสอบและเติมพ้อยให้ภายใน 5-15 นาที
            </p>
        </form>
    </div>

    <!-- Top-up History -->
    <div class="fade-in mt-4">
        <h3 class="mb-2">📋 ประวัติการเติมพ้อย</h3>
        <?php if (empty($topupHistory)): ?>
            <div class="empty-state">
                <i class="fas fa-receipt"></i>
                <h3>ยังไม่มีประวัติ</h3>
                <p>คุณยังไม่เคยเติมพ้อย</p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>จำนวน</th>
                            <th>ช่องทาง</th>
                            <th>สลิป</th>
                            <th>สถานะ</th>
                            <th>วันที่</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topupHistory as $t):
                            $methodLabels = ['promptpay' => 'พร้อมเพย์', 'bank' => 'โอนธนาคาร', 'truewallet' => 'TrueMoney'];
                            $bankLabels = ['ktb' => 'กรุงไทย', 'scb' => 'ไทยพาณิชย์'];
                            ?>
                            <tr>
                                <td>#<?= $t['id'] ?></td>
                                <td><strong><?= number_format($t['amount'], 0) ?> ฿</strong></td>
                                <td>
                                    <?= $methodLabels[$t['payment_method']] ?? $t['payment_method'] ?>
                                    <?php if ($t['bank_name']): ?>
                                        <br><small class="text-muted"><?= $bankLabels[$t['bank_name']] ?? $t['bank_name'] ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($t['slip_image']): ?>
                                        <a href="uploads/slips/<?= htmlspecialchars($t['slip_image']) ?>" target="_blank"
                                            class="btn btn-glass btn-sm">
                                            <i class="fas fa-image"></i> ดูสลิป
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><span
                                        class="badge <?= $statusBadge[$t['status']] ?? '' ?>"><?= $statusLabels[$t['status']] ?></span>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    var selectedPkg = null;

    function selectAmount(amount, bonus) {
        document.getElementById('topupAmount').value = amount;
        document.getElementById('displayAmount').textContent = amount.toLocaleString() + ' ฿';
        document.getElementById('displayBonus').textContent = '+' + bonus + ' Points';
        document.getElementById('displayTotal').textContent = (amount + bonus).toLocaleString() + ' Points';

        document.querySelectorAll('.product-card').forEach(function (c) {
            c.style.borderColor = '';
            c.style.boxShadow = '';
        });
        var el = document.getElementById('pkg-' + amount);
        if (el) {
            el.style.borderColor = 'var(--warning)';
            el.style.boxShadow = '0 0 20px rgba(245,158,11,0.3)';
        }
    }

    function selectPayment(method, btn) {
        document.getElementById('paymentMethod').value = method;
        var methodNames = { promptpay: 'พร้อมเพย์', bank: 'โอนธนาคาร', truewallet: 'TrueMoney' };
        document.getElementById('displayMethod').textContent = methodNames[method] || method;
        document.querySelectorAll('[id^="payDetail-"]').forEach(function (el) { el.style.display = 'none'; });
        document.getElementById('payDetail-' + method).style.display = '';
        document.querySelectorAll('.game-tab').forEach(function (t) { t.classList.remove('active'); });
        btn.classList.add('active');
        // Reset bank selection if switching away
        if (method !== 'bank') {
            document.getElementById('bankName').value = '';
            document.querySelectorAll('.bank-option').forEach(function (b) {
                b.style.borderColor = 'var(--border)';
                b.querySelector('.bank-check').innerHTML = '';
            });
        }
    }

    function selectBank(bankId, el) {
        document.getElementById('bankName').value = bankId;
        var bankNames = { ktb: 'กรุงไทย', scb: 'ไทยพาณิชย์' };
        document.getElementById('displayMethod').textContent = 'โอนธนาคาร (' + bankNames[bankId] + ')';
        // Highlight selected
        document.querySelectorAll('.bank-option').forEach(function (b) {
            b.style.borderColor = 'var(--border)';
            b.style.background = 'var(--bg-input)';
            b.querySelector('.bank-check').innerHTML = '';
        });
        el.style.borderColor = 'var(--primary)';
        el.style.background = 'rgba(139, 92, 246, 0.1)';
        el.querySelector('.bank-check').innerHTML = '<i class="fas fa-check" style="color: var(--primary); font-size: 0.8rem;"></i>';
        el.querySelector('.bank-check').style.borderColor = 'var(--primary)';
        el.querySelector('.bank-check').style.background = 'rgba(139, 92, 246, 0.2)';
    }

    // Slip Upload
    var dropZone = document.getElementById('slipDropZone');
    var fileInput = document.getElementById('slipImage');

    dropZone.addEventListener('click', function () { fileInput.click(); });
    dropZone.addEventListener('dragover', function (e) { e.preventDefault(); dropZone.style.borderColor = 'var(--primary)'; dropZone.style.background = 'rgba(139,92,246,0.08)'; });
    dropZone.addEventListener('dragleave', function (e) { e.preventDefault(); dropZone.style.borderColor = 'var(--border)'; dropZone.style.background = 'var(--bg-input)'; });
    dropZone.addEventListener('drop', function (e) {
        e.preventDefault();
        dropZone.style.borderColor = 'var(--border)';
        dropZone.style.background = 'var(--bg-input)';
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            showSlipPreview(e.dataTransfer.files[0]);
        }
    });
    fileInput.addEventListener('change', function () {
        if (fileInput.files.length) showSlipPreview(fileInput.files[0]);
    });

    function showSlipPreview(file) {
        if (!file.type.startsWith('image/')) {
            App.UI.toast('กรุณาเลือกไฟล์รูปภาพเท่านั้น', 'error');
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            App.UI.toast('ไฟล์ใหญ่เกินไป (สูงสุด 5MB)', 'error');
            return;
        }
        var reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('slipPreviewImg').src = e.target.result;
            document.getElementById('slipPreview').style.display = '';
            document.getElementById('slipPlaceholder').style.display = 'none';
            document.getElementById('slipFileName').style.display = '';
            document.getElementById('slipFileName').querySelector('span').textContent = file.name;
            dropZone.style.borderColor = 'var(--success)';
        };
        reader.readAsDataURL(file);
    }

    // Form Submit
    document.getElementById('topupForm').addEventListener('submit', async function (e) {
        e.preventDefault();

        // Validate slip
        if (!fileInput.files.length) {
            App.UI.toast('กรุณาแนบสลิปการโอนเงิน', 'error');
            return;
        }

        // Validate bank selection
        var method = document.getElementById('paymentMethod').value;
        if (method === 'bank' && !document.getElementById('bankName').value) {
            App.UI.toast('กรุณาเลือกธนาคารที่คุณโอนเงินเข้า', 'error');
            return;
        }

        var btn = e.target.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<span class="loading"><span class="spinner"></span> กำลังส่งสลิป...</span>';

        var data = new FormData(e.target);
        try {
            var res = await fetch('api/topup.php', { method: 'POST', body: data });
            var json = await res.json();
            if (json.success) {
                App.UI.toast('ส่งสลิปสำเร็จ! กรุณารอ Admin ตรวจสอบ', 'success');
                setTimeout(function () { location.reload(); }, 1200);
            } else {
                App.UI.toast(json.message, 'error');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-paper-plane"></i> ส่งสลิปแจ้งชำระเงิน';
            }
        } catch (e) {
            App.UI.toast('เกิดข้อผิดพลาด', 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane"></i> ส่งสลิปแจ้งชำระเงิน';
        }
    });

    selectAmount(50, 0);
</script>

<?php require_once 'includes/footer.php'; ?>