<?php
// Input checks shared by the add and edit pages
// Returns an error message, or an empty string if the input is valid
function validate_item($sku, $name, $qty, $price) {
    if ($sku === "" || strlen($sku) > 30) return "SKU must be 1 to 30 characters.";
    if ($name === "" || strlen($name) > 100) return "Name must be 1 to 100 characters.";
    if (filter_var($qty, FILTER_VALIDATE_INT, array("options" => array("min_range" => 0))) === false)
        return "Quantity must be a whole number, 0 or more.";
    if (!is_numeric($price) || $price < 0 || $price > 99999999.99)
        return "Price must be a number from 0 to 99999999.99.";
    return "";
}
?>
