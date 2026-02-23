<?php
#-------------------
#  edwin,2024 - 2025
#  copy right edwin francis,
#  edwin@ja.ac.ug
#------------------
class Sch {
	#----------------------
	# return a list of classes
	#----------------
public static function Classes($P=NULL){
	 $d2        =          array();
	 $and       = !empty ($P['status'])?"and `status` = '{$P['status']}'":"";
	 $and       = !empty ($P['id'])?"and `id` = '{$P['id']}'":"";
	 if (!$rows =  U::RS("select * from `classes` where 1 $and"))return false;
	 for ($i=0; $i<count($rows); $i++){
		 $rows[$i]['_name_']  =  $rows[$i]['name'].' '.$rows[$i]['section'];
		 if (!empty($P['d2']))
			 $d2[$rows[$i]['id']] = $rows[$i]['_name_'];
		 
	 }return !empty($P['col'])?$rows[0][$P['col']]:(!empty($P['d2'])?$d2:$rows);
   }
}
	

?>