<?php
for ($i = 1; $i <= 5; $i++) {
  echo $i * 2 . '<br>';
}

$count = 0;

while ($count <= 19) {
  $count += 1;
  echo $count . '<br>';
}

$count = 0;

while ($count <= 100) {
  $count++;
  if ($count % 3 === 0) {
    continue; 
  }
  echo $count . '<br>';
  if ($count === 19) {
    break;
  }
}

$num = 0;

do {
  echo 'num = ' . $num . '<br>';
  $num++;
} while ($num <= 2);

$num = 1;
while ($num <= 50) {
  if ($num % 3 === 0 && $num % 5 === 0) {
    echo 'FizzBuzz<br>';
  } elseif ($num % 3 === 0) {
    echo 'Fizz<br>';
  } elseif ($num % 5 === 0) {
    echo 'Buzz<br>';
  } else {
    echo $num . '<br>';
  }
  $num++;
}

$row = 1;
while ($row <= 5) {
  $col = 1;
  while ($col <= 5) {
    echo '●';
    $col++;
  }
  echo '<br>';
  $row++;
}