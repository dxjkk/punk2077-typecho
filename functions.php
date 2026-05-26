<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

function themeConfig(Typecho\Widget\Helper\Form $form)
{
    $logo = new Typecho\Widget\Helper\Form\Element\Text(
        'logoUrl',
        null,
        '',
        _t('Logo URL'),
        _t('输入站点 Logo 图片地址（可选）。')
    );

    $heroText = new Typecho\Widget\Helper\Form\Element\Textarea(
        'heroText',
        null,
        "NEURAL CORE 2077 ONLINE\nAI DATABASE LINKED\nTACTICAL HUD ACTIVE",
        _t('首页 Hero 文案'),
        _t('支持多行文本。')
    );

    $adsHeader = new Typecho\Widget\Helper\Form\Element\Textarea(
        'adsHeader',
        null,
        '',
        _t('顶部广告代码'),
        _t('支持 Google AdSense 代码。留空则不显示。')
    );

    $adsSidebar = new Typecho\Widget\Helper\Form\Element\Textarea(
        'adsSidebar',
        null,
        '',
        _t('侧边栏广告代码'),
        _t('支持 HTML/JS 广告代码。')
    );

    $adsArticle = new Typecho\Widget\Helper\Form\Element\Textarea(
        'adsArticle',
        null,
        '',
        _t('文章内广告代码'),
        _t('显示在文章正文之后。')
    );

    $seoKeywords = new Typecho\Widget\Helper\Form\Element\Text(
        'seoKeywords',
        null,
        'AI, Cyberpunk, Typecho, Future Tech',
        _t('默认 SEO Keywords'),
        _t('多个关键字用英文逗号分隔。')
    );

    $seoDescription = new Typecho\Widget\Helper\Form\Element\Textarea(
        'seoDescription',
        null,
        'NEURAL CORE 2077 - Futuristic AI blog and resource directory terminal.',
        _t('默认 SEO Description'),
        _t('用于首页和无摘要页面。')
    );

    $form->addInput($logo);
    $form->addInput($heroText);
    $form->addInput($adsHeader);
    $form->addInput($adsSidebar);
    $form->addInput($adsArticle);
    $form->addInput($seoKeywords);
    $form->addInput($seoDescription);
}

function themeFields(Typecho\Widget\Helper\Layout $layout)
{
    $aiClass = new Typecho\Widget\Helper\Form\Element\Text('aiClass', null, 'INTEL REPORT', _t('AI 分类'), _t('文章 AI 分类标签')); 
    $threatLevel = new Typecho\Widget\Helper\Form\Element\Select('threatLevel', [
        'LOW' => 'LOW',
        'MEDIUM' => 'MEDIUM',
        'HIGH' => 'HIGH',
        'CRITICAL' => 'CRITICAL',
    ], 'LOW', _t('威胁等级'));

    $layout->addItem($aiClass);
    $layout->addItem($threatLevel);
}

function neuralCoreSeoTitle($archive)
{
    if ($archive->is('single')) {
        return $archive->title . ' | ' . $archive->options->title;
    }
    if ($archive->is('category')) {
        return $archive->archiveTitle('分类: ', '', '') . ' | ' . $archive->options->title;
    }
    if ($archive->is('tag')) {
        return $archive->archiveTitle('标签: ', '', '') . ' | ' . $archive->options->title;
    }
    if ($archive->is('search')) {
        return '搜索: ' . $archive->keywords . ' | ' . $archive->options->title;
    }

    return $archive->options->title;
}

function neuralCoreMetaDescription($archive)
{
    if ($archive->is('single') && $archive->excerpt) {
        return trim(strip_tags($archive->excerpt));
    }

    return $archive->options->seoDescription ?: $archive->options->description;
}

function neuralCoreDirectoryData()
{
    return [
        [
            'title' => 'OpenAI',
            'desc' => '领先的 AI 研究与产品平台',
            'link' => 'https://openai.com',
            'tags' => ['LLM', 'API', 'Research'],
            'class' => 'AI LAB',
            'featured' => true,
            'image' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=960&q=80'
        ],
        [
            'title' => 'Hugging Face',
            'desc' => '开源机器学习模型与数据社区',
            'link' => 'https://huggingface.co',
            'tags' => ['Open Source', 'NLP'],
            'class' => 'MODEL HUB',
            'featured' => true,
            'image' => 'https://images.unsplash.com/photo-1518773553398-650c184e0bb3?auto=format&fit=crop&w=960&q=80'
        ],
        [
            'title' => 'Papers with Code',
            'desc' => 'AI 论文与实现索引数据库',
            'link' => 'https://paperswithcode.com',
            'tags' => ['Paper', 'Benchmark'],
            'class' => 'RESEARCH DB',
            'featured' => false,
            'image' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=960&q=80'
        ]
    ];
}
