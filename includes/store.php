<?php
/**
 * Tiny JSON-file backed store for contact submissions.
 * No database required – works on any PHP host.
 */

require_once __DIR__ . '/config.php';

/** Read all submissions (newest first). */
function get_submissions(): array {
    if (!is_file(DATA_FILE)) {
        return [];
    }
    $raw = file_get_contents(DATA_FILE);
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        return [];
    }
    // newest first
    return array_reverse($data);
}

/** Append a submission. Returns true on success. */
function save_submission(array $entry): bool {
    if (!is_dir(DATA_DIR)) {
        @mkdir(DATA_DIR, 0775, true);
    }

    $fp = fopen(DATA_FILE, 'c+');
    if (!$fp) {
        return false;
    }

    $ok = false;
    if (flock($fp, LOCK_EX)) {
        $contents = stream_get_contents($fp);
        $data = json_decode($contents, true);
        if (!is_array($data)) {
            $data = [];
        }
        $data[] = $entry;

        rewind($fp);
        ftruncate($fp, 0);
        fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        fflush($fp);
        flock($fp, LOCK_UN);
        $ok = true;
    }
    fclose($fp);
    return $ok;
}
