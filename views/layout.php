<?php
defined('ROOT_DIR') || exit;
$home = $ctx['page'] === 'home';
$cover = $home && (int)($_GET['page_num'] ?? 1) <= 1;
?>
<div class="air<?= $cover ? ' summer' : '' ?><?= $home ? ' gallery' : '' ?>">
  <a class="jump" href="#journal">跳至正文</a>
  <header class="opening">
    <?= $ctx['header'] ?>
    <?php if ($cover): ?>
    <a class="canvas" href="themes/pleinair/parasol.jpg" target="_blank" rel="noopener" aria-label="在新窗口欣赏完整画作">
      <img src="themes/pleinair/parasol.jpg" alt="莫奈《撑阳伞的女人》，草坡上的卡米耶与让" fetchpriority="high">
      <span class="expand" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M4 10V4h6M14 4h6v6m0 4v6h-6M4 14v6h6"/></svg></span>
    </a>
    <?php endif ?>
  </header>
  <main class="main" id="journal" tabindex="-1">
    <div class="section-head">
      <div><?= $home ? '近 日 随 笔' : '<a href="index.php#journal">←　全部随笔</a>' ?></div>
      <form role="search" action="index.php">
        <input type="hidden" name="page" value="search">
        <input aria-label="搜索文章" type="search" name="q" required placeholder="寻找一篇文章" value="<?= e(is_string($_GET['q'] ?? null) ? $_GET['q'] : '') ?>">
        <button aria-label="搜索"><svg width="18" height="18" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.7"><circle cx="10" cy="10" r="7"/><path d="M15 15l6 6"/></svg></button>
      </form>
    </div>
    <?= $home ? str_replace('id="qmPostList"', 'id="air-list"', $ctx['main']) : $ctx['main'] ?>
  </main>
  <div class="closing"><a href="index.php" class="signature"><?=e(get_setting('site_title'))?></a><?= $ctx['footer'] ?></div>
</div>
