package com.nextgenshield.ops.controller;

import org.springframework.web.bind.annotation.*;

import java.util.Map;

/**
 * Placeholder for report generation endpoints.
 * PHP application can call these when user requests PDF / scheduled reports.
 *
 * Example future calls from PHP:
 *   POST http://localhost:8080/api/reports/daily-occurrence
 *   { "logId": 42, "format": "pdf" }
 */
@RestController
@RequestMapping("/api/reports")
public class ReportController {

    @PostMapping("/daily-occurrence")
    public Map<String, Object> generateDailyOccurrenceReport(@RequestBody Map<String, Object> payload) {
        // TODO: Load data from DB via JPA, generate nice PDF using OpenPDF, store file, return link.
        Integer logId = payload != null ? (Integer) payload.get("logId") : null;

        // Stub response for now
        return Map.of(
            "status", "accepted",
            "logId", logId,
            "message", "Report generation queued (stub). Replace with real PDF logic.",
            "downloadUrl", logId != null ? "/reports/daily/" + logId + ".pdf" : null
        );
    }

    @GetMapping("/daily-occurrence/{logId}")
    public Map<String, Object> getReportStatus(@PathVariable Long logId) {
        return Map.of(
            "logId", logId,
            "status", "ready",
            "note", "Implement real PDF generation + file serving in service layer"
        );
    }
}
