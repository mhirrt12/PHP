<?php


$grade=170;
if($grade<=100 && $grade>=0){
  if($grade>=90&& $grade<=100 ){
    echo "you are A+<br>";
}else if($grade>=85){
    echo "you are A<br>";
}else if($grade>=80){
    echo "you are A-<br>";
}else if($grade>=75){
    echo "you are B+<br>";
}else if($grade>=70){
    echo "you are B<br>";
}else if($grade>=65){
    echo "you are B-<br>";
}else if($grade>=60){
    echo "you are C+<br>";
}else if($grade>=55){
    echo "you are C<br>";
}else{
    echo "you are F<br>";
}  
}else{
    echo "pls enter correct grade b/n 0 and 100<br>";
}

$number = 7; 
$count = 0;
for ($i = 1; $i <= $number; $i++) {
    if ($number % $i == 0) {
        $count++;
    }
}

if ($count == 2) {
    echo "It's a prime number";
} else {
    echo "It's not a prime number";
}


$num1=[13,5,7,2];
$sum=0;
foreach($num1 as $num){
    $sum+=$num;
 
} echo "$sum <br>";


$numbers = array(12, 45, 7, 89, 23, 56, 3, 99);

$min = $numbers[0];
$max = $numbers[0];

foreach ($numbers as $num) {
    if ($num < $min) {
        $min = $num;
    }
    
    if ($num > $max) {
        $max = $num;
    }
}

echo "Minimum number: " . $min . "<br>";
echo "Maximum number: " . $max;


$name = "John Doe";
$age = 22;
$email = "john@example.com";

echo "Hello, my name is " . $name . ".<br>";
echo "I am " . $age . " years old.<br>";
echo "My email address is " . $email . ".";

$number = 2;

do {
    echo $number . " ";
    $number = $number * 2;
} while ($number < 30);

$students = [
    [
        "name" => "Kebede",
        "scores" => [70, 80, 90]
    ],
    [
        "name" => "Abel",
        "scores" => [50, 60, 55]
    ],
    [
        "name" => "Sara",
        "scores" => [90, 85, 88]
    ]
];

foreach ($students as $student) {
    $name = $student["name"];
    $scores = $student["scores"];
 
    $total = 0;
    foreach ($scores as $score) {
        $total += $score;
    }

    $average = $total / count($scores);
    if ($average >= 60) {
        $status = "Pass";
    } else {
        $status = "Fail";
    }
    echo "Student: " . $name . "<br>";
    echo "Average Score: " . $average . "<br>";
    echo "Result: " . $status . "<br><br>";
}
?>