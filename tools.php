<?php
$categories = include __DIR__.'/data/tools.php';
include __DIR__.'/includes/header.php';
?>
<section class="container">
  <h1>All Tools</h1>
  <p>Browse all available tools arranged by category.</p>
  <div class="all-tools">
    <?php foreach($categories as $cat): ?>
      <h2 id="cat-<?=htmlspecialchars($cat['id'])?>"><?=htmlspecialchars($cat['title'])?></h2>
      <div class="tool-grid">
        <?php foreach($cat['tools'] as $slug=>$name): ?>
          <article class="tool-card">
            <h3><?=htmlspecialchars($name)?></h3>
            <p class="desc">A quick description of <?=htmlspecialchars($name)?></p>
            <a class="btn use" href="/tool.php?tool=<?=urlencode($slug)?>">Use Tool</a>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>
