<?php
// Chairman-specific dashboard (strategic / company overview)
$user = current_user();
include __DIR__ . '/management.php'; // Reuses the full visibility dashboard
// Chairman sees the same powerful overview. Future: add high-level charts or board-level summaries here.
