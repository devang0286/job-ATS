<?php
require_once 'config/auth.php';
$page_title = 'Home – Find Your Dream Job';
include 'includes/header.php';
?>

<!-- ═══════════════════════════ HERO ═══════════════════════════ -->
<div class="hero-new">
    <div class="hero-particles" aria-hidden="true">
        <span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span>
    </div>
    <div class="hero-content">
        <div class="hero-badge">🚀 #1 Job Tracking Portal for Students</div>
        <h1>Find Your <span class="hero-highlight">Dream Career</span><br>Start Here.</h1>
        <p>CareerTrack connects job seekers with top companies. Browse hundreds of opportunities, apply in one click,
            and track every application — all in one place.</p>
        <div class="hero-cta">
            <a href="/jat_system/register_candidate.php" class="btn-hero-primary">
                🎯 Get Started Free
            </a>
            <a href="/jat_system/login.php" class="btn-hero-outline">
                Sign In →
            </a>
        </div>
        <div class="hero-stats">
            <?php
            require_once 'config/db.php';
            $jobs_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM jobs"))['c'];
            $users_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users WHERE role='user'"))['c'];
            $apps_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM applications"))['c'];
            ?>
            <div class="hero-stat">
                <strong><?= $jobs_count ?>+</strong>
                <span>Job Listings</span>
            </div>
            <div class="hero-stat-divider"></div>
            <div class="hero-stat">
                <strong><?= $users_count ?>+</strong>
                <span>Candidates</span>
            </div>
            <div class="hero-stat-divider"></div>
            <div class="hero-stat">
                <strong><?= $apps_count ?>+</strong>
                <span>Applications</span>
            </div>
        </div>
    </div>
    <div class="hero-visual" aria-hidden="true">
        <div class="floating-card fc1">
            <div class="fc-icon">💼</div>
            <div>
                <strong>Software Engineer</strong>
                <small>TechCorp · Remote</small>
            </div>
        </div>
        <div class="floating-card fc2">
            <div class="fc-icon">🎨</div>
            <div>
                <strong>UI/UX Designer</strong>
                <small>DesignHub · Mumbai</small>
            </div>
        </div>
        <div class="floating-card fc3">
            <div class="fc-icon">📊</div>
            <div>
                <strong>Data Analyst</strong>
                <small>Analytics Co. · Pune</small>
            </div>
        </div>
        <div class="fc-ring"></div>
    </div>
</div>

<!-- ═══════════════════════════ HOW IT WORKS ═══════════════════════════ -->
<div class="section-wrap">
    <div class="section-label">Simple Process</div>
    <h2 class="section-title">How It Works</h2>
    <p class="section-sub">Get from zero to hired in three easy steps.</p>

    <div class="steps-grid">
        <div class="step-card">
            <div class="step-num">01</div>
            <div class="step-icon">📝</div>
            <h3>Create Account</h3>
            <p>Register as a Job Seeker in seconds — no credit card, no hassle.</p>
        </div>
        <div class="step-connector"></div>
        <div class="step-card">
            <div class="step-num">02</div>
            <div class="step-icon">🔍</div>
            <h3>Browse & Apply</h3>
            <p>Search jobs by title, company, or type. Apply with a single click.</p>
        </div>
        <div class="step-connector"></div>
        <div class="step-card">
            <div class="step-num">03</div>
            <div class="step-icon">📈</div>
            <h3>Track Status</h3>
            <p>Get real-time updates: Under Review, Interview, Selected or Rejected.</p>
        </div>
    </div>
</div>

<!-- ═══════════════════════════ FEATURES ═══════════════════════════ -->
<div class="features-wrap">
    <div class="container">
        <div class="section-label light">Why CareerTrack?</div>
        <h2 class="section-title light">Everything You Need to Land a Job</h2>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">⚡</div>
                <h4>One-Click Apply</h4>
                <p>Apply to any job instantly — no forms to fill out every time.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🔔</div>
                <h4>Live Status Tracking</h4>
                <p>Know exactly where your application stands at all times.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🔒</div>
                <h4>Secure & Private</h4>
                <p>Your data is encrypted and never shared without consent.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🏢</div>
                <h4>Top Companies</h4>
                <p>Browse listings from verified companies and startups.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📱</div>
                <h4>Mobile Friendly</h4>
                <p>Works perfectly on phones, tablets, and desktops.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🎓</div>
                <h4>Student Ready</h4>
                <p>Built for freshers & interns — internships, full-time and more.</p>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════ LATEST JOBS ═══════════════════════════ -->
<div class="section-wrap">
    <div class="section-label">Opportunities</div>
    <h2 class="section-title">Latest Job Listings</h2>
    <p class="section-sub">Fresh opportunities updated in real time.</p>

    <?php
    $result = mysqli_query(
        $conn,
        "SELECT j.* FROM jobs j ORDER BY j.created_at DESC LIMIT 6"
    );
    $jobs = mysqli_fetch_all($result, MYSQLI_ASSOC);
    ?>

    <?php if (!empty($jobs)): ?>
        <div class="jobs-grid-home">
            <?php foreach ($jobs as $job): ?>
                <div class="job-card-home">
                    <div class="jch-header">
                        <div class="jch-icon"><?= mb_strtoupper(mb_substr($job['company_name'], 0, 1)) ?></div>
                        <div>
                            <div class="jch-company"><?= htmlspecialchars($job['company_name']) ?></div>
                            <div class="jch-loc">📍 <?= htmlspecialchars($job['location']) ?></div>
                        </div>
                        <span class="jch-badge"><?= htmlspecialchars($job['type']) ?></span>
                    </div>
                    <h3 class="jch-title"><?= htmlspecialchars($job['title']) ?></h3>
                    <p class="jch-desc"><?= htmlspecialchars(mb_substr($job['description'], 0, 110)) ?>...</p>
                    <a href="/jat_system/login.php" class="jch-apply">Apply Now →</a>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center" style="margin-top:30px;">
            <a href="/jat_system/login.php" class="btn-view-all">View All Jobs &nbsp;→</a>
        </div>
    <?php else: ?>
        <div class="empty-jobs">
            <div style="font-size:3rem;">📭</div>
            <p>No jobs posted yet. <a href="/jat_system/register.php">Register as a Company</a> to post the first one!</p>
        </div>
    <?php endif; ?>
</div>

<!-- ═══════════════════════════ CTA BANNER ═══════════════════════════ -->
<div class="cta-banner">
    <div class="cta-inner">
        <h2>Ready to Launch Your Career?</h2>
        <p>Join hundreds of candidates already tracking their applications on CareerTrack.</p>
        <a href="/jat_system/register_candidate.php" class="btn-hero-primary" style="font-size:1rem;">
            🎯 Register as Candidate — It's Free
        </a>
        <span class="cta-divider">or</span>
        <a href="/jat_system/register.php?role=company" class="btn-hero-outline" style="border-color:#fff;color:#fff;">
            Post a Job as Company
        </a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>