<?php
/**
 * Admin System General
 *
 * @package blesta
 * @subpackage blesta.language.pt_pt
 * @copyright Copyright (c) 2026, Phillips Data, Inc.
 * @license http://www.blesta.com/license/ The Blesta License Agreement
 * @link http://www.blesta.com/ Blesta
 */

$lang['AdminSystemGeneral.!error.cache_dir'] = 'O diretório de cache deve ser um diretório existente que possa ser escrito.';
$lang['AdminSystemGeneral.!error.cache_dir_marker'] = 'A alteração do diretório de cache não pode ser aplicada porque o arquivo de marcador em config/cache.dir.php não pode ser escrito ou removido. Conceda permissão de escrita no diretório config (e no arquivo de marcador, se ele existir) e tente novamente.';
$lang['AdminSystemGeneral.!error.dir_not_canonical'] = 'Os diretórios web «upload», «temp», «log», «cache» e «root» devem ser caminhos absolutos e não podem conter segmentos «.» ou «..».';
$lang['AdminSystemGeneral.!error.geoip_mbstring_required'] = 'A extensão mbstring é necessária para esta funcionalidade.';
$lang['AdminSystemGeneral.!error.log_dir'] = 'O diretório de registos deve estar fora da raiz de documentos do servidor Web e do diretório de instalação do Blesta.';
$lang['AdminSystemGeneral.!error.root_web_dir'] = 'O diretório raiz da Web deve ser a raiz de documentos do servidor Web que contém esta instalação.';
$lang['AdminSystemGeneral.!error.root_web_dir_contains_dirs'] = 'Os diretórios «upload», «temp» e «log» têm de estar fora do diretório raiz da web.';
$lang['AdminSystemGeneral.!error.temp_dir'] = 'O diretório temporário deve estar fora da raiz de documentos do servidor web e do diretório de instalação do Blesta.';
$lang['AdminSystemGeneral.!error.upload_dir'] = 'O diretório de upload tem de existir e estar fora da raiz de documentos do servidor web e do diretório de instalação do Blesta.';
$lang['AdminSystemGeneral.!notice.text_open_basedir_description'] = 'PHP open_basedir está ativado. O acesso aos ficheiros é restrito a: %1$s. Diretórios fora desses caminhos não podem ser acessados.';
$lang['AdminSystemGeneral.!paymenttypes.is_lang'] = 'Marque esta caixa apenas se tiver adicionado uma definição de idioma para este tipo de pagamento no ficheiro de idioma personalizado.';
$lang['AdminSystemGeneral.!paymenttypes.type'] = 'Quando definido como débito, as transacções que utilizam este tipo de pagamento são consideradas baseadas no rendimento, enquanto o crédito não é baseado no rendimento.';
$lang['AdminSystemGeneral.!success.addtype_created'] = 'O tipo de pagamento "%1$s" foi criado com sucesso!';
$lang['AdminSystemGeneral.!success.basic_updated'] = 'As definições da Configuração básica foram actualizadas com êxito!';
$lang['AdminSystemGeneral.!success.deletetype_deleted'] = 'O tipo de pagamento "%1$s" foi eliminado com sucesso!';
$lang['AdminSystemGeneral.!success.edittype_updated'] = 'O tipo de pagamento "%1$s" foi atualizado com sucesso!';
$lang['AdminSystemGeneral.!success.geoip_updated'] = 'As definições GeoIP foram actualizadas com sucesso!';
$lang['AdminSystemGeneral.!success.license_updated'] = 'A sua chave de licença foi actualizada com sucesso!';
$lang['AdminSystemGeneral.!success.maintenance_updated'] = 'As definições de manutenção foram actualizadas com êxito!';
$lang['AdminSystemGeneral.!tooltip.behind_proxy'] = 'Quando marcada, Blesta assumirá que está por trás de um proxy e determinará os endereços IP a partir de um cabeçalho x-forwarded-for fornecido pelo proxy. Esta configuração só deve ser marcada se o cabeçalho x-forwarded-for for confiável.';
$lang['AdminSystemGeneral.!tooltip.cache_dir'] = 'Este valor representa o caminho completo do servidor para onde o Blesta deve escrever os ficheiros em cache. Este diretório deve poder ser escrito pelo usuário web e pelo usuário cron do servidor. Por segurança, este caminho deve estar localizado fora da raiz da web; se tiver que estar dentro da raiz da web, Blesta escreverá um arquivo .htaccess como uma mitigação parcial, mas as configurações de servidor que ignoram .htaccess (como Nginx) não fornecem tal proteção.';
$lang['AdminSystemGeneral.!tooltip.license_key'] = 'Esta é a sua chave de licença Blesta. Se receber uma nova chave de licença, introduza-a aqui.';
$lang['AdminSystemGeneral.!tooltip.log_days'] = 'A Política de rotação define o período de tempo para reter a maioria dos dados de registo da empresa. O ficheiro de configuração do sistema pode definir definições adicionais de retenção de registos.';
$lang['AdminSystemGeneral.!tooltip.log_dir'] = 'Este valor representa o caminho completo do servidor para onde o Blesta deve escrever os ficheiros de registo. Este diretório deve poder ser escrito pelo utilizador web e pelo utilizador cron do servidor.';
$lang['AdminSystemGeneral.!tooltip.maintenance_mode'] = 'Quando em modo de manutenção, apenas os utilizadores do pessoal podem utilizar o sistema. Todos os outros utilizadores serão encaminhados para a página de início de sessão e ser-lhes-á mostrado o motivo da manutenção.';
$lang['AdminSystemGeneral.!tooltip.maintenance_reason'] = 'Este motivo de manutenção será apresentado aos utilizadores não pertencentes ao pessoal que acedem ao sistema quando o modo de manutenção está ativado.';
$lang['AdminSystemGeneral.!tooltip.root_web_dir'] = 'Este valor representa o caminho completo do servidor para o diretório raiz do documento do servidor Web (por exemplo, /home/user/public_html/). Este não é necessariamente o caminho para o diretório em que o Blesta está instalado.';
$lang['AdminSystemGeneral.!tooltip.temp_dir'] = 'Este valor representa o caminho completo do servidor para onde o Blesta deve escrever ficheiros temporários. Este diretório deve poder ser escrito pelo utilizador web e pelo utilizador cron do servidor.';
$lang['AdminSystemGeneral.!tooltip.uploads_dir'] = 'Este valor representa o caminho completo do servidor para onde Blesta deve escrever os ficheiros carregados. Este diretório deve poder ser escrito pelo utilizador web e pelo utilizador cron do servidor.';
$lang['AdminSystemGeneral.addtype.boxtitle_addtype'] = 'Criar tipo de pagamento';
$lang['AdminSystemGeneral.addtype.field_is_lang'] = 'Definição da língua de utilização';
$lang['AdminSystemGeneral.addtype.field_name'] = 'Nome';
$lang['AdminSystemGeneral.addtype.field_type'] = 'Tipo';
$lang['AdminSystemGeneral.addtype.field_typesubmit'] = 'Criar tipo de pagamento';
$lang['AdminSystemGeneral.addtype.page_title'] = 'Definições &gt; Sistema &gt; Geral &gt; Criar tipo de pagamento';
$lang['AdminSystemGeneral.basic.boxtitle_basic'] = 'Configuração básica';
$lang['AdminSystemGeneral.basic.field.basicsubmit'] = 'Atualizar definições';
$lang['AdminSystemGeneral.basic.field.behind_proxy'] = 'A minha instalação está atrás de um proxy ou de um balanceador de carga';
$lang['AdminSystemGeneral.basic.field.cache_dir'] = 'Diretório de cache';
$lang['AdminSystemGeneral.basic.field.log_days'] = 'Política de rotação';
$lang['AdminSystemGeneral.basic.field.log_dir'] = 'Diretório de registos';
$lang['AdminSystemGeneral.basic.field.root_web_dir'] = 'Diretório Web de raiz';
$lang['AdminSystemGeneral.basic.field.temp_dir'] = 'Diretório Temp';
$lang['AdminSystemGeneral.basic.field.uploads_dir'] = 'Diretório de carregamentos';
$lang['AdminSystemGeneral.basic.page_title'] = 'Definições &gt; Sistema &gt; Geral &gt; Configuração básica';
$lang['AdminSystemGeneral.basic.text_day'] = 'Dia';
$lang['AdminSystemGeneral.basic.text_days'] = 'Dias';
$lang['AdminSystemGeneral.basic.text_docroot'] = 'À espera "%1$s"';
$lang['AdminSystemGeneral.basic.text_no_log'] = 'Nunca rodar o registo';
$lang['AdminSystemGeneral.basic.text_unwritable'] = 'Não escrevível';
$lang['AdminSystemGeneral.basic.text_writable'] = 'Escrita';
$lang['AdminSystemGeneral.edittype.boxtitle_edittype'] = 'Editar tipo de pagamento';
$lang['AdminSystemGeneral.edittype.field_is_lang'] = 'Definição da língua de utilização';
$lang['AdminSystemGeneral.edittype.field_name'] = 'Nome';
$lang['AdminSystemGeneral.edittype.field_type'] = 'Tipo';
$lang['AdminSystemGeneral.edittype.field_typesubmit'] = 'Atualizar o tipo de pagamento';
$lang['AdminSystemGeneral.edittype.page_title'] = 'Definições &gt; Sistema &gt; Geral &gt; Editar tipo de pagamento';
$lang['AdminSystemGeneral.geoip.boxtitle_geoip'] = 'GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoip_enabled'] = 'Ativar GeoIP';
$lang['AdminSystemGeneral.geoip.field_geoipsubmit'] = 'Atualizar definições';
$lang['AdminSystemGeneral.geoip.page_title'] = 'Definições &gt; Sistema &gt; Geral &gt; Definições GeoIP';
$lang['AdminSystemGeneral.geoip.text_database_exists'] = '%1$s existe.';
$lang['AdminSystemGeneral.geoip.text_database_not_exists'] = '%1$s não existe.';
$lang['AdminSystemGeneral.geoip.text_geolite'] = 'O GeoIP requer a base de dados binária GeoLite City, que pode ser descarregada da sua conta em <a target="_blank" href="%1$s">%1$s</a>. O ficheiro deve ser descompactado e carregado para:';
$lang['AdminSystemGeneral.geoip.text_geolite_step_1'] = 'Inscrever-se para uma conta MaxMind';
$lang['AdminSystemGeneral.geoip.text_geolite_step_2'] = 'Utilize o e-mail de boas-vindas para definir a sua palavra-passe';
$lang['AdminSystemGeneral.geoip.text_geolite_step_3'] = 'Iniciar sessão na sua conta';
$lang['AdminSystemGeneral.geoip.text_geolite_step_4'] = 'Em "GeoIP2 / GeoLite2 &gt; Download Files" descarregue o ficheiro binário GeoLite2-City';
$lang['AdminSystemGeneral.geoip.text_geolite_step_5'] = 'Carregue esse ficheiro para a sua instalação Blesta no caminho indicado abaixo';
$lang['AdminSystemGeneral.geoip.text_setup'] = 'O GeoIP pode ser ativado aqui, dando à Blesta a funcionalidade de serviços de localização GeoIP. A ativação desta funcionalidade permitirá que certas funções tirem partido dos serviços de localização.';
$lang['AdminSystemGeneral.license.boxtitle_license'] = 'Chave de licença';
$lang['AdminSystemGeneral.license.field.license_key'] = 'Chave de licença';
$lang['AdminSystemGeneral.license.field.licensesubmit'] = 'Atualizar definições';
$lang['AdminSystemGeneral.license.page_title'] = 'Definições &gt; Sistema &gt; Geral &gt; Chave de licença';
$lang['AdminSystemGeneral.maintenance.boxtitle_maintenance'] = 'Manutenção';
$lang['AdminSystemGeneral.maintenance.field.maintenance_mode'] = 'Ativar o modo de manutenção';
$lang['AdminSystemGeneral.maintenance.field.maintenance_reason'] = 'Motivo da manutenção';
$lang['AdminSystemGeneral.maintenance.field.maintenancesubmit'] = 'Atualizar definições';
$lang['AdminSystemGeneral.maintenance.page_title'] = 'Definições &gt; Sistema &gt; Geral &gt; Manutenção';
$lang['AdminSystemGeneral.paymenttypes.boxtitle_types'] = 'Tipos de pagamento';
$lang['AdminSystemGeneral.paymenttypes.categorylink_addtype'] = 'Criar tipo de pagamento';
$lang['AdminSystemGeneral.paymenttypes.heading_is_lang'] = 'Usos Definição da língua';
$lang['AdminSystemGeneral.paymenttypes.heading_name'] = 'Nome';
$lang['AdminSystemGeneral.paymenttypes.heading_options'] = 'Acções';
$lang['AdminSystemGeneral.paymenttypes.heading_type'] = 'Tipo';
$lang['AdminSystemGeneral.paymenttypes.modal_delete'] = 'A eliminação deste tipo de pagamento fará com que todas as transacções que utilizam este tipo de pagamento sejam definidas como "outro". Tem a certeza de que pretende eliminar este tipo de pagamento?';
$lang['AdminSystemGeneral.paymenttypes.no_results'] = 'Não existem tipos de pagamento.';
$lang['AdminSystemGeneral.paymenttypes.option_delete'] = 'Eliminar';
$lang['AdminSystemGeneral.paymenttypes.option_edit'] = 'Editar';
$lang['AdminSystemGeneral.paymenttypes.page_title'] = 'Definições &gt; Sistema &gt; Geral &gt; Tipos de pagamento';
$lang['AdminSystemGeneral.paymenttypes.text_no'] = 'Não';
$lang['AdminSystemGeneral.paymenttypes.text_yes'] = 'Sim';

