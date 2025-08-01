<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
    $target_dir="uploads/";
    $target_file=$target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadok=1;
    $fileType=strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

    //CHECK ALREADY EXIST
    if(file_exists($target_file)){
        echo "sorry file already exist";
        $uploadok=0;
    }
    if($_FILES["fileToUpload"]["size"]>5000000){
        echo "sorry your is too large";
        $uploadok=0;
    }
    if(!in_array($fileType,['jpj','png','jpeg','gif'])){
        echo "sorry only these file formats are allowed";
        $uploadok=0;
    }
    if($uploadok==0){
        echo "<br> sorry upload ok zero";
    }
    else{
        //try to upload 
        if(move_uploaded_file($_FILES["fileToUpload"]["tmp_name"],$target_file)){
            echo "the file". htmlspecialchars(basename($_FILES["fileToUpload"]["name"]))."
            has been uploaded";
        }
        else{
            echo "sorry there was an error uploading your file123";
        }
    }

}
else{
    echo "invalid request method";
}
?>