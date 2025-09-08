<?php
//igual 
$a= 10;
$b= 10;
if  ($a == $b);
echo "los valores son iguales";
?>

<?php
//identico
$a= 10;
$b= "10";
if ($a === $b);
echo "los valores son identicos"; 
?>

<?php
//diferente 
$a =10;
$b= 8;
if ($a != $b);
echo "los valores son diferentes";
?>

p<?php
//no identicos
$a= 10;
$b= "10";
if ($a !== $b);
echo "los valores no son identicos";
?>