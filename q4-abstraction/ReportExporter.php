<?php
// Name: Ingrid Affi Baah| Student ID: 22457182| Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    // Subclasses must supply these two
    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    // Shared footer: record count + timestamp
    protected function formatFooter(int $count): string
    {
        return "Records: {$count} | " . $this->stamp($this->date);
    }

    // Template method: fixed algorithm, subclass hooks for formatting
    final public function export(array $rows): string
    {
        if (empty($rows)) {
            return "";
        }

        $columns = array_keys($rows[0]);
        $lines   = [];
        $lines[] = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}