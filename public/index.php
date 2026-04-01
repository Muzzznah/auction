<?php

use App\Models\Item;

// include bootstrap
require_once(__DIR__ . "/../app/bootstrap.php");

// validate category id
if (isset($_GET['id'])) {
    $validid = pf_validate_number($_GET['id'], "value", CONFIG_URL);
} else {
    $validid = 0;
}

// include header
require_once(__DIR__ . "/../app/Layouts/header.php");

// get items
if ($validid == 0) {
    $items = Item::find("date > NOW()");
} else {
    $items = Item::find("date > NOW() AND cat_id = $validid");
}

echo "<h1>Items available</h1>";
echo "<table cellpadding='5'>";
echo "<tr>
        <th>Image</th>
        <th>Item</th>
        <th>Bids</th>
        <th>Price</th>
        <th>End Date for this Item</th>
      </tr>";

if (!$items) {

    echo "<tr><td colspan=5>No items!</td></tr>";

} else {

    foreach ($items as $item) {

        echo "<tr>";

        // 🔹 LOAD IMAGE (LAZY LOADING)
        $item->getImage();

        // image column
        if (!$item->get('imageObj')) {
            echo "<td>No image</td>";
        } else {
            $img = $item->get('imageObj');
            echo "<td><img src='imgs/" . $img->get('name') . "' width='100'></td>";
        }

        // item name + link
        echo "<td>";
        echo "<a href='itemdetails.php?id={$item->get('id')}'>" . $item->get('name') . "</a>";
        echo "</td>";

        // 🔹 LOAD BIDS (LAZY LOADING)
        echo "<td>";
        $item->getBids();

        if (!$item->get('bidObjs')) {
            echo "0";
        } else {
            echo count($item->get('bidObjs'));
        }
        echo "</td>";

        // price column
        echo "<td>" . CONFIG_CURRENCY;

        if (!count($item->get('bidObjs'))) {
            echo sprintf('%.2f', $item->get('price'));
        } else {
            $itemBids = $item->get('bidObjs');
            $highestBid = array_shift($itemBids);
            echo sprintf('%.2f', $highestBid->get('amount'));
        }

        echo "</td>";

        // end date
        echo "<td>" . date("D jS F Y g.iA", strtotime($item->get('date'))) . "</td>";

        echo "</tr>";
    }
}

echo "</table>";

// include footer
require_once(__DIR__ . "/../app/Layouts/footer.php");