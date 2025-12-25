<?php
$categories = include __DIR__.'/data/tools.php';
include __DIR__.'/includes/header.php';
?>
<section class="hero">
  <div class="hero-inner container">
    <div class="hero-left">
      <h1>Free SEO Tools, All in One Place</h1>
      <p class="sub">Analyze, Create, Rank — fast and free.</p>
      <a class="primary-cta" href="/tools.php">Explore Tools</a>

      <!-- Drag & Drop upload card inspired by the provided theme -->
      <div style="margin-top:18px">
        <div class="upload-card">
          <div class="upload-drop" id="dropZone">
            <h3>Drag & Drop Files here</h3>
            <p class="muted">Or choose a file to upload</p>
            <button class="upload-btn">Or Choose File</button>
          </div>
          <div style="width:140px; text-align:center">
            <div style="width:120px; height:120px; border-radius:12px; background:linear-gradient(180deg,#fff,#f3f8ff); display:flex; align-items:center; justify-content:center; box-shadow:0 12px 30px rgba(12,18,40,0.06)">📁</div>
            <p class="muted" style="margin-top:10px; font-size:13px">Upload & use tools instantly</p>
          </div>
        </div>

        <div class="top-icons" style="margin-top:16px">
          <div class="top-icon">📷</div>
          <div class="top-icon">✂️</div>
          <div class="top-icon">🔡</div>
          <div class="top-icon">🎞️</div>
          <div class="top-icon">🧩</div>
        </div>
      </div>

    </div>
    <div class="hero-right">
      <!-- Minimal right-side illustration or promotional area -->
      <div class="card" style="padding:24px; border-radius:16px; display:inline-block">
        <h3 style="margin:0">Fast · Secure · Free</h3>
        <p class="muted" style="margin-top:8px">Tools designed for creators, editors and SEO pros. Start with the search bar below or explore popular tools.</p>
      </div>
    </div>
  </div>
</section>

<section class="searchbar container">
  <div class="seo-tools-top">
    <div class="mini-tools">Website SEO Analysis: <a href="/tool.php?tool=seo-score">Site Audit</a> | <a href="/tool.php?tool=page-speed">PageSpeed</a> | <a href="/tool.php?tool=backlink-checker">Backlink</a></div>
  </div>
  <input id="toolSearch" type="search" placeholder="Search a tool..." />
</section>

<?php foreach($categories as $cat): ?>
<section class="tool-section container" id="<?= htmlspecialchars($cat['id']) ?>">
  <div class="section-head">
    <h2>🛠️ <?= htmlspecialchars($cat['title']) ?></h2>
    <p class="muted"><?= htmlspecialchars($cat['description']) ?></p>
  </div>
  <div class="tool-grid" data-category="<?= htmlspecialchars($cat['id']) ?>">
    <?php foreach($cat['tools'] as $slug => $name): ?>
      <article class="tool-card" data-name="<?= htmlspecialchars(strtolower($name)) ?>">
        <div class="tool-icon">🔧</div>
        <h3><?= htmlspecialchars($name) ?></h3>
        <p class="desc">Quick and free: <?= htmlspecialchars($name) ?> to help you improve your workflow.</p>
        <a class="btn use" href="/tool.php?tool=<?= urlencode($slug) ?>">Use Tool</a>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php endforeach; ?>

<?php include __DIR__.'/includes/footer.php'; ?>
