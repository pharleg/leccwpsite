<?php
/**
 * Import the Wix->Woo 301 map into Rank Math's Redirections module.
 * Run: wp eval-file redirect_deploy.php --csv=/tmp/lecc-phase5/rankmath-import.csv
 *
 * Ensures the rank_math_redirections table exists (Rank Math schema), then inserts
 * each CSV row as an exact-match 301. Idempotent: skips a row whose source pattern
 * already exists.  CSV columns: sources,url_to,header_code,status
 */
global $wpdb;
$table = $wpdb->prefix . 'rank_math_redirections';

// CSV path from --csv= arg, else default.
$csv = '/tmp/lecc-phase5/rankmath-import.csv';
foreach ($args as $a) { if (strpos($a, '--csv=') === 0) $csv = substr($a, 6); }
if (!file_exists($csv)) { WP_CLI::error("CSV not found: $csv"); }

// Create table if missing (Rank Math redirections schema).
$exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $table));
if ($exists !== $table) {
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    $charset = $wpdb->get_charset_collate();
    dbDelta("CREATE TABLE {$table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        sources text NOT NULL,
        url_to text NOT NULL,
        header_code smallint(4) unsigned NOT NULL DEFAULT 301,
        hits bigint(20) unsigned NOT NULL DEFAULT 0,
        status varchar(25) NOT NULL DEFAULT 'active',
        created datetime,
        updated datetime,
        last_accessed datetime,
        PRIMARY KEY (id),
        KEY status (status)
    ) {$charset};");
    WP_CLI::log("created table {$table}");
}

// Existing source patterns (to dedupe).
$have = array();
foreach ($wpdb->get_col("SELECT sources FROM {$table}") as $s) {
    $arr = maybe_unserialize($s);
    if (is_array($arr)) foreach ($arr as $src) if (!empty($src['pattern'])) $have[$src['pattern']] = true;
}

$now = current_time('mysql');
$added = 0; $skipped = 0;
$fh = fopen($csv, 'r');
$header = fgetcsv($fh); // sources,url_to,header_code,status
while (($row = fgetcsv($fh)) !== false) {
    if (count($row) < 2) continue;
    list($src, $dest) = array($row[0], $row[1]);
    $code = isset($row[2]) ? intval($row[2]) : 301;
    $status = isset($row[3]) && $row[3] ? $row[3] : 'active';
    $pattern = ltrim($src, '/');           // Rank Math stores source without leading slash
    if (isset($have[$pattern])) { $skipped++; continue; }
    $sources = maybe_serialize(array(array('pattern' => $pattern, 'comparison' => 'exact', 'ignore' => '')));
    $wpdb->insert($table, array(
        'sources'    => $sources,
        'url_to'     => $dest,
        'header_code'=> $code,
        'status'     => $status,
        'created'    => $now,
        'updated'    => $now,
    ));
    $have[$pattern] = true;
    $added++;
}
fclose($fh);
WP_CLI::success("redirects imported: {$added} added, {$skipped} skipped (already present)");
