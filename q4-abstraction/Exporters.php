<?php
declare(strict_types=1);
// Ahmed Vida | 22480524 | Q4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return 'Records: ' . $count . ' | ' . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $lines = [];
        if ($rows !== []) {
            $columns = array_keys($rows[0]);
            $lines[] = $this->formatHeader($columns);
            foreach ($rows as $row) {
                // Keep the values in the same order as the header.
                $values = [];
                foreach ($columns as $column) {
                    $values[] = $row[$column] ?? '';
                }
                $lines[] = $this->formatRow($values);
            }
        }
        $lines[] = $this->formatFooter(count($rows));
        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}

class CsvExporter extends ReportExporter
{
    private function line(array $values): string
    {
        $stream = fopen('php://temp', 'r+');
        if ($stream === false) {
            throw new RuntimeException('Could not open the CSV stream.');
        }
        fputcsv($stream, $values, ',', '"', '');
        rewind($stream);
        $line = stream_get_contents($stream);
        fclose($stream);
        if ($line === false) {
            throw new RuntimeException('Could not read the CSV stream.');
        }
        return rtrim($line, "\r\n");
    }

    protected function formatHeader(array $columns): string
    {
        return $this->line($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->line($row);
    }

    protected function formatFooter(int $count): string
    {
        return $this->line([parent::formatFooter($count)]);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    private function line(array $values): string
    {
        $cells = array_map(
            fn($value) => str_replace(["\\", "|", "\r", "\n"], ["\\\\", "\\|", '', '<br>'], (string) $value),
            $values
        );
        return '| ' . implode(' | ', $cells) . ' |';
    }

    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');
        return '# ' . $this->title . PHP_EOL . PHP_EOL
            . $this->line($columns) . PHP_EOL . $this->line($divider);
    }

    protected function formatRow(array $row): string
    {
        return $this->line($row);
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
    if (preg_match('/^[A-Za-z0-9_-]+$/D', $basename) !== 1) {
        throw new InvalidArgumentException('Use letters, numbers, hyphens or underscores in the name.');
    }
    $directory = __DIR__ . '/output';
    if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
        throw new RuntimeException('Could not create the output folder.');
    }
    $path = $directory . '/' . $basename . '.' . $e->getFileExtension();
    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException('Could not save the report.');
    }
    return $path;
}
