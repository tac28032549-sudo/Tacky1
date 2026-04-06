<?php $pageTitle = 'หน้าแรก'; require_once 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="particles"></div>
    <div class="container">
        <div class="hero-content slide-up">
            <h1>เติมเกมง่าย<br>จ่ายสบายกับ <span class="text-gradient">Tacky Store</span></h1>
            <p>บริการเติมเกมออนไลน์ที่รวดเร็ว ปลอดภัย ราคาตรงปก ให้บริการตลอด 24 ชั่วโมง รองรับ Free Fire, RoV, PUBG Mobile</p>
            <div class="hero-actions">
                <a href="products.php" class="btn btn-primary btn-lg"><i class="fas fa-bolt"></i> เติมเกมเลย</a>
                <?php if (!isLoggedIn()): ?>
                <a href="register.php" class="btn btn-glass btn-lg"><i class="fas fa-user-plus"></i> สมัครสมาชิก</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Promo Slider -->
<section class="section">
    <div class="container">
        <div class="promo-slider">
            <div class="promo-track">
                <div class="promo-slide" style="background: linear-gradient(135deg, #7C3AED, #5B21B6);">
                    <div>
                        <h3>🎉 สมาชิกใหม่รับส่วนลดพิเศษ!</h3>
                        <p>สมัครสมาชิกวันนี้ รับโปรแรกเข้าทันที</p>
                        <a href="register.php" class="btn btn-glass">สมัครเลย</a>
                    </div>
                </div>
                <div class="promo-slide" style="background: linear-gradient(135deg, #6D28D9, #4C1D95);">
                    <div>
                        <h3>🔥 Free Fire Diamond ราคาสุดคุ้ม!</h3>
                        <p>เติมเพชร Free Fire เริ่มต้นเพียง 34 บาท</p>
                        <a href="products.php?game=freefire" class="btn btn-glass">ซื้อเลย</a>
                    </div>
                </div>
                <div class="promo-slide" style="background: linear-gradient(135deg, #8B5CF6, #6D28D9);">
                    <div>
                        <h3>⚡ เติมเร็วทันใจ รับไอเทมไว!</h3>
                        <p>ระบบเติมเกมอัตโนมัติ ดำเนินการรวดเร็ว</p>
                        <a href="products.php" class="btn btn-glass">ดูสินค้าทั้งหมด</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="promo-dots">
            <span class="promo-dot active"></span>
            <span class="promo-dot"></span>
            <span class="promo-dot"></span>
        </div>
    </div>
</section>

<!-- Popular Games -->
<section class="section" style="padding-top: 0;">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <h2>🎮 เกมยอดนิยม</h2>
            <p class="section-sub">POPULAR GAMES</p>
        </div>
        <div class="games-grid stagger">
            <a href="products.php?game=freefire" class="card game-card">
                <img src="assets/images/freefire.png" alt="Free Fire" class="card-img">
                <div class="card-overlay">
                    <div class="game-name">Garena Free Fire</div>
                    <div class="game-type">💎 Diamonds</div>
                    <span class="btn btn-primary btn-sm">เติมเลย</span>
                </div>
            </a>
            <a href="products.php?game=rov" class="card game-card">
                <img src="assets/images/rov.png" alt="RoV" class="card-img">
                <div class="card-overlay">
                    <div class="game-name">Garena RoV</div>
                    <div class="game-type">🎫 คูปอง</div>
                    <span class="btn btn-primary btn-sm">เติมเลย</span>
                </div>
            </a>
            <a href="products.php?game=pubg" class="card game-card">
                <img src="assets/images/pubg.png" alt="PUBG" class="card-img">
                <div class="card-overlay">
                    <div class="game-name">PUBG Mobile</div>
                    <div class="game-type">💰 UC</div>
                    <span class="btn btn-primary btn-sm">เติมเลย</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Features -->
<section class="section" style="padding-top: 0;">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <h2>ทำไมต้อง Tacky Store?</h2>
            <p class="section-sub">WHY CHOOSE US</p>
        </div>
        <div class="features-grid stagger">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                <h3>รวดเร็วทันใจ</h3>
                <p>ดำเนินการเติมเกมรวดเร็ว ไม่ต้องรอนาน</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <h3>ปลอดภัย 100%</h3>
                <p>ระบบความปลอดภัยขั้นสูง ข้อมูลถูกเข้ารหัส</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-tags"></i></div>
                <h3>ราคาสุดคุ้ม</h3>
                <p>ราคาตรงปก ไม่มีค่าบริการเพิ่มเติม</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-headset"></i></div>
                <h3>บริการ 24 ชม.</h3>
                <p>ทีมงานพร้อมให้บริการตลอด 24 ชั่วโมง</p>
            </div>
        </div>
    </div>
</section>

<!-- News & Promos -->
<section class="section" style="padding-top: 0;">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <h2>📢 ข่าวสารและโปรโมชั่น</h2>
            <p class="section-sub">NEWS & PROMOTIONS</p>
        </div>
        <div class="games-grid stagger">
            <div class="card">
                <div class="card-body">
                    <div class="card-title">🎉 โปรโมชั่นสมาชิกใหม่</div>
                    <p class="card-text">สมัครสมาชิกวันนี้รับโปรโมชั่นพิเศษ ราคาสุดคุ้มสำหรับการเติมครั้งแรก</p>
                    <a href="register.php" class="btn btn-glass btn-sm mt-2"><i class="fas fa-arrow-right"></i> อ่านเพิ่มเติม</a>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="card-title">🔥 Free Fire เติมเพชรราคาถูก</div>
                    <p class="card-text">เติมเพชร Free Fire เริ่มต้นเพียง 34 บาท ได้ 100 Diamonds ราคาตรงกับในเกม</p>
                    <a href="products.php?game=freefire" class="btn btn-glass btn-sm mt-2"><i class="fas fa-arrow-right"></i> เติมเลย</a>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="card-title">⚡ PUBG UC สุดคุ้ม</div>
                    <p class="card-text">เติม UC PUBG Mobile แพ็คใหญ่คุ้มกว่า เริ่มต้น 33 บาท ได้ 60 UC ทันที</p>
                    <a href="products.php?game=pubg" class="btn btn-glass btn-sm mt-2"><i class="fas fa-arrow-right"></i> เติมเลย</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
