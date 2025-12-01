<?php
$people=array(
    "Taro"=>"25歳men",
    "Jiro"=>"20歳men",
    "Hanako"=>"16歳women"
);

foreach($people as $name=>$age){
    print $name.'('.$age.')'.'<br/>';
}
//「歳」は共通なのでforreachの文字列に表記する。そもそも多次元配列ではない。



$people = [
  ['Taro', 25, 'men'],
  ['Jiro', 20, 'men'],
  ['hanako', 16, 'women']
];

foreach ($people as $person) {
  echo $person[0] . '(' . $person[1] . '歳' . $person[2] . ')'. '<br />';
}


