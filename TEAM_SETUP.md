# GEOSpace 团队安装与使用

本仓库供 BZ LieFeng 团队使用。猎风 GEO 的主题、文章源稿和初始化数据都在仓库中；本地数据库、管理员密码、模型 API 密钥和咨询记录不会随代码提交。

## 首次安装

1. 运行 `git clone https://github.com/Jsonpython123324/GEOSpace.git`。仓库已公开，克隆和拉取无需登录 GitHub；已配置 SSH 的成员也可使用 `git clone git@github.com:Jsonpython123324/GEOSpace.git`。
2. 在项目目录运行 `cp .env.example .env`。启动前设置 `.env` 中的 `APP_URL`、`APP_PORT`、`GEOFLOW_ADMIN_EMAIL`、`GEOFLOW_ADMIN_PASSWORD` 和 `DB_PASSWORD`。管理员密码请使用独立的强密码。
3. 运行 `docker compose up -d --build`，等待 `app`、`web`、`postgres` 和 `redis` 正常启动。
4. 运行 `docker compose exec -T app php artisan db:seed --class=LiefengTeamSeeder --force`。此命令设置猎风品牌和主题，并创建团队作者、三个分类、四篇文章、服务咨询表和 AI 品牌诊断申请表；再次执行不会复制文章或表单，但会刷新品牌设置。
5. 打开 `.env` 中的 `APP_URL` 查看网站，在其后加 `/geo_admin` 登录后台。初始用户名取自 `GEOFLOW_ADMIN_USERNAME`，密码取自 `GEOFLOW_ADMIN_PASSWORD`。

已有猎风站点只需增加诊断申请表时，运行 `docker compose exec -T app php artisan db:seed --class=LiefengDiagnosticFormSeeder --force`，不会刷新站点设置。

## 团队日常使用

- 在后台“内容管理”编辑猎风文章；首页“研究笔记”读取已发布且 slug 以 `liefeng-` 开头的文章。
- 在“网站设置”维护站点名称、描述和主题；在“表单与线索”查看服务咨询和 AI 品牌诊断申请。
- 在“AI 配置器”中由各部署管理员配置所需模型和密钥。仓库不包含模型凭据。
- 团队微信二维码准备好后，将图片命名为 `team-admin-qr.png`，放到 `public/assets/liefeng/`。前台联系区与后台联系弹窗会自动显示它；没有图片时显示待上传提示。

## 仓库协作

任何人都可以克隆和拉取公开仓库。需要向仓库推送代码的成员仍须由仓库所有者授予写入权限；成员在自己的分支提交，经过代码检查再合并。勿提交 `.env`、数据库目录、个人二维码或咨询记录。

底层项目遵循仓库中的 [AGPL-3.0 许可证](LICENSE)。保留许可证与上游版权信息；如将修改后的服务提供给外部用户，还需按许可证处理对应源码的提供方式。
