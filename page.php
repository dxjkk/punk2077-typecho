<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>
<section class="content">
<article class="panel post-detail">
    <header><h1><?php $this->title(); ?></h1></header>
    <section class="entry-content"><?php $this->content(); ?></section>
</article>
</section>
<?php $this->need('sidebar.php'); ?>
<?php $this->need('footer.php'); ?>
