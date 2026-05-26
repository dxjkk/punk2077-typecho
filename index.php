<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>
<section class="content">
    <section class="hero panel">
        <h2>AI CORE INTERFACE</h2>
        <pre><?php $this->options->heroText(); ?></pre>
    </section>

    <section class="panel">
        <h2>FEATURED INTELLIGENCE REPORTS</h2>
        <?php while($this->next()): ?>
            <article class="post-card cut-corner">
                <span class="ai-class"><?php echo htmlspecialchars($this->fields->aiClass ?: 'INTEL REPORT'); ?></span>
                <h3><a href="<?php $this->permalink(); ?>"><?php $this->title(); ?></a></h3>
                <div class="meta">THREAT: <?php echo htmlspecialchars($this->fields->threatLevel ?: 'LOW'); ?> // <?php $this->date('Y-m-d'); ?></div>
                <p><?php $this->excerpt(140, '...'); ?></p>
            </article>
        <?php endwhile; ?>
        <?php $this->pageNav('<< PREV', 'NEXT >>'); ?>
    </section>

    <section class="panel">
        <h2>AI RESOURCE DIRECTORY</h2>
        <div class="directory-grid">
            <?php foreach (neuralCoreDirectoryData() as $site): ?>
                <div class="site-card cut-corner <?php echo $site['featured'] ? 'featured' : ''; ?>">
                    <img src="<?php echo $site['image']; ?>" alt="<?php echo htmlspecialchars($site['title']); ?>">
                    <h4><?php echo htmlspecialchars($site['title']); ?></h4>
                    <p><?php echo htmlspecialchars($site['desc']); ?></p>
                    <div class="tags"><?php echo implode(' · ', $site['tags']); ?></div>
                    <div class="class"><?php echo $site['class']; ?></div>
                    <a target="_blank" rel="nofollow noopener" href="<?php echo $site['link']; ?>">ACCESS</a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</section>
<?php $this->need('sidebar.php'); ?>
<?php $this->need('footer.php'); ?>
