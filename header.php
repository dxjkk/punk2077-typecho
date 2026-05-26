<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="<?php $this->options->charset(); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(neuralCoreSeoTitle($this)); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars(neuralCoreMetaDescription($this)); ?>">
    <meta name="keywords" content="<?php $this->options->seoKeywords(); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars(neuralCoreSeoTitle($this)); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars(neuralCoreMetaDescription($this)); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php $this->permalink(); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="<?php $this->permalink(); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700&family=Oxanium:wght@300;400;600&family=Rajdhani:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php $this->options->themeUrl('style.css'); ?>">
    <?php $this->header(); ?>
    <script type="application/ld+json">{
      "@context":"https://schema.org",
      "@type":"WebSite",
      "name":"<?php $this->options->title(); ?>",
      "url":"<?php $this->options->siteUrl(); ?>"
    }</script>
</head>
<body>
<canvas id="liquid-glass-canvas" aria-hidden="true"></canvas>
<div class="scanline"></div>
<header class="hud-header">
    <div class="brand-block">
        <?php if ($this->options->logoUrl): ?>
            <img src="<?php $this->options->logoUrl(); ?>" class="logo" alt="logo">
        <?php endif; ?>
        <h1><a href="<?php $this->options->siteUrl(); ?>">NEURAL CORE 2077</a></h1>
        <small>FUTURISTIC AI OPERATING INTERFACE</small>
    </div>
    <nav class="hud-nav">
        <a href="<?php $this->options->siteUrl(); ?>">HOME</a>
        <?php $this->widget('Widget_Metas_Category_List')->to($categories); ?>
        <?php while ($categories->next()): ?>
            <a href="<?php $categories->permalink(); ?>"><?php $categories->name(); ?></a>
        <?php endwhile; ?>
    </nav>
</header>
<?php if ($this->options->adsHeader): ?><section class="ad-slot"><?php echo $this->options->adsHeader; ?></section><?php endif; ?>
<main class="system-grid">
