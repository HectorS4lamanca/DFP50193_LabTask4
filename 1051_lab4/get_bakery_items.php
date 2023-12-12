<?php

$directory = 'bakery/';


if (!is_dir($directory)) {
    echo json_encode(array('error' => 'Directory not found'));
    exit;
}


$items = array_diff(scandir($directory), array('..', '.'));


if (empty($items)) {
    echo json_encode(array('error' => 'No bakery items found'));
    exit;
}


$itemData = array();
foreach ($items as $item) {
    $filename = $directory . $item;
    $content = file_get_contents($filename);

    preg_match('/Name: (.+)\nType: (.+)\nPrice: (.+)/', $content, $matches);

    $itemData[] = array(
        'id' => pathinfo($filename, PATHINFO_FILENAME),
        'name' => $matches[1],
        'type' => $matches[2],
        'price' => floatval($matches[3]),
    );
}

echo json_encode($itemData);
?>
