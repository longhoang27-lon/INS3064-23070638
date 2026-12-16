<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-16
 * Task:       Week 11 - Exercise C - Renderable interface
 *             A contract: every view must have render() that RETURNS HTML.
 */

interface Renderable
{
    /**
     * Render the view and return HTML as a string.
     *
     * @param array $data  Data to display
     * @return string      The rendered HTML
     */
    public function render(array $data): string;
}
