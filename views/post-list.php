<?php
defined('ROOT_DIR') || exit;
if (!$ctx['items']) { echo '<p>还没有文章。</p>'; return; }
foreach ($ctx['items'] as $entry):
    $url = 'index.php?page=post&amp;id='.(int)$entry['id'];
    $src = '';
    if (preg_match('~<img\b[^>]*?\ssrc\s*=\s*(["\x27])([^"\x27]+)\1~i', $entry['content'] ?? '', $m)) {
        $candidate = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if (qm_is_safe_url($candidate) && !preg_match('~^mailto:~i', $candidate)) $src = $candidate;
    }
?>
<article class="plate<?= $src ? '' : ' prose' ?>">
    <?php if ($src): ?><a class="piece" href="<?= $url ?>" tabindex="-1" aria-hidden="true"><img loading="lazy" src="<?= e($src) ?>" alt=""></a><?php endif ?>
    <div><time><?=date("Y . m . d",$entry["created_at"])?></time>
        <h2><a href="<?= $url ?>"><?= e($entry['title']) ?></a></h2>
        <p><?= e(strip_tags(($entry['summary'] ?? '') ?: make_summary($entry['content'] ?? '', 160))) ?></p>
        <a class="more" href="<?= $url ?>">阅读全文　→</a>
    </div>
</article>
<?php endforeach;
if ($ctx['pagination']['totalPages'] > 1) echo pagination_html($ctx['pagination'], 'index.php?page=home');
