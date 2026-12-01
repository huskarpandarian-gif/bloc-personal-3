<section class="page-hero compact">
  <div class="container">
    <span class="eyebrow">ARTÍCULOS Y APUNTES</span>
    <h1>El blog<span class="brand-dot">.</span></h1>
    <p class="hero-lead">Ideas, aprendizajes y experiencias documentadas en el camino.</p>
  </div>
</section>
<section class="container content-section blog-list">
  <?php foreach ($posts as $index => $post): ?>
    <article class="blog-row">
      <div class="blog-index"><?= sprintf('%02d', $index + 1) ?></div>
      <div class="blog-main">
        <div class="post-meta"><?= e($post['category']) ?> <span>·</span> <?= e($post['date']) ?> <span>·</span> <?= e($post['read']) ?></div>
        <h2><?= e($post['title']) ?></h2>
        <p><?= e($post['excerpt']) ?></p>
        <details class="article-details">
          <summary>Leer artículo completo <span>＋</span></summary>
          <p><?= e($post['body']) ?></p>
        </details>
      </div>
      <div class="blog-decoration"><?= $index === 0 ? '⌘' : ($index === 1 ? '✳' : '↗') ?></div>
    </article>
  <?php endforeach; ?>
</section>
