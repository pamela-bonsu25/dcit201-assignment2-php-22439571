<?php
interface Exportable {
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

