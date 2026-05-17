<?php require_once __DIR__ . '/../templates/header.php'; ?>
<style>
@keyframes fadeSlideUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.hero-wrapper {
    position: relative;
    width: 100vw;
    margin-left: calc(-50vw + 50%);
    margin-right: calc(-50vw + 50%);
    margin-top: -60px; /* Pull up over the content padding */
    margin-bottom: 60px;
    padding: 120px 20px;
    background: linear-gradient(rgba(15, 23, 42, 0.85), rgba(15, 23, 42, 0.95)), url('<?php echo BASE_URL; ?>public/images/bg-cyber.jpg') no-repeat center center/cover;
    border-bottom: 4px solid var(--primary-color);
}
.hero { animation: fadeSlideUp 0.8s ease-out forwards; max-width: 800px; margin: 0 auto; text-align: center; }
.hero h1 { font-size: 3.5rem; margin-bottom: 0; line-height: 1.2; color: #ffffff; text-shadow: 0 4px 15px rgba(0,0,0,0.5); }
.hero h2 { font-size: 1.5rem; color: var(--primary-color); margin-bottom: 25px; margin-top: 5px; letter-spacing: 1px; }
.hero p { font-size: 1.25rem; color: #cbd5e1; margin-bottom: 35px; line-height: 1.8; }
.cta-buttons { display: flex; gap: 15px; justify-content: center; }
.feature-card { opacity: 0; animation: fadeSlideUp 0.8s ease-out forwards; }
.feature-card:nth-child(1) { animation-delay: 0.2s; }
.feature-card:nth-child(2) { animation-delay: 0.4s; }
.feature-card:nth-child(3) { animation-delay: 0.6s; }
</style>

<div class="hero-wrapper">
    <div class="hero">
        <h1>Welcome to SurakshaAuth</h1>
        <h2>A Cyber Clinic</h2>
        <p>A dedicated cyber clinic providing expert services and support to our stakeholders, including Students, Staff, and External Partners.</p>
        <?php if (!isset($_SESSION['user_id'])): ?>
        <div class="cta-buttons">
            <a href="<?php echo BASE_URL; ?>auth/login" class="btn btn-primary">Login Now</a>
            <a href="<?php echo BASE_URL; ?>auth/register" class="btn btn-secondary" style="border-color: #10b981; color: #10b981;">Create Account</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="features-grid">
    <div class="feature-card">
        <h3>Student Services</h3>
        <p>Tailored cybersecurity support, guidance, and training for students.</p>
    </div>
    <div class="feature-card">
        <h3>Staff Support</h3>
        <p>Comprehensive security resources, consultation, and assistance for faculty and staff members.</p>
    </div>
    <div class="feature-card">
        <h3>External Partners</h3>
        <p>Collaborative cybersecurity solutions and advisory services for our external stakeholders and community.</p>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
