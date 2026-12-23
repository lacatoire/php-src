--TEST--
Filtering an array that holds a reference to a typed property
--EXTENSIONS--
filter
--FILE--
<?php
class Product
{
    public int $price = 5;
    public ?string $name = null;
}

$product = new Product();
$data = ['price' => &$product->price];
filter_var($data, FILTER_DEFAULT, FILTER_REQUIRE_ARRAY);
var_dump($product->price);

$data = ['name' => &$product->name];
filter_var($data, FILTER_VALIDATE_INT, FILTER_REQUIRE_ARRAY);
var_dump($product->name);

$product->price = 6;
$data = ['price' => &$product->price];
try {
    filter_var($data, FILTER_CALLBACK, ['flags' => FILTER_REQUIRE_ARRAY, 'options' => fn($value) => 'abc']);
} catch (TypeError $e) {
    echo $e->getMessage(), "\n";
}
var_dump($product->price);
?>
--EXPECT--
int(5)
string(0) ""
Cannot assign string to reference held by property Product::$price of type int
int(6)
