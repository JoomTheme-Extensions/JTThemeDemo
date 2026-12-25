<?php
namespace Joomla\CMS\MVC\Model {
 class ListModel {
    public $sort;
    function getState($key,$default=null){return $key==='filter.sort'?$this->sort:$default;}
    function getDatabase(){return $this;}
    function quoteName($s){return $s;}
    function quote($s){return "'".$s."'";}
    function setQuery($q,$offset,$limit){return $q;}
 }
}
namespace {
 define('_JEXEC',1);
 require 'site/src/Service/CatalogOrder.php';
 require 'site/src/Model/CatalogModel.php';
 require 'site/src/Model/PreviewModel.php';
 class Probe extends JoomTheme\Component\JtDemoManager\Site\Model\PreviewModel {
    protected function getSearchQuery(){return new class {
        public $order=[], $where='1';
        function order($s){$this->order[]=$s;return $this;}
        function clear($s){$this->order=[];return $this;}
        function where($s){$this->where=$s;return $this;}
        function loadObject(){return 'SELECT id FROM demos a WHERE '.$this->where.' ORDER BY '.implode(',',$this->order);}
    };}
    function listing(){return $this->getListQuery()->loadObject();}
 }
 $probe=new Probe;
 $items=json_decode(stream_get_contents(STDIN));
 foreach(['latest','manual','popular'] as $mode){
    $probe->sort=$mode;
    $out[$mode]['list']=$probe->listing();
    foreach($items as $item){$out[$mode][$item->id]=[$probe->getAdjacent($item,true),$probe->getAdjacent($item)];}
 }
}
namespace { echo json_encode($out); }
