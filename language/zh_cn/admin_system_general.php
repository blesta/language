<?php
/**
 * Admin System General
 *
 * @package blesta
 * @subpackage blesta.language.zh_cn
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminSystemGeneral.!error.cache_dir'] = '缓存目录必须是现有的可写目录。';
$lang['AdminSystemGeneral.!error.cache_dir_marker'] = '由于无法写入或删除 config/cache.dir.php 中的标记文件，因此无法应用缓存目录更改。授予配置目录（以及标记文件（如果存在））的写入权限，然后再试一次。';
$lang['AdminSystemGeneral.!error.dir_not_canonical'] = '上传、临时、日志、缓存和根Web目录必须是绝对路径，且不得包含“.”或“..”段。';
$lang['AdminSystemGeneral.!error.geoip_mbstring_required'] = '此功能需要使用 mbstring 扩展名。';
$lang['AdminSystemGeneral.!error.log_dir'] = '日志目录必须位于 Web 服务器的文档根目录和 Blesta 安装目录之外。';
$lang['AdminSystemGeneral.!error.root_web_dir'] = 'Web 根目录必须是包含此安装的 Web 服务器的文档根目录。';
$lang['AdminSystemGeneral.!error.root_web_dir_contains_dirs'] = '“upload”、“temp”和“log”目录必须位于 Web 根目录之外。';
$lang['AdminSystemGeneral.!error.temp_dir'] = '临时目录必须位于 Web 服务器的文档根目录和 Blesta 安装目录之外。';
$lang['AdminSystemGeneral.!error.upload_dir'] = '上传目录必须存在，且必须位于 Web 服务器的文档根目录和 Blesta 安装目录之外。';
$lang['AdminSystemGeneral.!notice.text_open_basedir_description'] = 'PHP open_basedir 已启用。文件访问仅限于：%1$s.无法访问这些路径之外的目录。';
$lang['AdminSystemGeneral.!paymenttypes.is_lang'] = '只有在自定义语言文件中为该付款类型添加了语言定义时，才选中此复选框。';
$lang['AdminSystemGeneral.!paymenttypes.type'] = '当设置为借记时，使用该支付类型的交易被视为基于收入的交易，而贷记则是非基于收入的交易。';
$lang['AdminSystemGeneral.!success.addtype_created'] = '付款类型"%1$s "已成功创建！';
$lang['AdminSystemGeneral.!success.basic_updated'] = '基本设置设置已成功更新！';
$lang['AdminSystemGeneral.!success.deletetype_deleted'] = '付款类型"%1$s "已成功删除！';
$lang['AdminSystemGeneral.!success.edittype_updated'] = '付款类型"%1$s "已成功更新！';
$lang['AdminSystemGeneral.!success.geoip_updated'] = 'GeoIP 设置已成功更新！';
$lang['AdminSystemGeneral.!success.license_updated'] = '您的许可证密钥已成功更新！';
$lang['AdminSystemGeneral.!success.maintenance_updated'] = '维护设置已成功更新！';
$lang['AdminSystemGeneral.!tooltip.behind_proxy'] = '选中此选项后，Blesta 将假定自己位于代理服务器之后，并根据代理服务器提供的 x-forwarded-for 标头确定 IP 地址。只有当 x-forwarded-for 标头可信时，才应选中此设置。';
$lang['AdminSystemGeneral.!tooltip.cache_dir'] = '该值代表 Blesta 应写入缓存文件的完整服务器路径。服务器的网络用户和 cron 用户必须能写入该目录。为安全起见，该路径应位于网站根目录之外；如果必须位于网站根目录之内，Blesta 会写入 .htaccess 文件作为部分缓存，但忽略 .htaccess 的服务器配置（如 Nginx）不提供此类保护。';
$lang['AdminSystemGeneral.!tooltip.license_key'] = '这是您的 Blesta 许可证密钥。如果您收到新的许可证密钥，请在此处输入。';
$lang['AdminSystemGeneral.!tooltip.log_days'] = '轮换策略设置了保留大部分公司日志数据的时间长度。系统配置文件可设置其他日志保留设置。';
$lang['AdminSystemGeneral.!tooltip.log_dir'] = '该值代表 Blesta 应写入日志文件的完整服务器路径。服务器的 Web 用户和 cron 用户必须能写入该目录。';
$lang['AdminSystemGeneral.!tooltip.maintenance_mode'] = '在维护模式下，只有工作人员用户可以使用系统。所有其他用户将被引导至登录页面，并显示 "维护原因"。';
$lang['AdminSystemGeneral.!tooltip.maintenance_reason'] = '启用维护模式后，访问系统的非工作人员用户将看到此维护原因。';
$lang['AdminSystemGeneral.!tooltip.root_web_dir'] = '该值表示网络服务器文档根目录（如/home/user/public_html/）的完整服务器路径。这不一定是 Blesta 安装目录的路径。';
$lang['AdminSystemGeneral.!tooltip.temp_dir'] = '该值代表 Blesta 应写入临时文件的完整服务器路径。服务器的网络用户和 cron 用户必须能写入该目录。';
$lang['AdminSystemGeneral.!tooltip.uploads_dir'] = '该值代表 Blesta 应写入上传文件的完整服务器路径。服务器的网络用户和 cron 用户必须能写入该目录。';
$lang['AdminSystemGeneral.addtype.boxtitle_addtype'] = '创建付款类型';
$lang['AdminSystemGeneral.addtype.field_is_lang'] = '使用语言定义';
$lang['AdminSystemGeneral.addtype.field_name'] = '名称';
$lang['AdminSystemGeneral.addtype.field_type'] = '类型';
$lang['AdminSystemGeneral.addtype.field_typesubmit'] = '创建付款类型';
$lang['AdminSystemGeneral.addtype.page_title'] = '设置 > 系统 > 常规 > 创建付款类型';
$lang['AdminSystemGeneral.basic.boxtitle_basic'] = '基本设置';
$lang['AdminSystemGeneral.basic.field.basicsubmit'] = '更新设置';
$lang['AdminSystemGeneral.basic.field.behind_proxy'] = '我的系统安装在代理或负载平衡器后面';
$lang['AdminSystemGeneral.basic.field.cache_dir'] = '缓存目录';
$lang['AdminSystemGeneral.basic.field.log_days'] = '轮换政策';
$lang['AdminSystemGeneral.basic.field.log_dir'] = '日志目录';
$lang['AdminSystemGeneral.basic.field.root_web_dir'] = '根目录';
$lang['AdminSystemGeneral.basic.field.temp_dir'] = '临时目录';
$lang['AdminSystemGeneral.basic.field.uploads_dir'] = '上传目录';
$lang['AdminSystemGeneral.basic.page_title'] = '设置 > 系统 > 常规 > 基本设置';
$lang['AdminSystemGeneral.basic.text_day'] = '日';
$lang['AdminSystemGeneral.basic.text_days'] = '天数';
$lang['AdminSystemGeneral.basic.text_docroot'] = '期待"%1$s"';
$lang['AdminSystemGeneral.basic.text_no_log'] = '永不旋转日志';
$lang['AdminSystemGeneral.basic.text_unwritable'] = '不可写';
$lang['AdminSystemGeneral.basic.text_writable'] = '可写';
$lang['AdminSystemGeneral.edittype.boxtitle_edittype'] = '编辑付款类型';
$lang['AdminSystemGeneral.edittype.field_is_lang'] = '使用语言定义';
$lang['AdminSystemGeneral.edittype.field_name'] = '名称';
$lang['AdminSystemGeneral.edittype.field_type'] = '类型';
$lang['AdminSystemGeneral.edittype.field_typesubmit'] = '更新付款类型';
$lang['AdminSystemGeneral.edittype.page_title'] = '设置 > 系统 > 常规 > 编辑付款类型';
$lang['AdminSystemGeneral.geoip.boxtitle_geoip'] = 'GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoip_enabled'] = '启用 GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoipsubmit'] = '更新设置';
$lang['AdminSystemGeneral.geoip.page_title'] = '设置 > 系统 > 常规 > GeoIP 设置';
$lang['AdminSystemGeneral.geoip.text_database_exists'] = '存在 %1$s。';
$lang['AdminSystemGeneral.geoip.text_database_not_exists'] = '%1$s 不存在。';
$lang['AdminSystemGeneral.geoip.text_geolite'] = 'GeoIP 需要 GeoLite 城市二进制数据库，可从您的账户 <a target="_blank" href="%1$s">%1$s</a> 下载。文件应解压缩并上传到';
$lang['AdminSystemGeneral.geoip.text_geolite_step_1'] = '注册 MaxMind 账户';
$lang['AdminSystemGeneral.geoip.text_geolite_step_2'] = '使用欢迎电子邮件设置密码';
$lang['AdminSystemGeneral.geoip.text_geolite_step_3'] = '登录您的账户';
$lang['AdminSystemGeneral.geoip.text_geolite_step_4'] = '在 "GeoIP2 / GeoLite2 > 下载文件 "下下载 GeoLite2-City 二进制文件';
$lang['AdminSystemGeneral.geoip.text_geolite_step_5'] = '将该文件上传到您的 Blesta 安装程序，路径如下';
$lang['AdminSystemGeneral.geoip.text_setup'] = '这里可以启用GeoIP，为Blesta提供GeoIP位置服务功能。启用后，某些功能就能利用位置服务。';
$lang['AdminSystemGeneral.license.boxtitle_license'] = '许可证密钥';
$lang['AdminSystemGeneral.license.field.license_key'] = '许可证密钥';
$lang['AdminSystemGeneral.license.field.licensesubmit'] = '更新设置';
$lang['AdminSystemGeneral.license.page_title'] = '设置 > 系统 > 常规 > 许可证密钥';
$lang['AdminSystemGeneral.maintenance.boxtitle_maintenance'] = '维护';
$lang['AdminSystemGeneral.maintenance.field.maintenance_mode'] = '启用维护模式';
$lang['AdminSystemGeneral.maintenance.field.maintenance_reason'] = '维修原因';
$lang['AdminSystemGeneral.maintenance.field.maintenancesubmit'] = '更新设置';
$lang['AdminSystemGeneral.maintenance.page_title'] = '设置 > 系统 > 常规 > 维护';
$lang['AdminSystemGeneral.paymenttypes.boxtitle_types'] = '付款类型';
$lang['AdminSystemGeneral.paymenttypes.categorylink_addtype'] = '创建付款类型';
$lang['AdminSystemGeneral.paymenttypes.heading_is_lang'] = '用途 语言定义';
$lang['AdminSystemGeneral.paymenttypes.heading_name'] = '名称';
$lang['AdminSystemGeneral.paymenttypes.heading_options'] = '行动';
$lang['AdminSystemGeneral.paymenttypes.heading_type'] = '类型';
$lang['AdminSystemGeneral.paymenttypes.modal_delete'] = '删除此付款类型将导致使用此付款类型的所有交易设置为 "其他"。您确定要删除此付款类型吗？';
$lang['AdminSystemGeneral.paymenttypes.no_results'] = '没有付款类型。';
$lang['AdminSystemGeneral.paymenttypes.option_delete'] = '删除';
$lang['AdminSystemGeneral.paymenttypes.option_edit'] = '编辑';
$lang['AdminSystemGeneral.paymenttypes.page_title'] = '设置 > 系统 > 常规 > 支付类型';
$lang['AdminSystemGeneral.paymenttypes.text_no'] = '没有';
$lang['AdminSystemGeneral.paymenttypes.text_yes'] = '是';

