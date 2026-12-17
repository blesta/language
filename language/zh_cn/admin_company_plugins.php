<?php
/**
 * Admin Company Plugins
 *
 * @package blesta
 * @subpackage blesta.language.zh_cn
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminCompanyPlugins.!error.setting_controller_invalid'] = '该插件不存在指定的设置控制器。';
$lang['AdminCompanyPlugins.!success.actions_updated'] = '操作设置已成功更新。';
$lang['AdminCompanyPlugins.!success.automation_updated'] = '自动化设置已成功更新。';
$lang['AdminCompanyPlugins.!success.disabled'] = '插件已成功禁用。';
$lang['AdminCompanyPlugins.!success.enabled'] = '插件已成功启用。';
$lang['AdminCompanyPlugins.!success.events_updated'] = '事件设置已成功更新。';
$lang['AdminCompanyPlugins.!success.installed'] = '插件已成功安装。它可能为各种资源注册了 ACL 权限。您可能需要授予员工组访问这些资源的权限。';
$lang['AdminCompanyPlugins.!success.uninstalled'] = '插件已成功卸载。';
$lang['AdminCompanyPlugins.!success.upgraded'] = '插件已成功升级。';
$lang['AdminCompanyPlugins.!tab.available'] = '可用';
$lang['AdminCompanyPlugins.!tab.installed'] = '已安装';
$lang['AdminCompanyPlugins.available.boxtitle_plugins'] = '插件';
$lang['AdminCompanyPlugins.available.btn_install'] = '安装';
$lang['AdminCompanyPlugins.available.page_title'] = '设置 > 公司 > 插件 > 可用';
$lang['AdminCompanyPlugins.available.text_author'] = '作者：';
$lang['AdminCompanyPlugins.available.text_none'] = '没有可用的插件。';
$lang['AdminCompanyPlugins.available.text_version'] = '(ver %1$s)';
$lang['AdminCompanyPlugins.installed.boxtitle_plugin'] = '插件';
$lang['AdminCompanyPlugins.installed.btn_disable'] = '禁用';
$lang['AdminCompanyPlugins.installed.btn_enable'] = '启用';
$lang['AdminCompanyPlugins.installed.btn_manage'] = '管理';
$lang['AdminCompanyPlugins.installed.btn_settings'] = '设置';
$lang['AdminCompanyPlugins.installed.btn_uninstall'] = '卸载';
$lang['AdminCompanyPlugins.installed.btn_upgrade'] = '升级';
$lang['AdminCompanyPlugins.installed.confirm_disable'] = '真的要禁用这个插件吗？';
$lang['AdminCompanyPlugins.installed.confirm_enable'] = '真的要启用这个插件吗？';
$lang['AdminCompanyPlugins.installed.confirm_uninstall'] = '真的要卸载这个插件吗？';
$lang['AdminCompanyPlugins.installed.page_title'] = '设置 > 公司 > 插件 > 已安装';
$lang['AdminCompanyPlugins.installed.text_author'] = '作者：';
$lang['AdminCompanyPlugins.installed.text_none'] = '没有安装插件。';
$lang['AdminCompanyPlugins.installed.text_version'] = '(ver %1$s)';
$lang['AdminCompanyPlugins.settings.actions_description'] = '操作定义了在管理界面和客户端界面中代表插件显示的内容，如导航链接或小工具。';
$lang['AdminCompanyPlugins.settings.actions_heading_secondary'] = '辅助选项';
$lang['AdminCompanyPlugins.settings.actions_heading_sub'] = '子选项';
$lang['AdminCompanyPlugins.settings.actions_no_results'] = '此插件未设置任何操作。';
$lang['AdminCompanyPlugins.settings.actions_uri'] = 'URI: %1$s';
$lang['AdminCompanyPlugins.settings.automation_description'] = '该插件注册了以下自动化任务，以便在 cron 运行时执行某些操作。';
$lang['AdminCompanyPlugins.settings.automation_no_results'] = '该插件没有设置自动化任务。';
$lang['AdminCompanyPlugins.settings.event.appcontroller.preaction'] = '页面加载时触发该事件。';
$lang['AdminCompanyPlugins.settings.event.appcontroller.structure'] = '如果页面加载不是通过 AJAX 进行的，则会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.calendarevents.add'] = '创建日历事件时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.calendarevents.delete'] = '删除日历事件时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.calendarevents.edit'] = '日历事件更新时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.clientgroups.add'] = '创建客户组时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.clientgroups.delete'] = '删除客户组时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.clientgroups.edit'] = '更新客户组时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.clients.add'] = '添加客户端时触发该事件。';
$lang['AdminCompanyPlugins.settings.event.clients.addnote'] = '创建客户备注时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.clients.create'] = '创建客户端时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.clients.delete'] = '删除客户端时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.clients.deletenote'] = '删除客户备注时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.clients.edit'] = '客户端更新时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.clients.editnote'] = '更新客户备注时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.clientsearch.getresults'] = '当客户在客户门户中进行搜索时，会触发此事件。';
$lang['AdminCompanyPlugins.settings.event.companies.add'] = '创建公司时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.companies.delete'] = '删除公司时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.companies.edit'] = '公司更新时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.contacts.add'] = '创建客户联系人时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.contacts.delete'] = '删除客户联系人时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.contacts.edit'] = '更新客户联系人时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.emails.send'] = '发送电子邮件模板时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.emails.sendcustom'] = '发送自定义电子邮件时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.gatewaymanager.add'] = '安装网关时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.gatewaymanager.delete'] = '卸载网关时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.gatewaymanager.edit'] = '网关更新时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.invoices.add'] = '创建发票时触发该事件。';
$lang['AdminCompanyPlugins.settings.event.invoices.edit'] = '更新发票时触发该事件。';
$lang['AdminCompanyPlugins.settings.event.invoices.setclosed'] = '发票关闭时触发该事件。';
$lang['AdminCompanyPlugins.settings.event.modulemanager.add'] = '安装模块时触发该事件。';
$lang['AdminCompanyPlugins.settings.event.modulemanager.delete'] = '卸载模块时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.navigation.getsearchoptions'] = '为工作人员显示搜索选项时触发该事件。';
$lang['AdminCompanyPlugins.settings.event.packages.add'] = '创建软件包时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.packages.delete'] = '删除软件包时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.packages.edit'] = '软件包更新时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.report.clientdata'] = '生成客户数据可移植性报告时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.services.add'] = '创建服务时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.services.cancel'] = '服务取消或计划取消时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.services.edit'] = '服务更新时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.services.suspend'] = '服务暂停时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.services.unsuspend'] = '服务取消暂停时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.staff.add'] = '创建工作人员时触发该事件。';
$lang['AdminCompanyPlugins.settings.event.staff.edit'] = '工作人员更新时触发该事件。';
$lang['AdminCompanyPlugins.settings.event.transactions.add'] = '创建事务时触发该事件。';
$lang['AdminCompanyPlugins.settings.event.transactions.edit'] = '事务更新时触发该事件。';
$lang['AdminCompanyPlugins.settings.event.users.delete'] = '删除用户时会触发该事件。';
$lang['AdminCompanyPlugins.settings.event.users.login'] = '用户登录时触发该事件。';
$lang['AdminCompanyPlugins.settings.event.users.logout'] = '用户注销时触发该事件。';
$lang['AdminCompanyPlugins.settings.events_description'] = '该插件会监听以下事件，并在事件发生时执行某些操作。';
$lang['AdminCompanyPlugins.settings.events_no_results'] = '此插件未设置任何事件。';
$lang['AdminCompanyPlugins.settings.field_enabled'] = '已启用';
$lang['AdminCompanyPlugins.settings.field_submit'] = '更新设置';
$lang['AdminCompanyPlugins.settings.page_title'] = '%1$s 设置';
$lang['AdminCompanyPlugins.settings.tab_actions'] = '行动';
$lang['AdminCompanyPlugins.settings.tab_automation'] = '自动化';
$lang['AdminCompanyPlugins.settings.tab_events'] = '活动';
$lang['AdminCompanyPlugins.text_filter_no_results'] = '未找到匹配插件。';
$lang['AdminCompanyPlugins.text_filter_placeholder'] = '过滤插件...';

