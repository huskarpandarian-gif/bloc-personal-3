<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow"><span class="eyebrow-line"></span> UN ESPACIO PERSONAL</span>
      <h1>Ideas, código y<br><em>cosas que aprendo.</em></h1>
      <p class="hero-lead">Soy una persona curiosa que disfruta construir cosas, explorar tecnología y compartir lo que descubre en el camino.</p>
      <div class="hero-actions">
        <a class="button button-dark" href="/?page=blog">Leer artículos <span>↗</span></a>
        <a class="text-link" href="/?page=sobre-mi">Conoce mi historia</a>
      </div>
      <div class="hero-note"><span class="note-dot"></span> Aprendiendo, creando y mejorando cada día.</div>
    </div>
    <div class="hero-art">
      <div class="art-card">
        <div class="art-top"><span>NOTAS DE CAMPO</span><span>01 — 26</span></div>
        <div class="art-symbol">✳</div>
        <div class="art-bottom"><span>CREATIVIDAD<br>EN PROCESO</span><span class="art-arrow">↗</span></div>
      </div>
      <div class="art-caption">Una bitácora de ideas<br>en constante evolución.</div>
    </div>
  </div>
</section>

<section class="container section latest-section">
  <div class="section-heading">
    <div><span class="eyebrow">LA BITÁCORA</span><h2>Entradas recientes<span class="brand-dot">.</span></h2></div>
    <a class="text-link" href="/?page=blog">Ver todos los artículos ↗</a>
  </div>
  <div class="post-grid">
    <?php foreach (array_slice($posts, 0, 3) as $index => $post): ?>
      <article class="post-card">
        <div class="post-visual visual-<?= $index + 1 ?>"><span><?= sprintf('%02d', $index + 1) ?></span><b><?= $index === 0 ? '⌘' : ($index === 1 ? '✳' : '↗') ?></b></div>
        <div class="post-meta"><?= e($post['category']) ?> <span>·</span> <?= e($post['date']) ?></div>
        <h3><?= e($post['title']) ?></h3>
        <p><?= e($post['excerpt']) ?></p>
        <a class="read-link" href="/?page=blog">Leer artículo <span>→</span></a>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="quote-band">
  <div class="container quote-inner"><span class="quote-mark">“</span><p>El conocimiento crece cuando lo ponemos en práctica y lo compartimos.</p><span class="quote-sign">— Una idea para recordar</span></div>
</section>
