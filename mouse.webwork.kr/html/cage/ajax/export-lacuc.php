<?php
/** 동물실험승인번호 엑셀 내보내기 */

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
    // ZipArchive는 기존 파일을 덮어쓰므로 삭제 후 생성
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
    // xl/styles.xml (최소 스타일)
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
            IM_UID as id,
            IM_OK_SERIAL as approval_number,
            IM_TITLE as title,
            COALESCE(IM_ANIMAL_NAME, '') as animal_name,
            COALESCE(IM_EXPERIMENT_MANAGER, '') as experiment_manager,
            COALESCE(IM_EXPERIMENT_PARTICIPANTS, '') as experiment_participants,
            IM_CAGE as required_cages,
            COALESCE(IM_CAGE_POSITION, '') as cage_position,
            COALESCE(CB.CB_NAME, '') as building_name,
            COALESCE(CR.CR_NAME, '') as room_name,
            COALESCE(CRK.CRK_NAME, '') as rack_name,
            CASE 
                WHEN IM_END_DT < DATE_FORMAT(NOW(), '%Y%m%d') THEN '완료'
                WHEN IM_START_DT <= DATE_FORMAT(NOW(), '%Y%m%d') THEN '진행중'
                ELSE '대기중'
            END as status,
            CONCAT(SUBSTRING(IM_START_DT, 1, 4), '-', SUBSTRING(IM_START_DT, 5, 2), '-', SUBSTRING(IM_START_DT, 7, 2)) as start_date,
            CONCAT(SUBSTRING(IM_END_DT, 1, 4), '-', SUBSTRING(IM_END_DT, 5, 2), '-', SUBSTRING(IM_END_DT, 7, 2)) as end_date,
            IM_ANIMAL as expected_animal_count,
            CONCAT(SUBSTRING(IM_REG_DT, 1, 4), '-', SUBSTRING(IM_REG_DT, 5, 2), '-', SUBSTRING(IM_REG_DT, 7, 2), ' ', SUBSTRING(IM_REG_DT, 9, 2), ':', SUBSTRING(IM_REG_DT, 11, 2), ':', SUBSTRING(IM_REG_DT, 13, 2)) as created_at
        FROM IACUC_MASTER IM
        LEFT JOIN CATE_BUILDING CB ON IM.IM_BUILDING_ID = CB.CB_UID
        LEFT JOIN CATE_ROOM CR ON IM.IM_ROOM_ID = CR.CR_UID
        LEFT JOIN CATE_RACK CRK ON IM.IM_RACK_ID = CRK.CRK_UID
        WHERE IM_UID IN ($inList)
        ORDER BY IM_REG_DT DESC
    ";

    $lacucs = DB::queryAllRows($query);

    // 참여자 이름 매핑
    $allParticipantIds = [];
    foreach ($lacucs as $row) {
        $val = $row['experiment_participants'] ?? '';
        if (!$val) continue;
        try {
            $parsed = json_decode($val, true);
            if (is_string($parsed)) $parsed = json_decode($parsed, true);
            if (is_array($parsed)) {
                foreach ($parsed as $pid) {
                    $pid = (int)$pid;
                    if ($pid > 0) $allParticipantIds[] = $pid;
                }
            }
        } catch (Exception $e) {}
    }
    $allParticipantIds = array_values(array_unique(array_map('intval', $allParticipantIds)));
    $userNameMap = [];
    if (!empty($allParticipantIds)) {
        $pidInList = implode(',', $allParticipantIds);
        $users = DB::queryAllRows("SELECT MU_UID, MU_NAME FROM MOUSE_USERS WHERE MU_UID IN ($pidInList)");
        foreach ($users as $u) {
            $userNameMap[(string)($u['MU_UID'] ?? '')] = $u['MU_NAME'] ?? '';
        }
    }

    // 행 데이터 구성
    $rows = [];
    $rows[] = ['승인번호','과제명','동물명','실험책임자','실험참여자','건물','방','랙','케이지위치','동물수','실험기간','상태','생성일'];
    foreach ($lacucs as $lacuc) {
        $startDate = '';
        $endDate = '';
        if (!empty($lacuc['start_date'])) $startDate = (new DateTime($lacuc['start_date']))->format('y.n.j');
        if (!empty($lacuc['end_date'])) $endDate = (new DateTime($lacuc['end_date']))->format('y.n.j');
        $experimentPeriod = ($startDate && $endDate) ? ($startDate . ' ~ ' . $endDate) : '';

        $participants = '';
        if (!empty($lacuc['experiment_participants'])) {
            $ids = [];
            try {
                $parsed = json_decode($lacuc['experiment_participants'], true);
                if (is_string($parsed)) $parsed = json_decode($parsed, true);
                if (is_array($parsed)) {
                    foreach ($parsed as $pid) {
                        $pid = (int)$pid;
                        if ($pid > 0) $ids[] = $pid;
                    }
                }
            } catch (Exception $e) {}
            if (!empty($ids)) {
                $names = [];
                foreach ($ids as $pid) $names[] = $userNameMap[(string)$pid] ?? ('#' . $pid);
                $participants = implode(', ', $names);
            }
        }

        $rows[] = [
            $lacuc['approval_number'] ?? '',
            $lacuc['title'] ?? '',
            $lacuc['animal_name'] ?? '',
            $lacuc['experiment_manager'] ?? '',
            $participants,
            $lacuc['building_name'] ?? '',
            $lacuc['room_name'] ?? '',
            $lacuc['rack_name'] ?? '',
            $lacuc['cage_position'] ?? '',
            $lacuc['expected_animal_count'] ?? '',
            $experimentPeriod,
            $lacuc['status'] ?? '',
            $lacuc['created_at'] ?? ''
        ];
    }

    $filename = '동물실험승인번호_' . date('Y-m-d') . '.xlsx';
    xlsxOutput($rows, $filename);

} catch (Exception $e) {
    die('오류가 발생했습니다: ' . $e->getMessage());
}
?>

