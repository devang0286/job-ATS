<?php
// ============================================================
// Shared Helper Functions
// ============================================================

/**
 * Returns an HTML badge span for a given application status.
 * Defined once here to avoid redeclaration errors across pages.
 */
if (!function_exists('status_badge')) {
    function status_badge($s)
    {
        $map = [
            'Applied' => 'badge-applied',
            'Under Review' => 'badge-under-review',
            'Interview' => 'badge-interview',
            'Selected' => 'badge-selected',
            'Rejected' => 'badge-rejected',
        ];
        $cls = $map[$s] ?? 'badge-applied';
        return "<span class='badge $cls'>$s</span>";
    }
}
?>