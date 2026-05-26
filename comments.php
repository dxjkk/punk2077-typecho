<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<section class="panel comments-terminal">
    <h2>COMMENT PROTOCOL</h2>
    <?php $this->comments()->to($comments); ?>
    <?php if ($comments->have()): ?>
        <?php $comments->listComments(); ?>
        <?php $comments->pageNav('&laquo;', '&raquo;'); ?>
    <?php endif; ?>

    <?php if($this->allow('comment')): ?>
    <form method="post" action="<?php $this->commentUrl() ?>" class="comment-form">
        <input type="text" name="author" placeholder="CALLSIGN" required>
        <input type="email" name="mail" placeholder="EMAIL" required>
        <input type="url" name="url" placeholder="URL (OPTIONAL)">
        <textarea name="text" placeholder="INPUT TRANSMISSION..." required></textarea>
        <button type="submit">TRANSMIT</button>
    </form>
    <?php else: ?>
        <p>COMMENT CHANNEL CLOSED.</p>
    <?php endif; ?>
</section>
