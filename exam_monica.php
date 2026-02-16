<?php
$file = "dataset.json";

if (!file_exists($file)) {
    die("File not found.");
}

$data = json_decode(file_get_contents($file), true);

echo "Children with same first name as their father:\n\n";

$found = false;

foreach ($data as $person) {

    // Only consider males with children
    if (($person["gender"] ?? "") === "Male" && isset($person["children"])) {

        $fatherFirst = strtolower(trim($person["first_name"]));

        foreach ($person["children"] as $child) {

            $childFirst = strtolower(explode(" ", trim($child["name"]))[0]);

            if ($fatherFirst === $childFirst) {

                $found = true;

                echo "Father : {$person["first_name"]} {$person["last_name"]}\n";
                echo "Child  : {$child["name"]}\n";
                echo "---------------------------------\n";
            }
        }
    }
}

if (!$found) {
    echo "No matching records found in the full dataset.\n";
}
?>
