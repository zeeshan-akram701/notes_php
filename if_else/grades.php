<?php
$grade=79.49;

if($grade>=89.5 && $grade<=100){
    echo "Grade A";
}
else if($grade>=79.5 && $grade<89.5){
    echo "grade b";

}
else if($grade>=69.5 && $grade<=79.5){
    echo "grade c";
}
else if($grade>=59.5 && $grade<69.5){
    echo "grade d";
}
else {
    echo "grade f";
}

?>