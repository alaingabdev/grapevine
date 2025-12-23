<?php
error_reporting(E_ALL); 
ini_set( 'display_errors','1');

echo'####';

function resizedImageHeight($imgWidth, $imgHeight, $desiredImgWidth){

    $quoient = $imgWidth/$imgHeight;
    $height = $desiredImgWidth/$quoient;

    return $height;
}


$image_name = time().'pdf-thumb.jpg';
$im = new Imagick();


$im->readimage('assets/files/1554698748Brownbrothers-DGFlow-Controllers.pdf[0]'); 
$im->setImageFormat('jpeg');
$imgHeight =  $im -> getImageHeight();
$imgWidth = $im -> getImageWidth();
$desiredWidth = 200;


$desiredHeight = resizedImageHeight($imgWidth, $imgHeight, $desiredWidth);

echo"$imgHeight $imgWidth - $desiredHeight ";

$im -> setResolution(300, 300);
$im -> resizeImage($desiredWidth, $desiredHeight,  Imagick::FILTER_POINT, 1);

$im->writeImage($image_name); 
$im->clear(); 
$im->destroy();

echo'<img src="'.$image_name.'" />';
 ?>
 
 