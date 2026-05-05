<?php
namespace App;
use App\User;
use Database\Models\ProductModel;

//Use Database\Models; 
require 'vendor/autoload.php';

$user = new User;
echo $user->getName();
echo "\n";

$product = new ProductModel;
echo $product->getId();

echo "\n";
?>