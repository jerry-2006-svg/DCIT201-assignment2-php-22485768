<?php

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: {$count}. {$this->stamp($this->date)}";
    }

    final public function export(array $rows): string
    {
        $lines = [$this->formatHeader(array_keys($rows[0] ?? []))];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, $row, ',', '"', '');
        rewind($stream);
        $line = rtrim(stream_get_contents($stream), "\n");
        fclose($stream);

        return $line;
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return "# {$this->title}" . PHP_EOL . PHP_EOL
            . $this->formatRow($columns) . PHP_EOL
            . $this->formatRow(array_fill(0, count($columns), '---'));
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(fn ($value) => str_replace('|', '\|', (string) $value), $row);

        return '| ' . implode(' | ', $cells) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $path = "{$folder}/{$basename}.{$e->getFileExtension()}";

    file_put_contents($path, $e->export($rows));

    return $path;
}
