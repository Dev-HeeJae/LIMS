<?php
require_once '../config/init_global.inc.php';

try {
    // projects 테이블 생성
    $createTableQuery = "
        CREATE TABLE IF NOT EXISTS projects (
            id INT(11) NOT NULL AUTO_INCREMENT,
            approval_number VARCHAR(100) NOT NULL,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            status ENUM('pending', 'active', 'completed') NOT NULL DEFAULT 'pending',
            start_date DATE NOT NULL,
            end_date DATE NOT NULL,
            expected_animal_count INT(11) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY unique_approval_number (approval_number),
            KEY idx_status (status),
            KEY idx_dates (start_date, end_date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ";
    
    DB::query($createTableQuery);
    
    echo "projects 테이블이 성공적으로 생성되었습니다.\n";
    
    // 샘플 데이터 삽입
    $sampleData = [
        [
            'approval_number' => 'IACUC-2024-001',
            'title' => '마우스 모델을 이용한 항암제 효능 평가 연구',
            'description' => '새로운 항암제의 효능을 마우스 모델을 통해 평가하는 연구입니다.',
            'status' => 'active',
            'start_date' => '2024-01-01',
            'end_date' => '2024-12-31',
            'expected_animal_count' => 100
        ],
        [
            'approval_number' => 'IACUC-2024-002',
            'title' => '알츠하이머 질환 치료제 개발 연구',
            'description' => '알츠하이머 질환의 치료를 위한 새로운 약물 후보물질을 개발하는 연구입니다.',
            'status' => 'pending',
            'start_date' => '2024-03-01',
            'end_date' => '2025-02-28',
            'expected_animal_count' => 80
        ],
        [
            'approval_number' => 'IACUC-2024-003',
            'title' => '당뇨병 치료제 안전성 평가',
            'description' => '새로운 당뇨병 치료제의 안전성을 평가하는 연구입니다.',
            'status' => 'completed',
            'start_date' => '2023-06-01',
            'end_date' => '2024-05-31',
            'expected_animal_count' => 60
        ],
        [
            'approval_number' => 'IACUC-2024-004',
            'title' => '면역치료제 효능 연구',
            'description' => '암 면역치료제의 효능을 평가하는 연구입니다.',
            'status' => 'active',
            'start_date' => '2024-02-01',
            'end_date' => '2024-11-30',
            'expected_animal_count' => 120
        ],
        [
            'approval_number' => 'IACUC-2024-005',
            'title' => '신경퇴행성 질환 모델 연구',
            'description' => '파킨슨병과 헌팅턴병의 신경퇴행성 메커니즘을 연구합니다.',
            'status' => 'pending',
            'start_date' => '2024-04-01',
            'end_date' => '2025-03-31',
            'expected_animal_count' => 90
        ]
    ];
    
    foreach ($sampleData as $data) {
        // 중복 확인
        $existing = DB::queryFirstRow(
            "SELECT id FROM projects WHERE approval_number = %s",
            $data['approval_number']
        );
        
        if (!$existing) {
            DB::query("
                INSERT INTO projects (approval_number, title, description, status, start_date, end_date, expected_animal_count) 
                VALUES (%s, %s, %s, %s, %s, %s, %i)
            ", 
                $data['approval_number'],
                $data['title'],
                $data['description'],
                $data['status'],
                $data['start_date'],
                $data['end_date'],
                $data['expected_animal_count']
            );
        }
    }
    
    echo "샘플 데이터가 성공적으로 삽입되었습니다.\n";
    
} catch (Exception $e) {
    echo "오류가 발생했습니다: " . $e->getMessage() . "\n";
}
?>
