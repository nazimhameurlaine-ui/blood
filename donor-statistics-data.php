<?php
$donors = [];
$usingSampleData = false;

try {
    include __DIR__ . "/conn.php";
    $result = mysqli_query($conn, "SELECT nationality, tabac FROM blooddonor");
    if ($result === false) {
        error_log("Unable to load donor statistics: " . mysqli_error($conn));
    } else {
        while ($donor = mysqli_fetch_assoc($result)) {
            $donors[] = $donor;
        }
    }
} catch (mysqli_sql_exception $error) {
    error_log("Unable to load donor statistics: " . $error->getMessage());
}

if (count($donors) === 0) {
    $donors = require __DIR__ . "/sample-donors.php";
    $usingSampleData = true;
}

$tabacCounts = ["Yes" => 0, "No" => 0, "Not recorded" => 0];
$nationalityCounts = [];
foreach ($donors as $donor) {
    $tabac = ucfirst(strtolower(trim((string) ($donor["tabac"] ?? ""))));
    if (!isset($tabacCounts[$tabac])) {
        $tabac = "Not recorded";
    }
    $tabacCounts[$tabac]++;

    $nationality = trim((string) ($donor["nationality"] ?? ""));
    $nationality = $nationality !== "" ? $nationality : "Not recorded";
    $nationalityCounts[$nationality] = ($nationalityCounts[$nationality] ?? 0) + 1;
}

ksort($nationalityCounts);

return [
    "usingSampleData" => $usingSampleData,
    "totalDonors" => count($donors),
    "tabacCounts" => $tabacCounts,
    "nationalityCounts" => $nationalityCounts,
];
