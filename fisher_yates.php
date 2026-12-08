<?php

function fisherYatesShuffle($array)
{
    $count = count($array);

    for ($i = $count - 1; $i > 0; $i--) {

        $j = random_int(0, $i);

        $temp = $array[$i];
        $array[$i] = $array[$j];
        $array[$j] = $temp;
    }

    return $array;
}

?>