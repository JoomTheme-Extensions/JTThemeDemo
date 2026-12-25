<?php
namespace Joomla\CMS\Language {
 class Text {
  public static $keys;
  public static function _($key){return self::$keys[$key]??$key;}
  public static function sprintf($key,$val){return sprintf(self::_($key),$val);}
  public static function plural($key,$val){return (string)$val;}
 }
}
namespace Joomla\CMS\HTML { class HTMLHelper {public static function _($key){return '';}} }
namespace Joomla\CMS\Uri { class Uri {public static function root(){return 'https://site.test/';}} }
namespace Joomla\CMS\Router { class Route {const TLS_IGNORE=0; public static function _($s){return htmlspecialchars($s);}} }
namespace Joomla\CMS {
 class Factory {
 public static function getApplication(){return new self;}
 function getMenu(){return $this;}
 function getActive(){return null;}
 function getInput(){return $this;}
 function getInt($k,$d=0){return $d;}
 function getCmd($k,$d=''){return $k==='sort'?'manual':$d;}
 function getString($k,$d=''){return $d;}
 function get($k,$d=null){return $k==='result_count' ? (getenv('JT_COUNT') ?: $d) : $d;}
 }
}
namespace {
 define('_JEXEC',1);
 require 'site/src/Service/CatalogOrder.php';
 require 'site/src/Service/CatalogLink.php';
 require 'administrator/src/Service/LocalImage.php';
 require 'administrator/src/Service/Gallery.php';
 require 'site/src/Service/PreviewImage.php';
 require 'administrator/src/Service/DemoUrl.php';
 require 'administrator/src/Service/PreviewPolicy.php';
 class Fixture {
 public $startStatic=false; public $columns=3,$item,$params,$pagination,$previous=null,$next=null,$categoryCounts=[],$categories=[],$items=[],$categoryId=0,$search='',$sort='manual',$imageMode=false,$previewImage='demo.png',$demoUrl='https://demo.test/',$sandbox='allow-scripts allow-forms';
 function escape($s){return htmlspecialchars($s);}
 function render($name){
 $this->search=(string)getenv('JT_SEARCH');
 $this->categoryId=(int)getenv('JT_CATEGORY');
 $this->params=new Joomla\CMS\Factory;
 $this->pagination=new class {public $total=1; function getPagesLinks(){return '';}};
 $this->item=(object)['id'=>1,'title'=>'Example Demo','alias'=>'example','details_url'=>'','buy_url'=>'https://shop.test/'];
 $this->startStatic=(bool)getenv("JT_STATIC"); $this->item->price_badge="free"; $this->items=[$this->item]; $this->item->thumbnail=''; $this->item->demo_url=$this->demoUrl; $this->item->description='Demo description';
 require "site/tmpl/$name/default.php";
 }
 }
 Joomla\CMS\Language\Text::$keys=parse_ini_file('site/language/'.$argv[1].'/com_jtdemomanager.ini',false,INI_SCANNER_RAW);
 (new Fixture)->render($argv[2]);
}
