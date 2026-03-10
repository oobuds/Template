# Aurora - 独角数卡模板

一款全新设计的独角数卡（Dujiaoka）前端模板，采用现代简约设计风格，支持深色/浅色模式切换。

## 特色

- **现代设计风格**：采用圆角卡片、渐变色彩、玻璃拟态等现代 UI 设计元素
- **深色/浅色模式**：内置主题切换，自动记忆用户偏好
- **完全响应式**：适配手机、平板、桌面等各种屏幕尺寸
- **轻量级依赖**：仅使用 Bootstrap 5.3 + Bootstrap Icons，通过 CDN 加载，无需构建工具
- **流畅动画**：精心设计的 hover 效果和过渡动画
- **完整功能**：包含所有独角数卡所需页面

## 包含页面

| 页面 | 文件 | 说明 |
|------|------|------|
| 首页 | `home.blade.php` | 商品分组展示、搜索筛选 |
| 购买页 | `buy.blade.php` | 商品详情、下单表单、支付选择 |
| 订单确认页 | `bill.blade.php` | 订单汇总、确认支付 |
| 订单详情页 | `orderinfo.blade.php` | 订单状态、卡密信息、一键复制 |
| 扫码支付页 | `qrpay.blade.php` | 二维码展示、自动轮询支付状态 |
| 订单查询页 | `searchOrder.blade.php` | 订单号/邮箱/浏览器缓存查询 |
| 错误页 | `error.blade.php` | 统一错误展示 |

## 使用方法

1. 将 `template` 目录**里面的**所有文件覆盖到独角数卡程序的根目录下
2. 登录独角数卡后台，在 **系统设置 > 基本设置** 中选择 `Aurora[极光主题]` 模板
3. 保存设置即可完成主题切换

## 文件结构

```
template/
├── config/
│   └── dujiaoka.php              # 模板注册配置
├── public/
│   └── assets/
│       └── aurora/
│           ├── css/
│           │   └── style.css     # 自定义样式
│           └── js/
│               └── main.js       # 主题切换、Toast通知等
└── resources/
    └── views/
        └── aurora/
            ├── layouts/          # 布局组件
            │   ├── default.blade.php
            │   ├── seo.blade.php
            │   ├── _header.blade.php
            │   ├── _css.blade.php
            │   ├── _script.blade.php
            │   ├── _nav.blade.php
            │   ├── _footer.blade.php
            │   ├── _goods.blade.php
            │   └── _seoheader.blade.php
            ├── static_pages/     # 页面模板
            │   ├── home.blade.php
            │   ├── buy.blade.php
            │   ├── bill.blade.php
            │   ├── orderinfo.blade.php
            │   ├── qrpay.blade.php
            │   └── searchOrder.blade.php
            └── errors/           # 错误页面
                └── error.blade.php
```

## 技术栈

- **CSS 框架**: Bootstrap 5.3（CDN）
- **图标库**: Bootstrap Icons（CDN）
- **字体**: Inter（Google Fonts）
- **JS 库**: jQuery 3.7.1 + ClipboardJS（CDN）

## 设计理念

Aurora 主题的设计灵感来自极光的优雅与流畅：

- **色彩**：以 Indigo-Violet 渐变为主色调，搭配中性灰色系背景
- **圆角**：大圆角卡片设计，营造柔和友好的视觉体验
- **空间**：充分留白，让内容呼吸
- **交互**：细腻的 hover 效果和状态变化动画

## 兼容性

- 独角数卡 2.x 原版程序
- 现代浏览器（Chrome、Firefox、Safari、Edge）

## 许可证

MIT License
