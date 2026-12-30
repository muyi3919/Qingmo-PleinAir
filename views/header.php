<?php
defined('ROOT_DIR') || exit;
$cover = $ctx['page']==='home' && (int)($_GET['page_num'] ?? 1)<=1;
$title = (string)get_setting('site_title');
$author = trim((string)get_setting('author_name','')) ?: 'Plein Air';
?>
<div class="header">
  <div class="topline">
    <a class="brand" href="index.php" aria-label="返回首页">
      <svg viewBox="0 0 48 46" width="42" role="presentation"><g transform="rotate(-24 24 20)">
      <path d="M23 2h2v38q-1 7-7 4l-2-4 2-1q3 6 5 1" fill="#675d3b"/>
      <path d="M2 23Q5 6 24 5Q42 7 46 23Q40 19 35 23Q30 19 24 23Q17 19 12 23Q7 19 2 23" fill="#698062"/>
      <path d="M2 23Q5 6 24 5Q13 10 12 23Q7 19 2 23M24 5Q34 10 35 23Q30 19 24 23Z" fill="#96aa77"/>
      <path d="M12 22Q15 8 24 5L24 22" fill="#84985c"/></g></svg>
      <?=e($cover ? $author : $title)?>
    </a>
    <?php if (preg_match('~<nav\b.*?</nav>~s', $default, $menu)) echo $menu[0]; ?>
  </div>
  <?php if ($cover): ?>
  <div class="letter">
    <div class="season"><i></i> EN PLEIN AIR</div>
    <h1 class="<?=mb_strlen($title)>7?'long':''?>"><?=e($title)?></h1>
    <svg class="brush" viewBox="0 0 246 19" aria-hidden="true"><path fill="#d5ab46" d="M1 14Q77 -3 224 6L212 7L245 10Q145 5 43 14L52 11L9 17L14 14Z"/><path d="M26 17Q89 4 226 13" stroke="#b58a32" fill="none" opacity=".6"/></svg>
    <p><?=e(get_setting('site_description',''))?></p>
    <a class="read" href="#journal">翻开随笔 <span>↓</span></a>
  </div>
  <div class="credit"><i></i><span>Claude Monet, 1875<br><small>撑阳伞的女人</small></span></div>
  <?php endif ?>
</div>
