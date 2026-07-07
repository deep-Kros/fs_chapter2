<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

<?php
    /*DFP40443:FULL STACK WEB DEVELOPMENT
    ACTIVITY:MY FIRST PHP SCRIPT
    */

    $nama="MUHAMMAD ADEEB ASHRAF BIN MOHD ASRI";

    //THIS LINE PRINTS A MASSEGE TO THE BROWSER
    echo "Hello World!";

    #You can also include HTML tags inside echo
    echo "<h1>Welcome to PHP Programming</h1>";
    echo "<hr><h3>Nama Saya $nama,panggil sahaja DEEP</h3>";
    echo "<br><br>";

    echo "<hr><h3>Double Qoute vs Single Qoute</h3>";

    $institusi= "Politeknik Kuala Terengganu";

    echo "Institusi : $institusi";
    echo "<br>";
    echo 'Institusi : $institusi';
    
?>

<?php
    echo "<hr><h3>Constant</h3>";

    //Defining constant
    define ("SITE_URL","https://pkt.mypolycc.edu.my");

    //using constant
    echo 'Thank you for visiting -' . SITE_URL;
    echo "<br>"
?>

<?php
    echo "<hr><h3>Constant vs Everybody</h3>";

    //1.Defining a Constant (Fixed value)
    define("TAX_RATE",0.06); // 6% Sales Tax

    //2.Declaring Variables (Can change)
    $itemName = "Laptop";
    $price = 2500;

    $itemName = "Mouse";
    $price = 10;

    //3.Calculation
    $totalTax = $price * TAX_RATE;
    $totalPrice = $price + $totalTax;

    //4.Output
    echo "Item:" . $itemName . "<br>";
    echo "Base Price : RM " . $price . "<br>";
    echo "Total with Tax:" . $totalPrice;
    
?>