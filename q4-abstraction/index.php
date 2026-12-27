<?php declare(strict_types=1);

// Name: Mensah Henry Edem Kwadwo
// Student ID: 22444944
// Question 4: Abstraction Testing

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

// Function to save exported reports
function saveReport(Exportable $exporter, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . '/../output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filename = $basename . '.' . $exporter->getFileExtension();
    $filepath = $outputDirectory . '/' . $filename;

    file_put_contents($filepath, $exporter->export($rows));

    return $filepath;
}

// Sample report data
$students = [
    [
        'Student ID' => '22444944',
        'Name' => 'Mensah Henry Edem Kwadwo',
        'Programme' => 'Computer Science',
        'Level' => 100
    ],
    [
        'Student ID' => '22445070',
        'Name' => 'Student Two',
        'Programme' => 'Computer Science',
        'Level' => 100
    ],
    [
        'Student ID' => '22444945',
        'Name' => 'Student Three',
        'Programme' => 'Information Technology',
        'Level' => 200
    ]
];

$title = "University Student Report";
$date = date('Y-m-d');

// Creating exporters
$csvExporter = new CsvExporter($title, $date);
$markdownExporter = new MarkdownExporter($title, $date);

echo "QUESTION 4: ABSTRACTION\n";
echo "=======================\n\n";

// CSV export
echo "CSV REPORT:\n";
echo $csvExporter->export($students) . "\n\n";

// Markdown export
echo "MARKDOWN REPORT:\n";
echo $markdownExporter->export($students) . "\n\n";

// Saving reports
echo "SAVING REPORTS:\n";

$csvPath = saveReport($csvExporter, $students, 'student-report');
$markdownPath = saveReport($markdownExporter, $students, 'student-report');

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n";

// Testing abstract class
echo "\nTESTING ABSTRACT CLASS:\n";

try {
    $report = new ReportExporter($title, $date);
} catch (Error $e) {
    echo "Error: Cannot instantiate an abstract class.\n";
}
