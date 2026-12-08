<?php

function bacaDocx($filePath) {


if (!class_exists('ZipArchive')) {

die("ZipArchive belum aktif");

}



$zip = new ZipArchive;


$hasil = [
    'text'=>'',
    'images'=>[]
];



if($zip->open($filePath)===true){


$xml=$zip->getFromName(
'word/document.xml'
);



// ubah tag paragraf menjadi enter

$xml=preg_replace(
'/<\/w:p>/',
"\n",
$xml
);


// ubah tab

$xml=preg_replace(
'/<w:tab[^>]*\/>/',
" ",
$xml
);


// ambil isi text word

preg_match_all(
'/<w:t[^>]*>(.*?)<\/w:t>/',
$xml,
$matches
);



$text="";

foreach($matches[1] as $t){

$text .= html_entity_decode($t)." ";

}


// rapikan spasi

$text=preg_replace(
'/[ ]+/',
' ',
$text
);


$text=preg_replace(
'/\s+/',
"\n",
$text
);



$hasil['text']=trim($text);





// =========================
// AMBIL GAMBAR
// =========================


$uploadDir=__DIR__.'/../assets/uploads/import_word/';



if(!is_dir($uploadDir)){

mkdir(
$uploadDir,
0755,
true
);

}




for($i=0;$i<$zip->numFiles;$i++){


$name=$zip->getNameIndex($i);



if(preg_match(
'/word\/media\/(.+\.(png|jpg|jpeg))/i',
$name,
$match
)){


$imageData=$zip->getFromIndex($i);


$ext=pathinfo(
$match[1],
PATHINFO_EXTENSION
);


$newName=
'word_'.time().'_'.$i.'.'.$ext;



file_put_contents(
$uploadDir.$newName,
$imageData
);



$hasil['images'][]=
'import_word/'.$newName;



}


}



$zip->close();



}



return $hasil;


}

?>