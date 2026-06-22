package com.nextgenshield.ops.service;

import org.springframework.stereotype.Service;

import java.util.Map;

/**
 * Future home for real report generation logic.
 * - Query data using Spring Data JPA repositories (add later)
 * - Use OpenPDF to build professional daily summary PDFs
 * - Embed attached images
 * - Save to shared/reports folder
 */
@Service
public class ReportService {

    public Map<String, Object> generateDailyOccurrencePdf(Long logId) {
        // TODO: implement
        // 1. Load daily_occurrence_logs + attachments + site info
        // 2. Create com.lowagie.text.Document PDF
        // 3. Return path or byte[]
        return Map.of("status", "not_implemented", "logId", logId);
    }
}
