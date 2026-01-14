<?php
function text($number1, $number2)
{
  return $number1 + $number2;
}

$total = text(2, 3);
echo $total;
echo '<br>';

function judge($score1, $score2, $score3)
{
  $total = $score1 + $score2 + $score3;
  if($total > 210) {
    echo '合計点は' . $total . 'なので合格です';
  } else {
    echo '合計点は' . $total . 'なので不合格です';
  }
}

judge(70, 70, 70);
echo '<br>';

function getTriangleArea($bottom, $height)
{
  return $bottom * $height / 2;
}

function getSquareArea($bottom, $height)
{
  return $bottom * $height;
}

function getTrapezoidArea($uBottom, $bBottom, $height)
{
  return ($uBottom + $bBottom) * $height / 2;
}

echo getTriangleArea(2, 2);
echo '<br>';
echo getSquareArea(2, 2);
echo '<br>';
echo getTrapezoidArea(2, 3, 2);