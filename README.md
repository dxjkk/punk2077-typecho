# NEURAL GLASS OS (Typecho Theme)

一个面向 Typecho 1.3 / PHP 8.0 的电影级未来 AI CMS 主题，融合 Apple Liquid Glass + Cyberpunk 2077 HUD。

## 当前实现（v2）

- WebGL1 液态玻璃背景层（移动端可运行）
- FBO 双缓冲（ping-pong）波动模拟
- 9-tap 等方采样波传播，降低方格伪影
- 非线性阻尼（小波快衰减，大波慢衰减）
- 触控/鼠标输入，使用 capsule SDF 轨迹注入
- 基于梯度的折射扰动（不归一化）
- 曲率项参与镜片感增强
- 轻量色散、Fresnel 反射、双 lobe 高光
- HUD/扫描线/切角/玻璃面板 UI 系统
- 博客、文章、页面、评论、搜索、标签、分类
- 主题设置：SEO 默认字段、广告位、Hero、Logo

## 主题结构

- `functions.php`：主题配置、SEO helper、目录数据
- `header.php`：字体、SEO Meta、结构化数据、主框架
- `index.php`：情报文章列表 + AI 目录面板
- `post.php`：文章详情战术报告布局
- `comments.php`：终端通信风格评论面板
- `style.css`：Liquid Glass + Cyberpunk HUD 视觉系统
- `assets/js/theme.js`：WebGL1 流体玻璃引擎

## 说明

这是 Typecho 主题层实现，不是独立 Node/Next.js 应用。
如需完整“后台 AI 指挥中心 / 目录 CRUD / analytics panel / 排程发布增强”，建议以 Typecho 插件补齐后台模块。
