<?php
/*
| Publications list: "needs attention" checks, suggestion badges and the suggestion bar.
| The same checks feed the filter, the badges and the counts, so they always agree.
*/

const PUB_CHECKS = [
    'nolink'  => "(url IS NULL OR url = '')",
    'noyear'  => 'year IS NULL',
    'novenue' => "(venue IS NULL OR venue = '')",
    'dup'     => 'LOWER(TRIM(title)) IN (SELECT t FROM (SELECT LOWER(TRIM(title)) AS t FROM publications GROUP BY t HAVING COUNT(*) > 1) d)',
];

/** Lower-cased titles that appear more than once. */
function pub_duplicate_titles(): array {
    static $set = null;
    return $set ??= array_flip(db()->query('SELECT LOWER(TRIM(title)) FROM publications GROUP BY LOWER(TRIM(title)) HAVING COUNT(*) > 1')->fetchAll(PDO::FETCH_COLUMN));
}

/** Badges under a publication's title: [[css class, text, tooltip], ...] */
function pub_badges(array $r): array {
    $out = [];
    if ((string)($r['year'] ?? '') === '')  $out[] = ['pill-amber', 'No year', 'Without a year it is listed last on the website.'];
    if (trim((string)($r['venue'] ?? '')) === '') $out[] = ['pill-amber', 'No journal', 'Add the journal or conference name.'];
    if (trim((string)($r['url'] ?? '')) === '')   $out[] = ['pill-amber', 'No link', 'Add a DOI or publisher link so visitors can open it.'];
    if (isset(pub_duplicate_titles()[mb_strtolower(trim((string)$r['title']))])) $out[] = ['pill-red', 'Possible duplicate', 'Another publication has the same title. Keep one and delete or hide the other.'];
    return $out;
}

/** Bar above the list: what to tidy up, each with a one-click filter. */
function pub_suggestions(): void {
    $labels = ['dup' => ['possible duplicates', 'possible duplicate'], 'noyear' => ['have no year', 'has no year'], 'novenue' => ['have no journal', 'has no journal'], 'nolink' => ['have no link', 'has no link']];
    $chips = [];
    foreach ($labels as $key => [$many, $one]) {
        $n = (int)db()->query('SELECT COUNT(*) FROM publications WHERE ' . PUB_CHECKS[$key])->fetchColumn();
        if ($n > 0) $chips[] = '<a class="suggest-chip" href="' . h(admin_url('publications.php', ['x_check' => $key])) . '">' . $n . ' ' . ($n === 1 ? $one : $many) . '</a>';
    }
    if (!$chips) return;
    echo '<div class="suggest"><span class="suggest-title">' . icon('info') . 'Worth tidying up</span>' . implode('', $chips) . '</div>';
}
