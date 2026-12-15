<?php
/**
 * Legacy URL, kept so old links and bookmarks keep working.
 * The page is now generated from the database: see browse.php.
 */
header('Location: ../browse.php?board=UNIVERSITY', true, 302);
exit;
