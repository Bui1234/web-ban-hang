<div class="table_category">
<?php
    if(isset($_GET['action'] )  && isset( $_GET['query']))
    {
         $action = $_GET['action'];
         $query = $_GET['query'];
    }
    else
    {
        $action= " ";
    }
   $routes = [
    "productcatalogmanagement" => [
        "add" => ["productcatalogmanagement/add.php", "productcatalogmanagement/list.php"],
        "update" => ["productcatalogmanagement/update.php"]
    ],
    "productmanagement" => [
        "add" => ["productmanagement/add.php"],
        "update" => ["productmanagement/update.php"],
        "view" => [ "productmanagement/list.php"]
    ],
    "detailedimagemanagement" => [
        "add" => ["detailedimagemanagement/add.php", "detailedimagemanagement/list.php"],
        "update" => ["detailedimagemanagement/update.php"],
        // "view" => [ "detailedimagemanagement/list.php"]
    ],
    "promotionalimages"=>[
           "add" => ["promotionalimages/add.php", "promotionalimages/list.php"],
         "update" => ["promotionalimages/update.php"],
    ],
    "logomanagement"=>[
           "add" => ["logomanagement/add.php", "logomanagement/list.php"],
         "update" => ["logomanagement/update.php"],
    ],
    "acountcustomer"=>[
    "add" => ["acountcustomer/add.php"],
     "view" => [ "acountcustomer/list.php"],
     "orderhistory" =>["acountcustomer/listorder.php"]
    ]
];

if (isset($routes[$action][$query])) {
    foreach ($routes[$action][$query] as $file) {
        require_once($file);
    }
}
?>
</div>