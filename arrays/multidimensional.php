<?php
$tbl=[
    [1,2,3,4],
    [11,22,33,44],
    [111,222,333,444]
];

foreach($tbl as $row){
    foreach($row as $ele){
        $val=sprintf("%5d",$ele);
        echo $val;
    }
    echo "<br>";
}
?>