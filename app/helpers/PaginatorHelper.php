<?php
// FILE: /app/helpers/PaginatorHelper.php

class PaginatorHelper {

    private $totalItems;
    private $itemsPerPage;
    private $currentPage;
    private $totalPages;

    public function __construct($totalItems, $itemsPerPage = 20, $currentPage = 1) {
        $this->totalItems = $totalItems;
        $this->itemsPerPage = $itemsPerPage;
        $this->currentPage = max(1, $currentPage);
        $this->totalPages = ceil($totalItems / $itemsPerPage);
    }

    public function getOffset() {
        return ($this->currentPage - 1) * $this->itemsPerPage;
    }

    public function getLimit() {
        return $this->itemsPerPage;
    }

    public function getTotalPages() {
        return $this->totalPages;
    }

    public function getCurrentPage() {
        return $this->currentPage;
    }

    public function hasNextPage() {
        return $this->currentPage < $this->totalPages;
    }

    public function hasPrevPage() {
        return $this->currentPage > 1;
    }

    public function getNextPage() {
        return $this->hasNextPage() ? $this->currentPage + 1 : null;
    }

    public function getPrevPage() {
        return $this->hasPrevPage() ? $this->currentPage - 1 : null;
    }

    public function getPageRange($range = 5) {
        $start = max(1, $this->currentPage - floor($range / 2));
        $end = min($this->totalPages, $start + $range - 1);

        if ($end - $start < $range - 1) {
            $start = max(1, $end - $range + 1);
        }

        return range($start, $end);
    }

    public function render($baseUrl = '') {
        if ($this->totalPages <= 1) {
            return '';
        }

        $html = '<nav class="pagination">';
        $html .= '<ul class="pagination-list">';

        if ($this->hasPrevPage()) {
            $html .= '<li><a href="' . $baseUrl . '?page=' . $this->getPrevPage() . '">&laquo; Previous</a></li>';
        }

        foreach ($this->getPageRange() as $page) {
            $active = $page === $this->currentPage ? 'active' : '';
            $html .= '<li class="' . $active . '"><a href="' . $baseUrl . '?page=' . $page . '">' . $page . '</a></li>';
        }

        if ($this->hasNextPage()) {
            $html .= '<li><a href="' . $baseUrl . '?page=' . $this->getNextPage() . '">Next &raquo;</a></li>';
        }

        $html .= '</ul>';
        $html .= '</nav>';

        return $html;
    }
}
