<?php
require_once 'db.php';

$missing_events = [
    [
        'title' => 'World Wetlands Day Group Photo',
        'description' => 'Group photograph of participants during 2026 World Wetlands Day public lecture.',
        'image_url' => 'images/gallery-group.jpg',
        'event_date' => '2026-02-02'
    ],
    [
        'title' => 'World Migratory Bird Day Webinar',
        'description' => 'Webinar | World Migratory Bird Day - Theme: Shared Spaces: Creating Bird-Friendly Cities and Communities (Saturday, 9th May 2026).',
        'image_url' => 'images/gallery-wmbd.jpg',
        'event_date' => '2026-05-09'
    ],
    [
        'title' => 'TETFUND NRF Proposed Project',
        'description' => 'TETFUND NRF Proposed Project: Impacts of Climate Change on the Biodiversity and Socio-Economy of Hadejia-Nguru Wetlands.',
        'image_url' => 'images/gallery-tetfund.png',
        'event_date' => '2026-01-01'
    ],
    [
        'title' => 'International Day for Biodiversity Webinar',
        'description' => 'International Day for BIODIVERSITY Webinar - Topic: The Story of Nigeria\'s Megafauna (Friday, 22nd May 2026).',
        'image_url' => 'images/gallery-biodiversity.jpg',
        'event_date' => '2026-05-22'
    ],
    [
        'title' => 'World Bee Day Webinar',
        'description' => 'World Bee Day Webinar - Topic: Moving Away from a Traditional Honey-only Mindset to Modern Beekeeping (Saturday, 23rd May 2026).',
        'image_url' => 'images/gallery-beeday-webinar.jpg',
        'event_date' => '2026-05-23'
    ]
];

$stmt = $pdo->prepare("INSERT INTO events (title, description, image_url, event_date) VALUES (?, ?, ?, ?)");

foreach ($missing_events as $event) {
    // Check if it already exists to avoid duplicates
    $check = $pdo->prepare("SELECT id FROM events WHERE title = ?");
    $check->execute([$event['title']]);
    if ($check->rowCount() == 0) {
        $stmt->execute([
            $event['title'],
            $event['description'],
            $event['image_url'],
            $event['event_date']
        ]);
        echo "Inserted: " . $event['title'] . "\n";
    } else {
        echo "Already exists: " . $event['title'] . "\n";
    }
}
?>
