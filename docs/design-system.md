# NextGen Shield Security Ops - Design System

## Overview
This document defines the visual language and component standards for the Security Operations Monitoring System.

## Color Palette

### Light Mode (Default)
| Token          | Value          | Usage                  |
|----------------|----------------|------------------------|
| `--primary`    | #1e40af        | Buttons, links, accents |
| `--primary-dark` | #1e3a8a     | Hover states           |
| `--accent`     | #3b82f6        | Highlights             |
| `--success`    | #15803d        | Positive status        |
| `--warning`    | #b45309        | Medium priority        |
| `--danger`     | #b91c1c        | Incidents, errors      |
| `--dark`       | #0f172a        | Navbar, text           |
| `--light-bg`   | #f8fafc        | Body background        |
| `--text`       | #334155        | Primary text           |
| `--border`     | #e2e8f0        | Dividers, inputs       |

### Dark Mode
Activated via `data-theme="dark"` on `<html>`.
Colors are automatically adjusted via CSS variables for high contrast.

## Typography
- **Font Stack**: System UI stack (San Francisco, Segoe UI, Roboto)
- **Weights**: 500 (medium), 600 (semibold), 700 (bold)
- Headings use `font-weight: 700`

## Components

### Navbar
- Gradient dark background
- Active links have blue tint
- Includes logo + user dropdown + theme toggle
- Icons from Bootstrap Icons

### Cards
- Border radius: 12px
- Subtle shadow with hover lift
- Clean headers

### KPI Cards
- Centered icon + large number + label
- Used on management dashboards

### Tables
- Clean headers with uppercase styling
- Hover states
- Integrated with JS filters

### Buttons
- Rounded (8px)
- Primary blue, Warning gold

### Forms & Modals
- Consistent border radius
- Focus states with primary glow

## Responsive
- Mobile-first with Bootstrap grid
- Table filters stack on small screens
- Collapsible navbar

## Theme Toggle
- Icon button in navbar (moon/sun)
- Persisted in localStorage
- Respects system preference on first load
- Applies `data-theme="dark"` to document

## Usage Guidelines
- Always use the custom CSS variables instead of hard-coded colors.
- Prefer Bootstrap components + custom overrides.
- Keep icons consistent (Bootstrap Icons).
- Use `.page-header` for section titles.
- Tables should have searchable inputs where data volume is high.

## Future Enhancements
- Add official logo asset
- Status color mapping for complaints/incidents
- Chart.js integration for trends

Last updated: 2026-06-23
