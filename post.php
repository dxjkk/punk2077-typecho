<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>
<section class="content">
<article class="panel post-detail">
    <header>
        <span class="ai-class"><?php echo htmlspecialchars($this->fields->aiClass ?: 'INTEL REPORT'); ?></span>
        <h1><?php $this->title(); ?></h1>
        <div class="meta">DATE: <?php $this->date('Y-m-d H:i'); ?> | THREAT: <?php echo htmlspecialchars($this->fields->threatLevel ?: 'LOW'); ?></div>
    </header>
    <section class="entry-content"><?php $this->content(); ?></section>
    <?php if ($this->options->adsArticle): ?><section class="ad-slot"><?php echo $this->options->adsArticle; ?></section><?php endif; ?>
    <footer class="meta">TAGS: <?php $this->tags(',', true, 'UNLABELED'); ?></footer>
</article>
<?php $this->need('comments.php'); ?>
</section>
<?php $this->need('sidebar.php'); ?>
<?php $this->need('footer.php'); ?>
