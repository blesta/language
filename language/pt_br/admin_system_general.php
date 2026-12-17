<?php
/**
 * Admin System General
 *
 * @package blesta
 * @subpackage blesta.language.pt_br
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminSystemGeneral.!error.cache_dir'] = 'O diretório de cache deve ser um diretório gravável existente.';
$lang['AdminSystemGeneral.!error.cache_dir_marker'] = 'A alteração do diretório do cache não pode ser aplicada porque o arquivo de marcador em config/cache.dir.php não pode ser gravado ou removido. Conceda permissão de gravação no diretório config (e no arquivo de marcador, se ele existir) e tente novamente.';
$lang['AdminSystemGeneral.!error.dir_not_canonical'] = 'Os diretórios web “upload”, “temp”, “log”, “cache” e “root” devem ser caminhos absolutos e não devem conter segmentos “.” ou “..”.';
$lang['AdminSystemGeneral.!error.geoip_mbstring_required'] = 'A extensão mbstring é necessária para esse recurso.';
$lang['AdminSystemGeneral.!error.log_dir'] = 'O diretório de logs deve estar fora da raiz de documentos do servidor web e do diretório de instalação do Blesta.';
$lang['AdminSystemGeneral.!error.root_web_dir'] = 'O diretório raiz da web deve ser a raiz de documentos do servidor web que contém esta instalação.';
$lang['AdminSystemGeneral.!error.root_web_dir_contains_dirs'] = 'Os diretórios “upload”, “temp” e “log” devem estar fora do diretório raiz da web.';
$lang['AdminSystemGeneral.!error.temp_dir'] = 'O diretório temporário deve estar fora da raiz de documentos do servidor web e do diretório de instalação do Blesta.';
$lang['AdminSystemGeneral.!error.upload_dir'] = 'O diretório de upload deve existir e estar fora da raiz de documentos do servidor web e do diretório de instalação do Blesta.';
$lang['AdminSystemGeneral.!notice.text_open_basedir_description'] = 'PHP open_basedir está ativado. O acesso a arquivos é restrito a: %1$s. Os diretórios fora desses caminhos não podem ser acessados.';
$lang['AdminSystemGeneral.!paymenttypes.is_lang'] = 'Marque essa caixa somente se você tiver adicionado uma definição de idioma para esse tipo de pagamento no arquivo de idioma personalizado.';
$lang['AdminSystemGeneral.!paymenttypes.type'] = 'Quando definido como débito, as transações que usam esse tipo de pagamento são consideradas baseadas em renda, enquanto o crédito não é baseado em renda.';
$lang['AdminSystemGeneral.!success.addtype_created'] = 'O tipo de pagamento "%1$s" foi criado com sucesso!';
$lang['AdminSystemGeneral.!success.basic_updated'] = 'As configurações do Basic Setup foram atualizadas com sucesso!';
$lang['AdminSystemGeneral.!success.deletetype_deleted'] = 'O tipo de pagamento "%1$s" foi excluído com sucesso!';
$lang['AdminSystemGeneral.!success.edittype_updated'] = 'O tipo de pagamento "%1$s" foi atualizado com sucesso!';
$lang['AdminSystemGeneral.!success.geoip_updated'] = 'As configurações de GeoIP foram atualizadas com sucesso!';
$lang['AdminSystemGeneral.!success.license_updated'] = 'Sua chave de licença foi atualizada com sucesso!';
$lang['AdminSystemGeneral.!success.maintenance_updated'] = 'As configurações de manutenção foram atualizadas com sucesso!';
$lang['AdminSystemGeneral.!tooltip.behind_proxy'] = 'Quando marcada, a Blesta presumirá que está atrás de um proxy e determinará os endereços IP a partir de um cabeçalho x-forwarded-for fornecido pelo proxy. Você só deve marcar essa configuração se o cabeçalho x-forwarded-for for confiável.';
$lang['AdminSystemGeneral.!tooltip.cache_dir'] = 'Esse valor representa o caminho completo do servidor para onde o Blesta deve gravar os arquivos em cache. Esse diretório deve poder ser gravado pelo usuário da Web e pelo usuário do cron do servidor. Por segurança, esse caminho deve estar localizado fora da raiz da Web; se precisar estar dentro da raiz da Web, a Blesta gravará um arquivo .htaccess como mitigação parcial, mas as configurações de servidor que ignoram o .htaccess (como o Nginx) não oferecem essa proteção.';
$lang['AdminSystemGeneral.!tooltip.license_key'] = 'Esta é sua chave de licença Blesta. Se você receber uma nova chave de licença, insira-a aqui.';
$lang['AdminSystemGeneral.!tooltip.log_days'] = 'A Política de rotação define o período de tempo para reter a maioria dos dados de registro da empresa. O arquivo de configuração do sistema pode definir definições adicionais de retenção de registros.';
$lang['AdminSystemGeneral.!tooltip.log_dir'] = 'Esse valor representa o caminho completo do servidor para onde o Blesta deve gravar os arquivos de registro. Esse diretório deve poder ser gravado pelo usuário da Web e pelo usuário do cron do servidor.';
$lang['AdminSystemGeneral.!tooltip.maintenance_mode'] = 'Quando estiver no modo de manutenção, somente os usuários da equipe poderão usar o sistema. Todos os outros usuários serão direcionados para a página de login e verão o motivo da manutenção.';
$lang['AdminSystemGeneral.!tooltip.maintenance_reason'] = 'Esse motivo de manutenção será exibido para usuários não funcionários que acessam o sistema quando o modo de manutenção está ativado.';
$lang['AdminSystemGeneral.!tooltip.root_web_dir'] = 'Esse valor representa o caminho completo do servidor para o diretório raiz do documento do servidor da Web (por exemplo, /home/user/public_html/). Esse não é necessariamente o caminho para o diretório em que o Blesta está instalado.';
$lang['AdminSystemGeneral.!tooltip.temp_dir'] = 'Esse valor representa o caminho completo do servidor para onde o Blesta deve gravar arquivos temporários. Esse diretório deve poder ser gravado pelo usuário da Web e pelo usuário do cron do servidor.';
$lang['AdminSystemGeneral.!tooltip.uploads_dir'] = 'Esse valor representa o caminho completo do servidor para onde o Blesta deve gravar os arquivos carregados. Esse diretório deve poder ser gravado pelo usuário da Web e pelo usuário do cron do servidor.';
$lang['AdminSystemGeneral.addtype.boxtitle_addtype'] = 'Criar tipo de pagamento';
$lang['AdminSystemGeneral.addtype.field_is_lang'] = 'Definição do idioma de uso';
$lang['AdminSystemGeneral.addtype.field_name'] = 'Nome';
$lang['AdminSystemGeneral.addtype.field_type'] = 'Tipo';
$lang['AdminSystemGeneral.addtype.field_typesubmit'] = 'Criar tipo de pagamento';
$lang['AdminSystemGeneral.addtype.page_title'] = 'Configurações > Sistema > Geral > Criar tipo de pagamento';
$lang['AdminSystemGeneral.basic.boxtitle_basic'] = 'Configuração básica';
$lang['AdminSystemGeneral.basic.field.basicsubmit'] = 'Atualizar configurações';
$lang['AdminSystemGeneral.basic.field.behind_proxy'] = 'Minha instalação está atrás de um proxy ou balanceador de carga';
$lang['AdminSystemGeneral.basic.field.cache_dir'] = 'Diretório de cache';
$lang['AdminSystemGeneral.basic.field.log_days'] = 'Política de rotação';
$lang['AdminSystemGeneral.basic.field.log_dir'] = 'Diretório de registros';
$lang['AdminSystemGeneral.basic.field.root_web_dir'] = 'Diretório raiz da Web';
$lang['AdminSystemGeneral.basic.field.temp_dir'] = 'Diretório Temp';
$lang['AdminSystemGeneral.basic.field.uploads_dir'] = 'Diretório de Uploads';
$lang['AdminSystemGeneral.basic.page_title'] = 'Configurações > Sistema > Geral > Configuração básica';
$lang['AdminSystemGeneral.basic.text_day'] = 'Dia';
$lang['AdminSystemGeneral.basic.text_days'] = 'Dias';
$lang['AdminSystemGeneral.basic.text_docroot'] = 'Esperando "%1$s"';
$lang['AdminSystemGeneral.basic.text_no_log'] = 'Nunca gire o registro';
$lang['AdminSystemGeneral.basic.text_unwritable'] = 'Não gravável';
$lang['AdminSystemGeneral.basic.text_writable'] = 'Pode ser escrito';
$lang['AdminSystemGeneral.edittype.boxtitle_edittype'] = 'Editar tipo de pagamento';
$lang['AdminSystemGeneral.edittype.field_is_lang'] = 'Definição do idioma de uso';
$lang['AdminSystemGeneral.edittype.field_name'] = 'Nome';
$lang['AdminSystemGeneral.edittype.field_type'] = 'Tipo';
$lang['AdminSystemGeneral.edittype.field_typesubmit'] = 'Atualizar tipo de pagamento';
$lang['AdminSystemGeneral.edittype.page_title'] = 'Configurações > Sistema > Geral > Editar tipo de pagamento';
$lang['AdminSystemGeneral.geoip.boxtitle_geoip'] = 'GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoip_enabled'] = 'Ativar GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoipsubmit'] = 'Atualizar configurações';
$lang['AdminSystemGeneral.geoip.page_title'] = 'Configurações > Sistema > Geral > Configurações de GeoIP';
$lang['AdminSystemGeneral.geoip.text_database_exists'] = '%1$s existe.';
$lang['AdminSystemGeneral.geoip.text_database_not_exists'] = '%1$s não existe.';
$lang['AdminSystemGeneral.geoip.text_geolite'] = 'O GeoIP requer o banco de dados binário GeoLite City, que pode ser baixado de sua conta em <a target="_blank" href="%1$s">%1$s</a>. O arquivo deve ser descompactado e carregado em:';
$lang['AdminSystemGeneral.geoip.text_geolite_step_1'] = 'Registre-se para obter uma conta MaxMind';
$lang['AdminSystemGeneral.geoip.text_geolite_step_2'] = 'Use o e-mail de boas-vindas para definir sua senha';
$lang['AdminSystemGeneral.geoip.text_geolite_step_3'] = 'Faça login em sua conta';
$lang['AdminSystemGeneral.geoip.text_geolite_step_4'] = 'Em "GeoIP2 / GeoLite2 > Download Files", faça o download do arquivo binário GeoLite2-City';
$lang['AdminSystemGeneral.geoip.text_geolite_step_5'] = 'Carregue esse arquivo em sua instalação do Blesta no caminho indicado abaixo';
$lang['AdminSystemGeneral.geoip.text_setup'] = 'O GeoIP pode ser ativado aqui, fornecendo a funcionalidade de serviços de localização GeoIP à Blesta. Essa ativação permitirá que determinados recursos aproveitem os serviços de localização.';
$lang['AdminSystemGeneral.license.boxtitle_license'] = 'Chave de licença';
$lang['AdminSystemGeneral.license.field.license_key'] = 'Chave de licença';
$lang['AdminSystemGeneral.license.field.licensesubmit'] = 'Atualizar configurações';
$lang['AdminSystemGeneral.license.page_title'] = 'Configurações > Sistema > Geral > Chave de licença';
$lang['AdminSystemGeneral.maintenance.boxtitle_maintenance'] = 'Manutenção';
$lang['AdminSystemGeneral.maintenance.field.maintenance_mode'] = 'Ativar o modo de manutenção';
$lang['AdminSystemGeneral.maintenance.field.maintenance_reason'] = 'Motivo da manutenção';
$lang['AdminSystemGeneral.maintenance.field.maintenancesubmit'] = 'Atualizar configurações';
$lang['AdminSystemGeneral.maintenance.page_title'] = 'Configurações > Sistema > Geral > Manutenção';
$lang['AdminSystemGeneral.paymenttypes.boxtitle_types'] = 'Tipos de pagamento';
$lang['AdminSystemGeneral.paymenttypes.categorylink_addtype'] = 'Criar tipo de pagamento';
$lang['AdminSystemGeneral.paymenttypes.heading_is_lang'] = 'Usos Definição de linguagem';
$lang['AdminSystemGeneral.paymenttypes.heading_name'] = 'Nome';
$lang['AdminSystemGeneral.paymenttypes.heading_options'] = 'Ações';
$lang['AdminSystemGeneral.paymenttypes.heading_type'] = 'Tipo';
$lang['AdminSystemGeneral.paymenttypes.modal_delete'] = 'A exclusão desse tipo de pagamento fará com que todas as transações que usam esse tipo de pagamento sejam definidas como "outras". Tem certeza de que deseja excluir esse tipo de pagamento?';
$lang['AdminSystemGeneral.paymenttypes.no_results'] = 'Não há tipos de pagamento.';
$lang['AdminSystemGeneral.paymenttypes.option_delete'] = 'Excluir';
$lang['AdminSystemGeneral.paymenttypes.option_edit'] = 'Editar';
$lang['AdminSystemGeneral.paymenttypes.page_title'] = 'Configurações > Sistema > Geral > Tipos de pagamento';
$lang['AdminSystemGeneral.paymenttypes.text_no'] = 'Não';
$lang['AdminSystemGeneral.paymenttypes.text_yes'] = 'Sim';

