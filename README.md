# NEURAL CORE 2077 (Typecho Theme)

Cyberpunk 2077 / Tactical HUD 风格 Typecho 1.3 主题，兼容 PHP 8.0。

## 已实现功能

- 博客系统（列表、详情、Markdown 渲染依赖 Typecho 编辑器）
- 标签、分类、搜索
- 赛博朋克评论区样式
- AI 资源站目录模块（首页）
- 主题设置：Logo、Hero 文案、SEO、广告位（顶部/侧边/文内）
- SEO 基础支持：title、description、keywords、canonical、OG、Twitter Card

## 安装

1. 将主题放置在 `usr/themes/neural-core-2077`。
2. 登录 Typecho 后台 -> 外观，启用 **Neural Core 2077**。
3. 在主题设置中配置 SEO 与广告代码。

## 目录系统扩展建议

当前目录数据通过 `functions.php::neuralCoreDirectoryData()` 提供静态样例。
可扩展为：

- 自定义文章类型 / 独立数据表
- 后台管理页面（增删改查）
- 自动截图服务

## 后续增强建议

- 增加 sitemap.xml / robots.txt 路由
- 增加结构化数据 JSON-LD
- 增加实时搜索建议 API
- 接入统计看板（GA4 / Plausible）
- 增加后台“AI 指挥中心”独立插件
