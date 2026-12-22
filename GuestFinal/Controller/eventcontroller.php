<?php
$eventId = isset($_GET["id"]) ? (int) $_GET["id"] : 1;
if ($eventId <= 0) {
    $eventId = 1;
}

// Sample events so the page renders without a database connection
$fallbackEvents = [
    1 => [
        "id" => 1,
        "title" => "Tech & AI Summit",
        "date" => "2026-12-28",
        "venue" => "Auditorium A",
        "category" => "Tech",
        "description" => "Student talks, live demos, and project showcases.",
        "registered" => 42,
        "total_seats" => 100,
        "banner_key" => "tech",
    ],
    2 => [
        "id" => 2,
        "title" => "Inter-Department Sports Day",
        "date" => "2027-01-10",
        "venue" => "Main Ground",
        "category" => "Sports",
        "description" => "Indoor and outdoor matches across departments.",
        "registered" => 65,
        "total_seats" => 120,
        "banner_key" => "sports",
    ],
    3 => [
        "id" => 3,
        "title" => "Cultural Night",
        "date" => "2027-01-18",
        "venue" => "Central Hall",
        "category" => "Cultural",
        "description" => "Music, drama, and traditional performances.",
        "registered" => 80,
        "total_seats" => 150,
        "banner_key" => "cultural",
    ],
];

$eventError = "";
$event = $fallbackEvents[$eventId] ?? [
    "id" => $eventId,
    "title" => "EVENT BANNER",
    "date" => "",
    "venue" => "",
    "category" => "",
    "description" => "",
    "registered" => 0,
    "total_seats" => 0,
    "banner_key" => "tech",
];
?>
