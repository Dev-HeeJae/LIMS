<?php
/**
 * IACUC_CAGE 케이지 분배 엑셀 내보내기
 */

error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once dirname(dirname(__DIR__)) . '/config/init_global.inc.php';
define('SKIP_METHOD_CHECK', true);
define('ALLOW_NON_ADMIN', true);
require_once dirname(dirname(__DIR__)) . '/config/ajax_common.php';

if (!isAdmin() && !isCageManager()) {
    die('관리자 또는 케이지관리자 권한이 필요합니다.');
}

// XLSX 유틸 함수들
function xlsxColumnLetter($index) {
    $letter = '';
    $index = intval($index);
    while ($index >= 0) {
        $letter = chr($index % 26 + 65) . $letter;
        $index = intdiv($index, 26) - 1;
    }
    return $letter;
}

function xlsxXmlEscape($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function xlsxBuildSheetXml(array $rows) {
    $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
    $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
    $xml .= '<sheetData>';
    $r = 1;
    foreach ($rows as $row) {
        $xml .= '<row r="' . $r . '">';
        foreach (array_values($row) as $cIdx => $value) {
            $cellRef = xlsxColumnLetter($cIdx) . $r;
            $xml .= '<c r="' . $cellRef . '" t="inlineStr"><is><t>' . xlsxXmlEscape((string)$value) . '</t></is></c>';
        }
        $xml .= '</row>';
        $r++;
    }
    $xml .= '</sheetData>';
    $xml .= '</worksheet>';
    return $xml;
}

function xlsxOutput(array $rows, $filename) {
    if (!class_exists('ZipArchive')) {
        die('서버에 ZipArchive 모듈이 필요합니다.');
    }
    $za = new ZipArchive();
    $tmp = tempnam(sys_get_temp_dir(), 'xlsx_');
    @unlink($tmp);
    if ($za->open($tmp, ZipArchive::CREATE) !== true) {
        die('엑셀 파일 생성 실패');
    }
    
    // [Content_Types].xml
    $za->addFromString('[Content_Types].xml',
        '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
        .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
        .'<Default Extension="xml" ContentType="application/xml"/>'
        .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
        .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
        .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
        .'<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>'
        .'<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>'
        .'</Types>'
    );
    
    // _rels/.rels
    $za->addFromString('_rels/.rels',
        '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
        .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
        .'<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>'
        .'</Relationships>'
    );
    
    // docProps
    $za->addFromString('docProps/app.xml',
        '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        .'<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">'
        .'<Application>PHP</Application>'
        .'</Properties>'
    );
    $za->addFromString('docProps/core.xml',
        '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        .'<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" '
        .'xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
        .'<dc:title>Export</dc:title>'
        .'<dc:creator>LIMS</dc:creator>'
        .'<cp:lastModifiedBy>LIMS</cp:lastModifiedBy>'
        .'<dcterms:created xsi:type="dcterms:W3CDTF">'.date('c').'</dcterms:created>'
        .'<dcterms:modified xsi:type="dcterms:W3CDTF">'.date('c').'</dcterms:modified>'
        .'</cp:coreProperties>'
    );
    
    // xl/workbook.xml
    $za->addFromString('xl/workbook.xml',
        '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
        .'<sheets><sheet name="Sheet1" sheetId="1" r:id="rId1"/></sheets>'
        .'</workbook>'
    );
    
    // xl/_rels/workbook.xml.rels
    $za->addFromString('xl/_rels/workbook.xml.rels',
        '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
        .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
        .'</Relationships>'
    );
    
    // xl/styles.xml
    $za->addFromString('xl/styles.xml',
        '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
        .'<fonts count="1"><font><sz val="11"/><name val="Calibri"/></font></fonts>'
        .'<fills count="1"><fill><patternFill patternType="none"/></fill></fills>'
        .'<borders count="1"><border/></borders>'
        .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
        .'<cellXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/></cellXfs>'
        .'</styleSheet>'
    );
    
    // xl/worksheets/sheet1.xml
    $za->addFromString('xl/worksheets/sheet1.xml', xlsxBuildSheetXml($rows));
    $za->close();

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');
    readfile($tmp);
    @unlink($tmp);
    exit;
}

try {
    $selectedIds = $_GET['ids'] ?? '';
    if (empty($selectedIds)) die('내보낼 항목을 선택하세요.');

    $ids = explode(',', $selectedIds);
    $ids = array_map('intval', $ids);
    $ids = array_filter($ids);
    if (empty($ids)) die('유효한 항목이 없습니다.');

    $inList = implode(',', $ids);

    $query = "
        SELECT 
            IC.MC_UID as id,
            IC.IC_UID as cage_uid,
            IM.IM_OK_SERIAL as approval_number,
            IM.IM_TITLE as title,
            IC.IC_UID as cage_number,
            MU.MU_NAME as assigned_user,
            CASE 
                WHEN IC.IC_STTS = 1 THEN '활성'
                ELSE '비활성'
            END as status,
            IC.IC_REG_DT as assign_date,
            IC.IC_END_DT as end_date,
            IC.IC_LAST_DT as last_date
        FROM IACUC_CAGE IC
        LEFT JOIN IACUC_MASTER IM ON IC.IM_UID = IM.IM_UID
        LEFT JOIN MOUSE_USERS MU ON IC.IC_REG_UID = MU.MU_UID
        WHERE IC.MC_UID IN ($inList)
        ORDER BY IC.MC_UID DESC
    ";

    $cages = DB::queryAllRows($query);

    // 행 데이터 구성
    $rows = [];
    $rows[] = ['케이지고유번호','실사용케이지','승인번호','과제명','배정인','상태','배정일','사용종료일','최종상태변경일'];
    
    foreach ($cages as $cage) {
        $assignDate = '';
        $endDate = '';
        $lastDate = '';
        
        if (!empty($cage['assign_date']) && strlen($cage['assign_date']) === 8) {
            $assignDate = substr($cage['assign_date'], 0, 4) . '-' . substr($cage['assign_date'], 4, 2) . '-' . substr($cage['assign_date'], 6, 2);
        }
        
        if (!empty($cage['end_date']) && strlen($cage['end_date']) === 8) {
            $endDate = substr($cage['end_date'], 0, 4) . '-' . substr($cage['end_date'], 4, 2) . '-' . substr($cage['end_date'], 6, 2);
        }
        
        if (!empty($cage['last_date']) && strlen($cage['last_date']) === 8) {
            $lastDate = substr($cage['last_date'], 0, 4) . '-' . substr($cage['last_date'], 4, 2) . '-' . substr($cage['last_date'], 6, 2);
        }

        $rows[] = [
            $cage['id'] ?? '',
            $cage['cage_number'] ?? '',
            $cage['approval_number'] ?? '',
            $cage['title'] ?? '',
            $cage['assigned_user'] ?? '',
            $cage['status'] ?? '',
            $assignDate,
            $endDate,
            $lastDate
        ];
    }

    $filename = '케이지분배관리_' . date('Y-m-d') . '.xlsx';
    xlsxOutput($rows, $filename);

} catch (Exception $e) {
    die('오류가 발생했습니다: ' . $e->getMessage());
}
?>
