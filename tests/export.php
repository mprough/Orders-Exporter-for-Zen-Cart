<?php
$releaseVersion = require __DIR__ . '/release.php';
define('IS_ADMIN_FLAG',true);
define('PLUGIN_ORDERS_EXPORTER_VERSION',$releaseVersion);
foreach (['TABLE_ORDERS','TABLE_ORDERS_STATUS','TABLE_ORDERS_PRODUCTS','TABLE_ORDERS_PRODUCTS_ATTRIBUTES'] as $name) define($name,$name);
$root=dirname(__DIR__).'/files/zc_plugins/OrdersExporter/v' . $releaseVersion . '/admin';
$pages=[];
function zen_page_key_exists($key){return isset($GLOBALS['pages'][$key]);}
function zen_register_admin_page($key,...$args){$GLOBALS['pages'][$key]=$args;}
require $root.'/includes/functions/extra_functions/orders_exporter_menu.php';
class base {}
require $root.'/includes/classes/observers/auto.orders_exporter_admin.php';
define('BOX_TOOLS_ORDERS_EXPORTER', 'Export translated');
new zcObserverOrdersExporterAdmin();
if (BOX_TOOLS_ORDERS_EXPORTER !== 'Export translated' || BOX_CONFIGURATION_ORDERS_EXPORTER !== 'Orders Exporter') throw new Exception('Menu translation or fallback lost');
if (($pages['ordersExporter'][3]??'')!=='tools') throw new Exception('Missing Tools entry');
$db=new class {
    public bool $EOF=false;
    public array $fields=['exporter_product_id'=>1,'exporter_attribute_id'=>0,'v_orders_id'=>42,'v_products_model'=>'=sample','v_products_name'=>"Red\tDuck\n"];
    public function Execute($sql){
        if (str_contains($sql,'AS last_id')) return (object)['fields'=>['last_id'=>1]];
        return $this;
    }
    public function MoveNext(){$this->EOF=true;}
};
$_GET['export']=$argv[1];
$tmp=sys_get_temp_dir().'/oe-'.bin2hex(random_bytes(6));
mkdir($tmp.'/includes',0700,true);
file_put_contents($tmp.'/includes/application_top.php','<?php');
chdir($tmp);
require $root.'/orders_exporter.php';
