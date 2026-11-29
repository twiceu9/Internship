<?php
$profile = [
    'name' => 'Earl Calijan',
    'role' => 'Game Developer/Web Developer',
    'email' => 'mailto:earl.calijan@example.com',
    'phone' => 'tel:+639000000000',
    'messenger' => 'https://m.me/your-username',
    'linkedin' => 'https://www.linkedin.com/in/your-username',
    'portrait' => 'assets/portrait.jpg',
    'bio' => 'Hi, I am Earl Calijan, an Information Technology student at FEU Institute of Technology specializing in Animation and Game Development, with hands-on experience building games and full-stack web applications. Proficient in Unity, C#, Autodesk Maya, PHP (CodeIgniter 4), JavaScript, and Three.js. Eager to apply a blend of interactive 3D design and modern web engineering to build engaging, user-centered digital experiences.'
];

$projects = [
    [
        'id' => 'alerto-singko',
        'title' => 'Alerto Singko Education Website',
        'tag' => 'ALERTO SINGKO',
        'url' => 'https://your-alerto-singko-website.com',
        'description' => 'A promotional website built to showcase our 3D mobile typhoon preparedness game, Alerto Singko. Features user authentication (login/signup) and an interactive community space where visitors can create posts, like, and comment.',
        'preview_type' => 'alerto',
        'image' => ''
    ],
    [
        'id' => 'gacha-website',
        'title' => 'Alerto Singko Gacha Website',
        'tag' => 'GACHA WEBSITE',
        'url' => 'https://your-alerto-gacha-website.com',
        'description' => 'An interactive gacha web app built as a companion experience for Alerto Singko. Visitors can spin a virtual capsule machine to unlock tiered collectibles (R, SR, and SSR) and track their progress in the Alerto Singko Photo Album.',
        'preview_type' => 'gacha',
        'image' => ''
    ],
    [
        'id' => 'share-screen',
        'title' => 'Share Screen',
        'tag' => 'SHARE SCREEN',
        'url' => 'https://your-sharescreen-website.com',
        'description' => 'Share Screen is a social streaming web application designed for watching movies and series with friends in a single click. It features a curated media gallery, instant room creation and joining with real-time chat, and flexible Free, Pro, and Ultra subscription tiers.',
        'preview_type' => 'sharescreen',
        'image' => ''
    ]
];

$skills = [
    'DEVELOPMENT: GAME DEVELOPMENT, PHP/CODEIGNITER, HTML & CSS, JAVASCRIPT, C++, C#',
    'DESIGN: WEB DESIGN, WIREFRAME CREATION',
    'CORE STRENGTHS: PROBLEM-SOLVING, CRITICAL THINKING'
];

$softwares = [
    'MAYA',
    'UNITY',
    'VISUAL STUDIO CODE',
    'FILEZILLA'
];

$education = [
    [
        'HIGH SCHOOL',
        'OUR LADY OF PERPETUAL SUCCOR COLLEGE',
        'STEM (SCIENCE, TECHNOLOGY, ENGINEERING, AND MATHEMATICS)',
        '2015 - 2023'
    ],
    [
        'COLLEGE',
        'FEU INSTITUTE OF TECHNOLOGY',
        'BACHELOR OF SCIENCE IN INFORMATION TECHNOLOGY WITH A SPECIALIZATION IN ANIMATION AND GAME DEVELOPMENT',
        '2023 - PRESENT'
    ]
];

$certifications = [
    [
        'PMI PROJECT MANAGEMENT READY®',
        'PROJECT MANAGEMENT INSTITUTE',
        '3/17/2026'
    ],
    [
        'PYTHON',
        'INFORMATION TECHNOLOGY SPECIALIST',
        '2/15/2025'
    ],
    [
        'CISCO CERTIFIED SUPPORT TECHNICIAN NETWORKING',
        'CISCO CERTIFIED SUPPORT TECHNICIAN',
        '2/13/2026'
    ],
    [
        'CISCO CERTIFIED SECURITY'
    ]
];

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($profile['name']) ?> — <?= e($profile['role']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-wrapper">
        <header class="top-bar">
            <div class="top-left">
                <a href="<?= e($profile['email']) ?>" class="btn-outline" data-contact="email">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                    </svg>
                    <span>Email</span>
                </a>
            </div>
            <nav class="top-right" aria-label="Contact Links">
                <a href="<?= e($profile['phone']) ?>" class="btn-icon" title="Phone" aria-label="Phone" data-contact="phone">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M6.62 10.79a15.053 15.053 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2Z"/>
                    </svg>
                </a>
                <a href="<?= e($profile['messenger']) ?>" target="_blank" rel="noopener noreferrer" class="btn-icon" title="Messenger" aria-label="Messenger" data-contact="messenger">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2C6.48 2 2 6.14 2 11.25c0 2.91 1.45 5.51 3.72 7.21V22l3.4-1.87c.91.25 1.88.39 2.88.39 5.52 0 10-4.14 10-9.25S17.52 2 12 2Zm1 12.46-2.55-2.72-4.97 2.72 5.47-5.81 2.61 2.72 4.91-2.72-5.47 5.81Z"/>
                    </svg>
                </a>
                <a href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="btn-icon" title="LinkedIn" aria-label="LinkedIn" data-contact="linkedin">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M19 3A2 2 0 0 1 21 5V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V5A2 2 0 0 1 5 3H19M18.5 18.5V13.2A3.26 3.26 0 0 0 15.24 9.94C14.39 9.94 13.4 10.46 12.92 11.24V10.13H10.13V18.5H12.92V13.57C12.92 12.8 13.54 12.17 14.31 12.17A1.4 1.4 0 0 1 15.71 13.57V18.5H18.5M6.88 8.56A1.68 1.68 0 0 0 8.56 6.88C8.56 5.95 7.81 5.19 6.88 5.19A1.69 1.69 0 0 0 5.19 6.88C5.19 7.81 5.95 8.56 6.88 8.56M8.27 18.5V10.13H5.5V18.5H8.27Z"/>
                    </svg>
                </a>
                <button type="button" class="btn-outline btn-edit-links" id="openModalBtn">Edit Links</button>
            </nav>
        </header>

        <main>
            <section class="hero-section">
                <h1 class="hero-name"><?= e($profile['name']) ?></h1>
                <p class="hero-role"><?= e($profile['role']) ?></p>
            </section>

            <hr class="divider">

            <section class="intro-section">
                <div class="portrait-frame">
                    <img src="<?= e($profile['portrait']) ?>" alt="<?= e($profile['name']) ?> portrait" id="portraitImg" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="portrait-fallback">
                        <span>EC</span>
                        <small>Place photo at <?= e($profile['portrait']) ?></small>
                    </div>
                </div>
                <div class="intro-content">
                    <h2>Introduction about myself</h2>
                    <p><?= e($profile['bio']) ?></p>
                </div>
            </section>

            <hr class="divider">

            <section class="portfolio-section" id="portfolio">
                <h2 class="section-heading-center">Portfolio</h2>

                <div class="portfolio-list">
                    <?php foreach ($projects as $index => $project): ?>
                        <a href="<?= e($project['url']) ?>" target="_blank" rel="noopener noreferrer" class="portfolio-row" data-project-id="<?= e($project['id']) ?>">
                            <div class="project-preview">
                                <?php if (!empty($project['image'])): ?>
                                    <img src="<?= e($project['image']) ?>" alt="<?= e($project['title']) ?> preview" class="project-thumb-img">
                                <?php elseif ($project['preview_type'] === 'alerto'): ?>
                                    <div class="mockup-alerto">
                                        <div class="mockup-alerto-hero">
                                            <span class="mockup-badge">PAGASA SIGNAL SIMULATOR</span>
                                            <strong>ALERTO SINGKO</strong>
                                            <span class="mockup-cta">PLAY &amp; LEARN</span>
                                        </div>
                                        <div class="mockup-alerto-about">
                                            <span>ABOUT THE GAME</span>
                                            <div class="mockup-bars"><i></i><i></i></div>
                                        </div>
                                        <div class="mockup-alerto-grid">
                                            <div></div>
                                            <div></div>
                                            <div></div>
                                            <div></div>
                                        </div>
                                    </div>
                                <?php elseif ($project['preview_type'] === 'gacha'): ?>
                                    <div class="mockup-gacha">
                                        <div class="mockup-gacha-top">
                                            <div class="mockup-gacha-card">
                                                <span>CAPSULE POOL</span>
                                                <small>R • SR • SSR</small>
                                            </div>
                                            <div class="mockup-gacha-machine">
                                                <div class="capsule-dome">
                                                    <span class="cap c1"></span>
                                                    <span class="cap c2"></span>
                                                    <span class="cap c3"></span>
                                                    <span class="cap c4"></span>
                                                </div>
                                                <div class="capsule-btn">SPIN</div>
                                            </div>
                                        </div>
                                        <div class="mockup-gacha-album">
                                            <span>Alerto Singko Photo Album</span>
                                            <div class="album-slots">
                                                <div></div><div></div><div></div>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="mockup-sharescreen">
                                        <div class="mockup-ss-hero">
                                            <span>WATCH TOGETHER</span>
                                            <div class="ss-thumbs">
                                                <div></div><div></div><div></div>
                                            </div>
                                        </div>
                                        <div class="mockup-ss-catalog">
                                            <div class="ss-poster p1">HOME</div>
                                            <div class="ss-poster p2"></div>
                                            <div class="ss-poster p3"></div>
                                            <div class="ss-poster p4"></div>
                                        </div>
                                        <div class="mockup-ss-tiers">
                                            <span>FREE</span>
                                            <span>PRO</span>
                                            <span>ULTRA</span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="project-details">
                                <h3><?= e($project['title']) ?></h3>
                                <p><?= e($project['description']) ?></p>
                                <span class="visit-hint">Visit live website &rarr;</span>
                            </div>

                            <div class="project-tag">
                                <span><?= e($project['tag']) ?></span>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M7 17 17 7"></path>
                                    <path d="M7 7h10v10"></path>
                                </svg>
                            </div>
                        </a>

                        <?php if ($index < count($projects) - 1): ?>
                            <hr class="divider">
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="credentials-grid">
                <div class="credential-box">
                    <div class="credential-group">
                        <h2>Skills &amp; Credentials</h2>
                        <ul class="tracked-list">
                            <?php foreach ($skills as $skill): ?>
                                <li><?= e($skill) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="credential-group">
                        <h2>Softwares</h2>
                        <ul class="tracked-list">
                            <?php foreach ($softwares as $software): ?>
                                <li><?= e($software) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="credential-box">
                    <div class="credential-group">
                        <h2>Education</h2>
                        <?php foreach ($education as $eduBlock): ?>
                            <ul class="tracked-list spaced-block">
                                <?php foreach ($eduBlock as $line): ?>
                                    <li><?= e($line) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endforeach; ?>
                    </div>

                    <div class="credential-group">
                        <h2>Certifications</h2>
                        <?php foreach ($certifications as $certBlock): ?>
                            <ul class="tracked-list spaced-block">
                                <?php foreach ($certBlock as $line): ?>
                                    <li><?= e($line) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <div class="modal-backdrop" id="linksModal" aria-hidden="true">
        <div class="modal-panel" role="dialog" aria-labelledby="modalTitle">
            <div class="modal-header">
                <h3 id="modalTitle">Configure Direct Links</h3>
                <button type="button" class="btn-icon" id="closeModalBtn" aria-label="Close modal">&times;</button>
            </div>
            <form id="linksForm" class="modal-form">
                <label>
                    <span>Alerto Singko Education Website URL</span>
                    <input type="url" name="alerto-singko" placeholder="https://...">
                </label>
                <label>
                    <span>Alerto Singko Gacha Website URL</span>
                    <input type="url" name="gacha-website" placeholder="https://...">
                </label>
                <label>
                    <span>Share Screen Website URL</span>
                    <input type="url" name="share-screen" placeholder="https://...">
                </label>
                <label>
                    <span>Email (mailto:)</span>
                    <input type="text" name="email" placeholder="mailto:you@example.com">
                </label>
                <label>
                    <span>Phone (tel:)</span>
                    <input type="text" name="phone" placeholder="tel:+639...">
                </label>
                <label>
                    <span>Messenger URL</span>
                    <input type="url" name="messenger" placeholder="https://m.me/...">
                </label>
                <label>
                    <span>LinkedIn URL</span>
                    <input type="url" name="linkedin" placeholder="https://linkedin.com/in/...">
                </label>
                <div class="modal-actions">
                    <button type="button" class="btn-outline" id="resetLinksBtn">Reset Defaults</button>
                    <button type="submit" class="btn-primary">Save Links</button>
                </div>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>