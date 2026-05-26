<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<aside class="hud-sidebar">
    <section class="panel">
        <h3>SEARCH TERMINAL</h3>
        <form method="post" action="<?php $this->options->siteUrl(); ?>">
            <input type="text" name="s" placeholder="Input query protocol...">
            <button type="submit">SCAN</button>
        </form>
    </section>

    <section class="panel">
        <h3>TAG MATRIX</h3>
        <div class="tag-cloud">
            <?php $this->widget('Widget_Metas_Tag_Cloud', 'ignoreZeroCount=1&limit=20')->to($tags); ?>
            <?php while($tags->next()): ?>
                <a href="<?php $tags->permalink(); ?>"><?php $tags->name(); ?></a>
            <?php endwhile; ?>
        </div>
    </section>

    <?php if ($this->options->adsSidebar): ?>
    <section class="panel ad-slot"><?php echo $this->options->adsSidebar; ?></section>
    <?php endif; ?>
</aside>
