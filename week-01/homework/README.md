# Week 01 — Homework 01: Personal Portfolio

## Task
Build a one-page portfolio (`portfolio.php`) where all personal data is stored in PHP variables and printed into valid HTML5 with inline CSS.

## Files
| File | Purpose |
|---|---|
| `portfolio.php` | Portfolio page with PHP variables, arrays and a dynamic "Last updated" date |

## How to run
1. Start Apache in XAMPP.
2. Open http://localhost/INS306404/week-01/homework/portfolio.php

## What I built
- Header with a profile photo placeholder (my initials in a circle), name and student ID.
- About Me bio built with string interpolation; full name built with concatenation.
- Education (2 entries) from an array of associative arrays, Skills (5) with a level and a progress bar, Hobbies (4) as tags.
- Footer with `Last updated: date('d M Y, H:i')`.

## What I learned
- Indexed arrays vs associative arrays, and looping over `key => value` pairs.
- Using `<?= ?>` as a short form of `<?php echo ?>`.
- Inline CSS with flexbox for a simple responsive layout.

## Problems and how I solved them
- Each skill level needed a different bar width, so I added a small lookup array (`$levelWidth`) instead of writing `if` statements in the HTML.

## Demo video
Video: TODO
