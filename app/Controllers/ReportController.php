<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Grade;
use App\Models\Student;

final class ReportController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports.view');
        $this->view('reports/index', [
            'title' => 'Reports',
            'departmentStats' => (new Department())->stats(),
        ]);
    }

    public function transcript(): void
    {
        $this->requireAuth();
        $role = (string) Session::get('role');
        $student = null;
        if ($role === 'student') {
            $student = (new Student())->findByUserId((int) Session::get('user_id'));
        } elseif ($role === 'admin') {
            $studentId = trim((string) ($_GET['student_id'] ?? ''));
            $student = $studentId !== '' ? (new Student())->findByStudentId($studentId) : null;
        }
        if ($role !== 'student' && $role !== 'admin') {
            $this->requirePermission('reports.view');
        }
        if ($student === null) {
            Session::flash('error', 'Student not found.');
            $this->redirect('/dashboard');
        }
        $this->view('reports/transcript', [
            'title' => 'Student transcript',
            'student' => $student,
            'grades' => (new Grade())->transcript((int) $student['id']),
            'attendance' => (new Attendance())->percentage((int) $student['id']),
        ]);
    }

    public function export(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports.export');
        $rows = (new Department())->stats();
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="department-report.csv"');
        $output = fopen('php://output', 'wb');
        fputcsv($output, ['Department','Students','Instructors','Courses']);
        foreach ($rows as $row) {
            fputcsv($output, [$row['name'],$row['students'],$row['instructors'],$row['courses']]);
        }
        fclose($output);
        exit;
    }

    public function excel(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports.export');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="department-report.xls"');
        echo "Department\tStudents\tInstructors\tCourses\r\n";
        foreach ((new Department())->stats() as $row) {
            echo implode("\t", [$row['name'],$row['students'],$row['instructors'],$row['courses']]) . "\r\n";
        }
        exit;
    }

    public function pdf(): void
    {
        $this->requireAuth();
        $role = (string) Session::get('role');
        $student = null;
        if ($role === 'student') {
            $student = (new Student())->findByUserId((int) Session::get('user_id'));
        } elseif ($role === 'super_admin' || $role === 'admin') {
            $studentId = trim((string) ($_GET['student_id'] ?? ''));
            $student = $studentId !== '' ? (new Student())->findByStudentId($studentId) : null;
        } else {
            $this->requirePermission('reports.export');
        }
        if ($student === null) {
            Session::flash('error', 'Student not found.');
            $this->redirect('/reports');
        }
        $grades = (new Grade())->transcript((int) $student['id']);
        $lines = ['University Student Management System', 'Official Academic Transcript', '', 'Student: ' . $student['name'], 'Student ID: ' . $student['student_id'], ''];
        foreach ($grades as $grade) {
            $lines[] = implode(' | ', [$grade['code'], $grade['name'], 'Credits ' . $grade['credit_hours'], 'Grade ' . ($grade['letter_grade'] ?? 'Pending')]);
        }
        $this->streamSimplePdf('transcript-' . preg_replace('/[^A-Za-z0-9_-]/', '-', $student['student_id']) . '.pdf', $lines);
    }

    public function xlsx(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports.export');
        if (!class_exists(\ZipArchive::class)) {
            http_response_code(503);
            echo 'XLSX export is unavailable: PHP zip support is required.';
            exit;
        }
        $temp = tempnam(sys_get_temp_dir(), 'sms-xlsx-');
        $zip = new \ZipArchive();
        if ($zip->open($temp, \ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Could not create XLSX archive.');
        }
        $zip->addFromString('[Content_Types].xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
        $zip->addFromString('_rels/.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Department Report" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>');
        $rows = (new Department())->stats();
        $xmlRows = [];
        $xmlRows[] = '<row><c t="inlineStr"><is><t>Department</t></is></c><c t="inlineStr"><is><t>Students</t></is></c><c t="inlineStr"><is><t>Instructors</t></is></c><c t="inlineStr"><is><t>Courses</t></is></c></row>';
        foreach ($rows as $row) {
            $escape = static fn(string $value): string => htmlspecialchars($value, ENT_XML1, 'UTF-8');
            $xmlRows[] = '<row><c t="inlineStr"><is><t>' . $escape((string) $row['name']) . '</t></is></c><c><v>' . (int) $row['students'] . '</v></c><c><v>' . (int) $row['instructors'] . '</v></c><c><v>' . (int) $row['courses'] . '</v></c></row>';
        }
        $zip->addFromString('xl/worksheets/sheet1.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>' . implode('', $xmlRows) . '</sheetData></worksheet>');
        $zip->close();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="department-report.xlsx"');
        header('Content-Length: ' . filesize($temp));
        readfile($temp);
        unlink($temp);
        exit;
    }

    private function streamSimplePdf(string $filename, array $lines): never
    {
        $escape = static function (string $text): string {
            return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], preg_replace('/[^\\x20-\\x7E]/', '?', $text));
        };
        $content = "BT\n/F1 12 Tf\n72 750 Td\n";
        foreach ($lines as $index => $line) {
            if ($index > 0) {
                $content .= "0 -18 Td\n";
            }
            $content .= '(' . $escape($line) . ") Tj\n";
        }
        $content .= "ET\n";
        $objects = [
            "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>\nendobj\n",
            "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
            "5 0 obj\n<< /Length " . strlen($content) . " >>\nstream\n" . $content . "endstream\nendobj\n",
        ];
        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $index => $object) {
            $offsets[$index + 1] = strlen($pdf);
            $pdf .= $object;
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f \n";
        for ($i = 1; $i <= 5; ++$i) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n" . $xref . "\n%%EOF";
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdf));
        echo $pdf;
        exit;
    }
}
