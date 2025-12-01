<?php

function squereerea($base,$height)
{
    return $base*$height;
}
function trianglarea($base,$height)
{
    return $base*$height/2;
}
function trapezoidarea($upperbase,$lowerbase,$height)
{
    return($upperbase+$lowerbase)*$height/2;
}

echo squereerea(10,10) . "<br>";
echo trianglarea(10,10) . "<br>";
echo trapezoidarea(10,10,10);

