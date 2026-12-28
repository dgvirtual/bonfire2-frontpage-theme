<?php
// The term page has $term as a Bonfire\Content\Term, so only use it as the
// search box value when it is a string (the search page's term).
$value = isset($searchTerm) ? (string) $searchTerm : (is_string($term ?? null) ? $term : '');
?>
<form action="<?= site_url('search') ?>" method="get" class="d-flex" role="search">
    <input type="search" name="q" class="form-control form-control-sm me-2" value="<?= esc($value, 'attr') ?>" placeholder="Search content" aria-label="Search content">
    <button class="btn btn-sm btn-primary" type="submit">Search</button>
</form>
