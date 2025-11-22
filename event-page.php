<?php
/*
Template Name: Event Page
*/
?>

<?php
    $events = [
        [
            "event_name" => "Aerobeam Fest",
            "event_date" => "2025-10-15",
            "event_location" => "Semarang",
            "event_price" => 50000
        ],
        [
            "event_name" => "Google DevFest",
            "event_date" => "2025-11-21",
            "event_location" => "Semarang",
            "event_price" => 20000
        ],
        [
            "event_name" => "IMX 2025",
            "event_date" => "2025-03-01",
            "event_location" => "Sam Poo Kong, Semarang",
            "event_price" => 100000
        ],
    ];

function simple_event_count_shortcode() {
    global $events;
    return "Total Events : " . count($events);
}
add_shortcode('simple_event_count', 'simple_event_count_shortcode');

$sort = isset($_GET['sort']) ? $_GET['sort'] : '';

if ($sort === "low") {
    usort($events, fn($a, $b) => $a['event_price'] - $b['event_price']);
} elseif ($sort === "high") {
    usort($events, fn($a, $b) => $b['event_price'] - $a['event_price']);
}

get_header();
?>

<style>
.event-container {
    max-width: 900px;
    margin: 20px auto;
    padding: 10px;
}
.sort-box {
    margin-bottom: 20px;
}
.event-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}
.event-card {
    background: #f8f8ffff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.event-banner {
    background: #148cd7ff;
    height: 125px;
    border-radius: 10px;
}
.event-content {
    padding: 15px;
}
.event-content h3 {
    margin: 0 0 10px;
}
.event-meta {
    font-size: 14px;
    margin-bottom: 5px;
}
</style>

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

    <div class="event-container">

        <h1><?php the_title(); ?></h1>
        <p>View upcoming events here</p>
        <div class="event-count">
            <?php echo do_shortcode('[simple_event_count]'); ?>
        </div>

        <form method="GET" action="<?php echo esc_url( get_permalink() ); ?>" class="sort-box">
            <label for="sort">Sort By Price:</label>
            <select name="sort" id="sort" onchange="this.form.submit()">
                <option value="">Default</option>
                <option value="low" <?php selected($sort, "low"); ?>>Low to High</option>
                <option value="high" <?php selected($sort, "high"); ?>>High to Low</option>
            </select>
        </form>

        <div class="event-grid">
            <?php foreach ($events as $e): ?>
                <div class="event-card">
                    <div class="event-banner"></div>
                    <div class="event-content">
                        <h3><?php echo esc_html($e['event_name']); ?></h3>
                        <div class="event-meta">📅 <?php echo esc_html($e['event_date']); ?></div>
                        <div class="event-meta">📍 <?php echo esc_html($e['event_location']); ?></div>
                        <div class="event-meta">💰 Rp<?php echo number_format($e['event_price']); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>

<?php endwhile; endif; ?>

<?php get_footer(); ?>