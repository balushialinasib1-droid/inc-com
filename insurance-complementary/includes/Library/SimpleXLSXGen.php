<?php
/**
 * Simple XLSX Generator
 * A simple library to generate Excel XLSX files
 */

class SimpleXLSXGen {
    private $sheets = [];
    private $sharedStrings = [];
    private $sharedStringCount = 0;

    public function __construct() {
        $this->addSheet([]); // Create first sheet by default
    }

    public static function fromArray(array $data) {
        $xlsx = new self();
        if (!empty($data)) {
            $xlsx->sheets[0] = $data;
        }
        return $xlsx;
    }

    public function addSheet(array $data) {
        $this->sheets[] = $data;
        return $this;
    }

    public function saveAs($filename) {
        // Create directory if it doesn't exist
        $dir = dirname($filename);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $zip = new ZipArchive();

        if ($zip->open($filename, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            throw new Exception("Cannot create file: $filename");
        }

        // Build shared strings
        $this->buildSharedStrings();

        // Add required files
        $this->addFileToZip($zip, '[Content_Types].xml', $this->getContentTypes());
        $this->addFileToZip($zip, '_rels/.rels', $this->getRels());
        $this->addFileToZip($zip, 'xl/workbook.xml', $this->getWorkbook());
        $this->addFileToZip($zip, 'xl/sharedStrings.xml', $this->getSharedStrings());
        $this->addFileToZip($zip, 'xl/styles.xml', $this->getStyles());
        $this->addFileToZip($zip, 'xl/_rels/workbook.xml.rels', $this->getWorkbookRels());

        // Add worksheets
        foreach ($this->sheets as $index => $sheetData) {
            $sheetIndex = $index + 1;
            $this->addFileToZip($zip, "xl/worksheets/sheet{$sheetIndex}.xml", $this->getWorksheet($sheetData));
        }

        $zip->close();
        return true;
    }

    private function addFileToZip($zip, $filename, $content) {
        $zip->addFromString($filename, $content);
    }

    private function buildSharedStrings() {
        $this->sharedStrings = [];
        $this->sharedStringCount = 0;

        foreach ($this->sheets as $sheetData) {
            foreach ($sheetData as $row) {
                if (is_array($row)) {
                    foreach ($row as $cell) {
                        if (is_string($cell) && !is_numeric($cell)) {
                            if (!in_array($cell, $this->sharedStrings)) {
                                $this->sharedStrings[] = $cell;
                            }
                        }
                    }
                }
            }
        }
        $this->sharedStringCount = count($this->sharedStrings);
    }

    private function getSharedStringIndex($value) {
        if (is_numeric($value)) {
            return null; // Inline string for numbers
        }
        $index = array_search($value, $this->sharedStrings);
        return $index !== false ? $index : null;
    }

    private function getContentTypes() {
        $sheetsContent = '';
        foreach ($this->sheets as $index => $sheet) {
            $sheetIndex = $index + 1;
            $sheetsContent .= '<Override PartName="/xl/worksheets/sheet' . $sheetIndex . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
    ' . $sheetsContent . '
    <Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>
    <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>';
    }

    private function getRels() {
        return '<?xml version="1.0" encoding="UTF-8"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>';
    }

    private function getWorkbook() {
        $sheets = '';
        foreach ($this->sheets as $index => $sheet) {
            $sheetIndex = $index + 1;
            $sheets .= '<sheet name="Sheet' . $sheetIndex . '" sheetId="' . $sheetIndex . '" r:id="rId' . $sheetIndex . '"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
    <sheets>' . $sheets . '</sheets>
</workbook>';
    }

    private function getWorksheet($data) {
        $rows = '';
        $rowIndex = 1;

        foreach ($data as $row) {
            $cells = '';
            $colIndex = 1;

            if (is_array($row)) {
                foreach ($row as $cell) {
                    $cellValue = $this->escapeXml($cell);
                    $cellType = is_numeric($cell) ? 'n' : 's';

                    if ($cellType === 's') {
                        $sharedIndex = $this->getSharedStringIndex($cell);
                        if ($sharedIndex !== null) {
                            $cells .= '<c r="' . $this->num2alpha($colIndex) . $rowIndex . '" t="s"><v>' . $sharedIndex . '</v></c>';
                        } else {
                            $cells .= '<c r="' . $this->num2alpha($colIndex) . $rowIndex . '" t="inlineStr"><is><t>' . $cellValue . '</t></is></c>';
                        }
                    } else {
                        $cells .= '<c r="' . $this->num2alpha($colIndex) . $rowIndex . '" t="n"><v>' . $cellValue . '</v></c>';
                    }
                    $colIndex++;
                }
            }

            $rows .= '<row r="' . $rowIndex . '">' . $cells . '</row>';
            $rowIndex++;
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <sheetData>' . $rows . '</sheetData>
</worksheet>';
    }

    private function getSharedStrings() {
        $strings = '';
        foreach ($this->sharedStrings as $string) {
            $strings .= '<si><t>' . $this->escapeXml($string) . '</t></si>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="' . $this->sharedStringCount . '" uniqueCount="' . $this->sharedStringCount . '">
    ' . $strings . '
</sst>';
    }

    private function getStyles() {
        return '<?xml version="1.0" encoding="UTF-8"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <fonts count="1">
        <font>
            <sz val="12"/>
            <color rgb="FF000000"/>
            <name val="Calibri"/>
        </font>
    </fonts>
    <fills count="2">
        <fill>
            <patternFill patternType="none"/>
        </fill>
        <fill>
            <patternFill patternType="gray125"/>
        </fill>
    </fills>
    <borders count="1">
        <border>
            <left/>
            <right/>
            <top/>
            <bottom/>
            <diagonal/>
        </border>
    </borders>
    <cellStyleXfs count="1">
        <xf numFmtId="0" fontId="0" fillId="0" borderId="0"/>
    </cellStyleXfs>
    <cellXfs count="1">
        <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
    </cellXfs>
    <cellStyles count="1">
        <cellStyle name="Normal" xfId="0" builtinId="0"/>
    </cellStyles>
    <dxfs count="0"/>
    <tableStyles count="0" defaultTableStyle="TableStyleMedium2" defaultPivotStyle="PivotStyleMedium9"/>
</styleSheet>';
    }

    private function getWorkbookRels() {
        $relationships = '';
        foreach ($this->sheets as $index => $sheet) {
            $sheetIndex = $index + 1;
            $relationships .= '<Relationship Id="rId' . $sheetIndex . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $sheetIndex . '.xml"/>';
        }
        $relationships .= '<Relationship Id="rId' . (count($this->sheets) + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>';
        $relationships .= '<Relationship Id="rId' . (count($this->sheets) + 2) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

        return '<?xml version="1.0" encoding="UTF-8"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    ' . $relationships . '
</Relationships>';
    }

    private function escapeXml($value) {
        return htmlspecialchars($value, ENT_XML1, 'UTF-8');
    }

    private function num2alpha($n) {
        $r = '';
        for ($i = 1; $n >= 0 && $i < 10; $i++) {
            $r = chr(0x41 + ($n % pow(26, $i) / pow(26, $i - 1))) . $r;
            $n -= pow(26, $i);
        }
        return $r;
    }
}
?>