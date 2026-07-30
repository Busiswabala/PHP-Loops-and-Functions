<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP Loops and Functions</title>
</head>
<body>
  <h1>Exercise 4 - Functions and Loops </h1>
  <h3>Answered by <b>BUSISWA BALA</b></h3>
  <?php 
  //Display numners from 1 to 10
   echo "<b>Display numners from 1 to 10</b> <br>";
    for ($i = 0; $i <= 10; $i ++) {
      echo "i is equal to " . $i . ".<br>";
    }

    //Displays each car name in a new line
    echo "<b>Displays each car name in a new line</b> <br>";
    $carNames = ['Jaguar F-Type', 'Supra', 'Porsche 911'];
    for ($car = 0; $car < count($carNames); $car++) {
      echo "Car: " . $carNames[$car] . ".<br>";
    }


   
      

    //carNames foreach loop
     echo "<b>Foreach loop for carNames</b><br>";
     foreach ($carNames as $carName) {
      echo $carName . "<br>";
     }

   //While loop that displays from 0 to 5
   echo "<b>While loop that displays from 0 to 5</b> <br>";
   $numbers = 0;
   while ($numbers <= 5) {
    echo "X is equal to: " . $numbers . "<br>";
    $numbers += 1; 
   }

   //do-while loop 
   echo "<b>Do-while loop</b> <br>";
   $Y = 6;
   do {
    echo "Y is equal to: " . $Y . "<br>";
   }while ($Y <= 5);// The code execute once , then the loops terminates because the condition is false;

   //printMyName function
   echo "<b>PrintMyName function</b> <br>";
   function printMyName ($MyName) {
    echo "Let's print the name: " . $MyName . "<br>";
   }
   printMyName("Miss B");

   //Multiply function
   echo "<b>Multiply function </b><br>";
   function multiply($a,$b) {
    return $a * $b;
   } 
   echo multiply(5,2);

   // arrayLooper function
   echo "<b>ArrayLooper Function</b><br>";
   function arrayLooper($fruits) {
    foreach ($fruits as $fruit) {
      echo "Fruit: " . $fruit . "<br>";
    }

   }
   $fruits = array('Apples','Orange', 'Mango','Banana');
   echo arrayLooper($fruits);
   






  ?>
  
</body>
</html>