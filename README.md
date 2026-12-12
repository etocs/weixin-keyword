# weixin-keyword
练手写的，微信公众号的关键词管理，微信自带的要填的东西一大堆，感觉有点麻烦。

## 部署前配置

使用 PHP 7.4+、HTTPS、mysqli、SimpleXML 及支持事务的 MySQL 表。通过服务器的进程环境设置 `DB_HOST`、`DB_USER`、`DB_PASSWORD`、`DB_NAME`，不要把凭据或 .env 文件放到网站目录。生产环境关闭 display_errors。

公众号明文回调需要 `WX_TOKEN`；轮换期间可短期增加 `WX_NEW_TOKEN`，结束后移除旧值。加密模式另需 `WX_APPID`、`WX_ENCODING_AESKEY` 以及部署环境提供的官方 `WXBizMsgCrypt` 类，本仓库不包含该 SDK。历史版本中出现过的任何实际凭据都应在对应服务中更换，代码改动不会令旧凭据失效。

注册新用户会授予管理权限。默认关闭；仅在隔离的初始化环境中临时设置 `ALLOW_ADMIN_REGISTRATION=1`，完成后关闭。升级后重新登录并刷新旧管理页。

后台支持导入 UTF-8 的 .txt / .csv（不含表头，最多 500 KB），例如：

```csv
营业时间,"周一,周三"
地址,请查看菜单
```

导入后显示成功和跳过条数。空行、空字段、无效 UTF-8 以及数据库唯一索引冲突将跳过。离线解析测试：`php tests/import.php`。
