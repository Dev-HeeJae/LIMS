-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- 생성 시간: 25-10-23 06:56
-- 서버 버전: 10.11.13-MariaDB-0ubuntu0.24.04.1
-- PHP 버전: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 데이터베이스: `mouselims`
--

-- --------------------------------------------------------

--
-- 테이블 구조 `ACTIVITY_LOG_DATA`
--

CREATE TABLE `ACTIVITY_LOG_DATA` (
  `AL_UID` int(11) NOT NULL COMMENT '활동로그고유번호',
  `AL_TYPE` varchar(50) DEFAULT NULL COMMENT '활동분류. 작업명',
  `AL_MODE` varchar(50) DEFAULT NULL COMMENT '처리방법. 작업방식',
  `AL_TABLES` text DEFAULT NULL COMMENT '작업테이블. 작업테이블',
  `AL_SUMMARY` text DEFAULT NULL COMMENT '처리내용요약. 업데이트자료요약',
  `AL_JSON` longtext DEFAULT NULL COMMENT '처리내용. 업데이트전체json',
  `AL_DT` datetime DEFAULT NULL COMMENT '처리일시. 작업일시',
  `AL_ML_UID` int(11) DEFAULT NULL COMMENT '처리사용자. 작업자 uid',
  `AL_IP` varchar(20) DEFAULT NULL COMMENT '처리사용아이피. 작업자 접속자 IP'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='활동로그자료';

-- --------------------------------------------------------

--
-- 테이블 구조 `CATE_BUILDING`
--

CREATE TABLE `CATE_BUILDING` (
  `CB_UID` int(11) NOT NULL COMMENT '건물 코드',
  `CB_NAME` varchar(50) DEFAULT NULL COMMENT '건물명',
  `CB_LOCATION` varchar(100) DEFAULT NULL COMMENT '건물위치',
  `CB_LAYER` int(11) DEFAULT NULL COMMENT '층수',
  `CB_USE` char(1) DEFAULT NULL COMMENT '건물사용여부',
  `CB_REG_DT` varchar(14) DEFAULT NULL COMMENT '등록일',
  `CB_EDT_DT` varchar(14) DEFAULT NULL COMMENT '수정일',
  `CB_SQNC` int(11) DEFAULT NULL COMMENT '순서'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='분류 건물 - 최고관리자';

--
-- 테이블의 덤프 데이터 `CATE_BUILDING`
--

INSERT INTO `CATE_BUILDING` (`CB_UID`, `CB_NAME`, `CB_LOCATION`, `CB_LAYER`, `CB_USE`, `CB_REG_DT`, `CB_EDT_DT`, `CB_SQNC`) VALUES
(1, '건물 생성 테스트', '청주시 상당구 중흥로71', 4, 'Y', '20251022175331', '20251023102836', 1);

-- --------------------------------------------------------

--
-- 테이블 구조 `CATE_RACK`
--

CREATE TABLE `CATE_RACK` (
  `CR_UID` int(11) DEFAULT NULL COMMENT '룸_코드',
  `CRK_UID` int(11) NOT NULL COMMENT '랙고유번호',
  `CRK_NAME` varchar(50) DEFAULT NULL COMMENT '랙이름',
  `CRK_SIZE` varchar(50) DEFAULT NULL COMMENT '랙공간(NxM)',
  `SRK_SQNC` varchar(50) DEFAULT NULL COMMENT '순서',
  `CRK_USE` char(1) DEFAULT NULL COMMENT '랙 사용여부'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='랙 -케이지 분배 관리자';

--
-- 테이블의 덤프 데이터 `CATE_RACK`
--

INSERT INTO `CATE_RACK` (`CR_UID`, `CRK_UID`, `CRK_NAME`, `CRK_SIZE`, `SRK_SQNC`, `CRK_USE`) VALUES
(1, 1, 'TestRack', '3x5', '', '1'),
(1, 5, 'TestRack5', '3x5', NULL, '1');

-- --------------------------------------------------------

--
-- 테이블 구조 `CATE_ROOM`
--

CREATE TABLE `CATE_ROOM` (
  `CB_UID` int(11) DEFAULT NULL COMMENT '건물 코드',
  `CR_UID` int(11) NOT NULL COMMENT '룸_코드',
  `CR_NAME` varchar(50) DEFAULT NULL COMMENT '룸_명칭',
  `CR_LAYER` varchar(10) DEFAULT NULL COMMENT '룸_층수',
  `CR_GROP` varchar(100) DEFAULT NULL COMMENT '룸_소속',
  `CR_REG_DT` varchar(14) DEFAULT NULL COMMENT '등록일',
  `CR_EDT_DT` varchar(14) DEFAULT NULL COMMENT '수정일',
  `CR_SQNC` int(11) DEFAULT NULL COMMENT '순서',
  `CR_USE` char(1) DEFAULT NULL COMMENT '룸사용여부',
  `CT_UID` int(11) DEFAULT NULL COMMENT '팀고유번호'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='분류 룸 - 최고관리자';

--
-- 테이블의 덤프 데이터 `CATE_ROOM`
--

INSERT INTO `CATE_ROOM` (`CB_UID`, `CR_UID`, `CR_NAME`, `CR_LAYER`, `CR_GROP`, `CR_REG_DT`, `CR_EDT_DT`, `CR_SQNC`, `CR_USE`, `CT_UID`) VALUES
(1, 1, '룸 테스트_A', '2', '실험실', '20251023104716', '20251023104911', 1, 'Y', NULL);

-- --------------------------------------------------------

--
-- 테이블 구조 `EMAIL_RECIVER`
--

CREATE TABLE `EMAIL_RECIVER` (
  `ELS_UID` int(11) DEFAULT NULL COMMENT '메일발송UID',
  `ER_UID` int(11) NOT NULL COMMENT '메일수신UID',
  `ER_MU_UID` int(11) DEFAULT NULL COMMENT '메일수신자UID'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='메일수신자';

-- --------------------------------------------------------

--
-- 테이블 구조 `EMAIL_SEND_LOG`
--

CREATE TABLE `EMAIL_SEND_LOG` (
  `ESL_UID` int(11) NOT NULL COMMENT '메일발송UID',
  `ESL_TITLE` varchar(200) DEFAULT NULL COMMENT '제목',
  `ESL_BODY` text DEFAULT NULL COMMENT '내용',
  `ESL_DT` varchar(50) DEFAULT NULL COMMENT '발송일시',
  `ELS_MU_UID` varchar(50) DEFAULT NULL COMMENT '발송자UID',
  `ELS_CNT` int(11) DEFAULT NULL COMMENT '발송건수',
  `ELS_IP` varchar(50) DEFAULT NULL COMMENT '발송 IP'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='메세지연동 메일발송 로그';

-- --------------------------------------------------------

--
-- 테이블 구조 `IACUC_CAGE`
--

CREATE TABLE `IACUC_CAGE` (
  `MC_UID` int(11) DEFAULT NULL COMMENT '케이지고유번호',
  `IM_UID` int(11) DEFAULT NULL COMMENT '동물실험승인고유번호',
  `IC_UID` int(11) NOT NULL COMMENT '실사용케이지고유번호',
  `IC_REG_UID` int(11) DEFAULT NULL COMMENT '배정인',
  `IC_STTS` int(11) DEFAULT NULL COMMENT '상태',
  `IC_REG_DT` varchar(14) DEFAULT NULL COMMENT '배정일',
  `IC_END_DT` varchar(14) DEFAULT NULL COMMENT '사용종료일',
  `IC_LAST_DT` varchar(14) DEFAULT NULL COMMENT '최종상태변경일'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='이용중인 케이지 매핑 - -케이지 분배 관리자 셍성/수정/삭제';

-- --------------------------------------------------------

--
-- 테이블 구조 `IACUC_CAGE_ANIMAL`
--

CREATE TABLE `IACUC_CAGE_ANIMAL` (
  `IC_UID` int(11) DEFAULT NULL COMMENT '실사용케이지고유번호',
  `IA_UID` int(11) NOT NULL COMMENT '케이지동물고유번호',
  `IA_NAME` varchar(200) DEFAULT NULL COMMENT '동물명',
  `IA_TOT` int(11) DEFAULT NULL COMMENT '성별 전체',
  `IA_FTOT` int(11) DEFAULT NULL COMMENT '성별 암',
  `IA_MTOT` int(11) DEFAULT NULL COMMENT '성별 수',
  `IA_GENE` varchar(200) DEFAULT NULL COMMENT '유전형',
  `IA_BRTH` varchar(8) DEFAULT NULL COMMENT '생년월일',
  `IA_MEMO` text DEFAULT NULL COMMENT '메모',
  `IA_REG_DT` varchar(14) DEFAULT NULL COMMENT '등록일',
  `IA_TYPE` int(11) DEFAULT NULL COMMENT '기록타입'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='케이지 동물 입출고';

-- --------------------------------------------------------

--
-- 테이블 구조 `IACUC_CAGE_WORK`
--

CREATE TABLE `IACUC_CAGE_WORK` (
  `IW_TYPE` int(11) DEFAULT NULL COMMENT '작업종류고유번호',
  `IC_UID` int(11) DEFAULT NULL COMMENT '실사용케이지고유번호',
  `IU_UID` int(11) DEFAULT NULL COMMENT '연구원목록고유번호',
  `IW_UID` int(11) NOT NULL COMMENT '케이지작업고유번호',
  `IW_MEMO` text DEFAULT NULL COMMENT '작업내용',
  `IW_REG_DT` varchar(14) DEFAULT NULL COMMENT '작업일시',
  `IW_IP` varchar(20) DEFAULT NULL COMMENT '작업자아이피'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='케이지작업 - 일반사용자 작업';

-- --------------------------------------------------------

--
-- 테이블 구조 `IACUC_MASTER`
--

CREATE TABLE `IACUC_MASTER` (
  `IM_UID` int(11) NOT NULL COMMENT '동물실험승인고유번호',
  `IM_OK_SERIAL` varchar(50) DEFAULT NULL COMMENT '동물실험승인번호',
  `IM_TITLE` varchar(200) DEFAULT NULL COMMENT '과제명',
  `IM_TEST_TITLETITLE_ENG` varchar(200) DEFAULT NULL COMMENT '실험제목',
  `IM_START_DT` varchar(8) DEFAULT NULL COMMENT '동물실험시작',
  `IM_END_DT` varchar(8) DEFAULT NULL COMMENT '동물실험종료',
  `IM_CAGE` int(11) DEFAULT NULL COMMENT '필요케이지수',
  `IM_ANIMAL` int(11) DEFAULT NULL COMMENT '예상동물수',
  `IM_REG_DT` varchar(14) DEFAULT NULL COMMENT '생성일',
  `IM_EDT_DT` varchar(14) DEFAULT NULL COMMENT '수정일'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='동물실험승인번호관리시스템 - 케이지 분배 관리자 생성';

-- --------------------------------------------------------

--
-- 테이블 구조 `IACUC_USERS`
--

CREATE TABLE `IACUC_USERS` (
  `MU_UID` int(11) DEFAULT NULL COMMENT '이용자고유번호',
  `IM_UID` int(11) DEFAULT NULL COMMENT '동물설험승인고유번호',
  `IU_UID` int(11) NOT NULL COMMENT '연구원목록고유번호',
  `IU_MASTER` int(11) DEFAULT NULL COMMENT '연구책임자',
  `IU_SUB` int(11) DEFAULT NULL COMMENT '실험책임자',
  `IU_CHARGE` int(11) DEFAULT NULL COMMENT '실험진행자',
  `IU_REG_MU_UID` int(11) DEFAULT NULL COMMENT '배정인',
  `IU_STTS` int(11) DEFAULT NULL COMMENT '상태',
  `IU_REG_DT` varchar(14) DEFAULT NULL COMMENT '배정일',
  `IU_END_DT` varchar(14) DEFAULT NULL COMMENT '배정종료일',
  `IU_LAST_DT` varchar(14) DEFAULT NULL COMMENT '최종상태변경일'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='연구원매핑목록 -케이지 분배 관리자 생성/수정/삭제';

-- --------------------------------------------------------

--
-- 테이블 구조 `IACUC_WORK_CATE`
--

CREATE TABLE `IACUC_WORK_CATE` (
  `WC_UID` int(11) NOT NULL COMMENT '작업종류고유번호',
  `WC_TITLE` varchar(50) DEFAULT NULL COMMENT '작업종류명',
  `WC_SQNC` int(11) DEFAULT NULL COMMENT '순서',
  `WC_USE` int(11) DEFAULT NULL COMMENT '사용여부'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='작업종류';

-- --------------------------------------------------------

--
-- 테이블 구조 `MENU_CATEGORIES`
--

CREATE TABLE `MENU_CATEGORIES` (
  `CATEGORY_ID` int(11) NOT NULL,
  `CATEGORY_NAME` varchar(100) NOT NULL,
  `CATEGORY_ICON` varchar(50) DEFAULT NULL,
  `SORT_ORDER` int(11) DEFAULT 0,
  `IS_ACTIVE` tinyint(1) DEFAULT 1,
  `CREATED_AT` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 테이블의 덤프 데이터 `MENU_CATEGORIES`
--

INSERT INTO `MENU_CATEGORIES` (`CATEGORY_ID`, `CATEGORY_NAME`, `CATEGORY_ICON`, `SORT_ORDER`, `IS_ACTIVE`, `CREATED_AT`) VALUES
(1, '관리자', NULL, 0, 1, '2025-10-21 01:41:44'),
(2, '케이지관리자', NULL, 0, 1, '2025-10-21 01:41:44'),
(3, '윤리관리자', NULL, 0, 1, '2025-10-21 01:41:44'),
(4, '일반사용자', NULL, 0, 1, '2025-10-21 01:41:44'),
(5, '공통', NULL, 0, 1, '2025-10-21 01:41:44');

-- --------------------------------------------------------

--
-- 테이블 구조 `MENU_ITEMS`
--

CREATE TABLE `MENU_ITEMS` (
  `MENU_ID` int(11) NOT NULL,
  `CATEGORY_ID` int(11) DEFAULT NULL,
  `MENU_NAME` varchar(100) NOT NULL,
  `MENU_URL` varchar(255) DEFAULT NULL,
  `MENU_ICON` varchar(50) DEFAULT NULL,
  `PARENT_MENU_ID` int(11) DEFAULT NULL,
  `MENU_LEVEL` int(11) DEFAULT 1,
  `SORT_ORDER` int(11) DEFAULT 0,
  `IS_ACTIVE` tinyint(1) DEFAULT 1,
  `IS_COMMON` tinyint(1) DEFAULT 0,
  `UPDATED_AT` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 테이블의 덤프 데이터 `MENU_ITEMS`
--

INSERT INTO `MENU_ITEMS` (`MENU_ID`, `CATEGORY_ID`, `MENU_NAME`, `MENU_URL`, `MENU_ICON`, `PARENT_MENU_ID`, `MENU_LEVEL`, `SORT_ORDER`, `IS_ACTIVE`, `IS_COMMON`, `UPDATED_AT`) VALUES
(1, 1, '대시보드', 'admin/admin-dashboard.php', 'fas fa-tachometer-alt', NULL, 1, 1, 1, 0, '2025-10-21 01:41:44'),
(2, 1, '사용자 관리', 'admin/user-management.php', 'fas fa-users', NULL, 1, 3, 1, 0, '2025-10-23 00:27:43'),
(3, 1, '메뉴 관리', 'admin/menu-manager.php', 'fas fa-list', NULL, 1, 2, 1, 0, '2025-10-23 00:27:37'),
(4, 2, '케이지 대시보드', 'cage/cage-dashboard.php', 'fas fa-home', NULL, 1, 1, 1, 0, '2025-10-21 01:41:44'),
(5, 2, '케이지 관리', 'cage/cage-management.php', 'fas fa-th', NULL, 1, 4, 1, 0, '2025-10-23 05:37:17'),
(6, 3, '윤리 대시보드', 'ethics/ethics-dashboard.php', 'fas fa-balance-scale', NULL, 1, 1, 1, 0, '2025-10-21 01:41:44'),
(7, 4, '일반 대시보드', 'general/general-dashboard.php', 'fas fa-chart-line', NULL, 1, 1, 1, 0, '2025-10-21 01:41:44'),
(8, 5, '로그아웃', 'auth/logout.php', 'fas fa-sign-out-alt', NULL, 1, 1, 1, 1, '2025-10-21 01:41:44'),
(14, 1, '건물 관리', 'admin/building-management.php', 'fa-solid fa-building', NULL, 1, 4, 1, 0, '2025-10-22 08:20:50'),
(15, 1, '룸 관리', 'admin/room-management.php', 'fa-solid fa-house', NULL, 1, 5, 1, 0, '2025-10-23 01:31:01'),
(16, 2, '랙 관리', 'cage/rack-management.php', 'fa-solid fa-layer-group', NULL, 1, 2, 1, 0, '2025-10-23 02:39:01'),
(17, 2, '동물실험승인번호 관리', 'cage/lacuc-management.php', 'fa-solid fa-file-lines', NULL, 1, 3, 1, 0, '2025-10-23 06:11:01');

-- --------------------------------------------------------

--
-- 테이블 구조 `MESSAGES`
--

CREATE TABLE `MESSAGES` (
  `MSG_SENDER_UID` int(11) NOT NULL COMMENT '발신자 UID. 발신자 UID',
  `MT_UID` int(11) NOT NULL COMMENT '스레드 UID. 스레드 UID',
  `MSG_UID` int(11) NOT NULL COMMENT '메시지 UID',
  `MSG_CONTENT` text DEFAULT NULL COMMENT '메시지 내용. 메시지 내용',
  `MSG_REG_DT` datetime NOT NULL COMMENT '메시지 등록일'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='개별 메시지';

-- --------------------------------------------------------

--
-- 테이블 구조 `MESSAGE_ATTACHMENTS`
--

CREATE TABLE `MESSAGE_ATTACHMENTS` (
  `MSG_UID` int(11) NOT NULL COMMENT '메시지 UID. 메시지 UID',
  `MA_UID` int(11) NOT NULL COMMENT '첨부파일 고유번호. 첨부파일 고유번호',
  `MA_ORIGINAL_FILENAME` varchar(255) DEFAULT NULL COMMENT '원본 파일명. 원본 파일명',
  `MA_FILE_PATH` varchar(255) DEFAULT NULL COMMENT '저장된 파일 경로. 저장된 파일 경로',
  `MA_FILE_SIZE` int(11) DEFAULT NULL COMMENT '파일 크기 (bytes). 파일 크기 (bytes)',
  `MA_REG_DT` datetime NOT NULL COMMENT '업로드 시간. 업로드 시간'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- 테이블 구조 `MESSAGE_RECIPIENTS`
--

CREATE TABLE `MESSAGE_RECIPIENTS` (
  `MSG_RECIPIENT_UID` int(11) NOT NULL COMMENT '이용자UID(수신UID). 수신자 UID',
  `MSG_UID` int(11) NOT NULL COMMENT '메시지 UID. 메시지 UID',
  `READ_DT` datetime DEFAULT NULL COMMENT '읽은 시간. 읽은 시간'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='메시지 수신자 정보';

-- --------------------------------------------------------

--
-- 테이블 구조 `MESSAGE_THREADS`
--

CREATE TABLE `MESSAGE_THREADS` (
  `MT_UID` int(11) NOT NULL COMMENT '스레드 UID',
  `MT_SUBJECT` varchar(255) NOT NULL COMMENT '메시지 제목. 메시지 제목 (최초 메시지 내용)',
  `MT_REG_DT` datetime NOT NULL COMMENT '메시지 등록일'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='메시지 스레드';

-- --------------------------------------------------------

--
-- 테이블 구조 `MOUSE_CAGE`
--

CREATE TABLE `MOUSE_CAGE` (
  `CRK_UID` int(11) DEFAULT NULL COMMENT '랙고유번호',
  `MC_UID` int(11) NOT NULL COMMENT '케이지고유번호',
  `MC_ID` varchar(50) DEFAULT NULL COMMENT '케이지 번호',
  `MC_NAME` varchar(50) DEFAULT NULL COMMENT '케이지_명칭',
  `MC_MAX` varchar(50) DEFAULT NULL COMMENT '최대수용마우스',
  `MC_USE` char(1) DEFAULT NULL COMMENT '사용여부',
  `MC_REG_DT` varchar(14) DEFAULT NULL COMMENT '케이지생성일',
  `MC_EDT_DT` varchar(14) DEFAULT NULL COMMENT '케이지수정일'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='케이지 - 케이지 분배 관리자';

-- --------------------------------------------------------

--
-- 테이블 구조 `MOUSE_LEVEL_CATE`
--

CREATE TABLE `MOUSE_LEVEL_CATE` (
  `ML_UID` int(11) NOT NULL COMMENT '직책고유번호',
  `ML_TITLE` varchar(100) DEFAULT NULL COMMENT '직책명',
  `ML_USE` int(11) DEFAULT NULL COMMENT '사용여부',
  `ML_SQNC` int(11) DEFAULT NULL COMMENT '순서'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='이용자 직책 - 최고관리자';

--
-- 테이블의 덤프 데이터 `MOUSE_LEVEL_CATE`
--

INSERT INTO `MOUSE_LEVEL_CATE` (`ML_UID`, `ML_TITLE`, `ML_USE`, `ML_SQNC`) VALUES
(1, 'ADMIN', 0, 0),
(2, '케이지관리자', 0, 0),
(3, '윤리관리자', 0, 0),
(4, '일반사용자', 0, 0);

-- --------------------------------------------------------

--
-- 테이블 구조 `MOUSE_USERS`
--

CREATE TABLE `MOUSE_USERS` (
  `ML_UID` int(11) DEFAULT NULL COMMENT '이용자 직책',
  `MU_UID` int(11) NOT NULL COMMENT '이용자고유번호',
  `MU_ID` varchar(50) DEFAULT NULL COMMENT '이용자아이디',
  `MU_NAME` varchar(100) DEFAULT NULL COMMENT '사용자 이름',
  `MU_PW` varchar(100) DEFAULT NULL COMMENT '이용자비번',
  `MU_EMAIL` varchar(100) DEFAULT NULL COMMENT '이용자이메일',
  `MU_TEL` varchar(14) DEFAULT NULL COMMENT '이용자 일번전화',
  `MU_MP` varchar(14) DEFAULT NULL COMMENT '이용자 핸드폰',
  `MU_STTS` int(11) DEFAULT NULL COMMENT '이용자상태',
  `MU_REG_DT` datetime DEFAULT NULL COMMENT '등록일',
  `MU_EDT_DT` datetime DEFAULT NULL COMMENT '수정일',
  `MU_LAST_LOGIN` varchar(14) DEFAULT NULL COMMENT '마지막로그인',
  `MU_IP` varchar(20) DEFAULT NULL COMMENT 'IP',
  `MU_ADMIN` int(11) DEFAULT NULL COMMENT '최고관리자',
  `MU_CAGE` int(11) DEFAULT NULL COMMENT '케이지분배관리자',
  `MU_ETHICS` int(11) DEFAULT NULL COMMENT '윤리관리자',
  `MU_GENERAL` int(11) DEFAULT NULL COMMENT '일반사용자'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='이용자';

--
-- 테이블의 덤프 데이터 `MOUSE_USERS`
--

INSERT INTO `MOUSE_USERS` (`ML_UID`, `MU_UID`, `MU_ID`, `MU_NAME`, `MU_PW`, `MU_EMAIL`, `MU_TEL`, `MU_MP`, `MU_STTS`, `MU_REG_DT`, `MU_EDT_DT`, `MU_LAST_LOGIN`, `MU_IP`, `MU_ADMIN`, `MU_CAGE`, `MU_ETHICS`, `MU_GENERAL`) VALUES
(1, 3, 'admin', '양희재', '81dc9bdb52d04dc20036dbd8313ed055', 'yangmo9497@naver.com', '01089067066', '01089067066', 1, '2025-10-21 11:58:11', '2025-10-21 11:58:11', NULL, '1.222.20.182', 1, 0, 0, 0),
(2, 4, 'cage', '케이지관리자', '81dc9bdb52d04dc20036dbd8313ed055', 'yangmo9497@naver.com', '01089067066', '01089067066', 1, '2025-10-21 13:04:16', '2025-10-21 13:04:16', NULL, '1.222.20.182', 0, 1, 0, 0),
(4, 5, 'user', '일반사용자1', '$2y$10$C3AlpWkZrdwsD21pQsj3nOGMV24Tm14FAsqHOE/8o4/qAnQmj7xtO', 'yangmo9497@naver.com', '01089067066', '01089067066', 1, '2025-10-21 13:04:51', '2025-10-21 14:06:13', NULL, '1.222.20.182', 0, 0, 0, 1),
(3, 6, 'ethics', '윤리관리자', '$2y$10$atUkCl.u6Szd3fyXRolcpOie7cGXjpYP1tNq2qPUY5x1YWoVybW6W', 'yangmo9497@naver.com', '01089067066', '01089067066', 1, '2025-10-21 13:06:39', '2025-10-21 13:06:39', NULL, '1.222.20.182', 0, 0, 1, 0);

-- --------------------------------------------------------

--
-- 테이블 구조 `ROLE_MENU_PERMISSIONS`
--

CREATE TABLE `ROLE_MENU_PERMISSIONS` (
  `PERMISSION_ID` int(11) NOT NULL,
  `ROLE_ID` int(11) DEFAULT NULL,
  `MENU_ID` int(11) DEFAULT NULL,
  `CAN_VIEW` tinyint(1) DEFAULT 0,
  `CAN_CREATE` tinyint(1) DEFAULT 0,
  `CAN_UPDATE` tinyint(1) DEFAULT 0,
  `CAN_DELETE` tinyint(1) DEFAULT 0,
  `CREATED_AT` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- 테이블 구조 `SMS_RECEIVER`
--

CREATE TABLE `SMS_RECEIVER` (
  `SSL_UID` int(11) DEFAULT NULL COMMENT '문자발송 UID',
  `SR_UID` int(11) NOT NULL COMMENT '문자수신 UID',
  `SR_MU_UID` int(11) DEFAULT NULL COMMENT '사용자UID_수신자UID',
  `SR_FLAG` int(11) DEFAULT NULL COMMENT '발송여부',
  `SR_OK` int(11) DEFAULT NULL COMMENT '수신여부'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='문자수신자';

-- --------------------------------------------------------

--
-- 테이블 구조 `SMS_SEND_LOG`
--

CREATE TABLE `SMS_SEND_LOG` (
  `SSL_UID` int(11) NOT NULL COMMENT '문자발송UID',
  `SSL_BODY` text DEFAULT NULL COMMENT '내용',
  `SSL_SEND_DT` varchar(50) NOT NULL COMMENT '발송일시',
  `SSL_MU_UID` int(11) DEFAULT NULL COMMENT '사용자UID_발송자',
  `SSL_CNT` int(11) DEFAULT NULL COMMENT '발송건수',
  `SSL_IP` varchar(50) DEFAULT NULL COMMENT '발송 IP',
  `SSL_SUCC` int(11) DEFAULT NULL COMMENT '발송성공',
  `SSL_FAIL` int(11) DEFAULT NULL COMMENT '발송실패'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 덤프된 테이블의 인덱스
--

--
-- 테이블의 인덱스 `ACTIVITY_LOG_DATA`
--
ALTER TABLE `ACTIVITY_LOG_DATA`
  ADD PRIMARY KEY (`AL_UID`);

--
-- 테이블의 인덱스 `CATE_BUILDING`
--
ALTER TABLE `CATE_BUILDING`
  ADD PRIMARY KEY (`CB_UID`),
  ADD KEY `idx_cate_building_name` (`CB_NAME`),
  ADD KEY `idx_cate_building_use` (`CB_USE`);

--
-- 테이블의 인덱스 `CATE_RACK`
--
ALTER TABLE `CATE_RACK`
  ADD PRIMARY KEY (`CRK_UID`),
  ADD KEY `idx_cate_rack_room` (`CR_UID`),
  ADD KEY `idx_cate_rack_name` (`CRK_NAME`),
  ADD KEY `idx_cate_rack_use` (`CRK_USE`);

--
-- 테이블의 인덱스 `CATE_ROOM`
--
ALTER TABLE `CATE_ROOM`
  ADD PRIMARY KEY (`CR_UID`),
  ADD KEY `idx_cate_room_building` (`CB_UID`),
  ADD KEY `idx_cate_room_name` (`CR_NAME`),
  ADD KEY `idx_cate_room_use` (`CR_USE`);

--
-- 테이블의 인덱스 `EMAIL_RECIVER`
--
ALTER TABLE `EMAIL_RECIVER`
  ADD PRIMARY KEY (`ER_UID`);

--
-- 테이블의 인덱스 `EMAIL_SEND_LOG`
--
ALTER TABLE `EMAIL_SEND_LOG`
  ADD PRIMARY KEY (`ESL_UID`);

--
-- 테이블의 인덱스 `IACUC_CAGE`
--
ALTER TABLE `IACUC_CAGE`
  ADD PRIMARY KEY (`IC_UID`);

--
-- 테이블의 인덱스 `IACUC_CAGE_ANIMAL`
--
ALTER TABLE `IACUC_CAGE_ANIMAL`
  ADD PRIMARY KEY (`IA_UID`);

--
-- 테이블의 인덱스 `IACUC_CAGE_WORK`
--
ALTER TABLE `IACUC_CAGE_WORK`
  ADD PRIMARY KEY (`IW_UID`);

--
-- 테이블의 인덱스 `IACUC_MASTER`
--
ALTER TABLE `IACUC_MASTER`
  ADD PRIMARY KEY (`IM_UID`);

--
-- 테이블의 인덱스 `IACUC_USERS`
--
ALTER TABLE `IACUC_USERS`
  ADD PRIMARY KEY (`IU_UID`);

--
-- 테이블의 인덱스 `IACUC_WORK_CATE`
--
ALTER TABLE `IACUC_WORK_CATE`
  ADD PRIMARY KEY (`WC_UID`);

--
-- 테이블의 인덱스 `MENU_CATEGORIES`
--
ALTER TABLE `MENU_CATEGORIES`
  ADD PRIMARY KEY (`CATEGORY_ID`);

--
-- 테이블의 인덱스 `MENU_ITEMS`
--
ALTER TABLE `MENU_ITEMS`
  ADD PRIMARY KEY (`MENU_ID`),
  ADD KEY `CATEGORY_ID` (`CATEGORY_ID`),
  ADD KEY `PARENT_MENU_ID` (`PARENT_MENU_ID`);

--
-- 테이블의 인덱스 `MESSAGES`
--
ALTER TABLE `MESSAGES`
  ADD PRIMARY KEY (`MSG_UID`);

--
-- 테이블의 인덱스 `MESSAGE_ATTACHMENTS`
--
ALTER TABLE `MESSAGE_ATTACHMENTS`
  ADD PRIMARY KEY (`MA_UID`);

--
-- 테이블의 인덱스 `MESSAGE_RECIPIENTS`
--
ALTER TABLE `MESSAGE_RECIPIENTS`
  ADD PRIMARY KEY (`MSG_RECIPIENT_UID`,`MSG_UID`);

--
-- 테이블의 인덱스 `MESSAGE_THREADS`
--
ALTER TABLE `MESSAGE_THREADS`
  ADD PRIMARY KEY (`MT_UID`);

--
-- 테이블의 인덱스 `MOUSE_CAGE`
--
ALTER TABLE `MOUSE_CAGE`
  ADD PRIMARY KEY (`MC_UID`),
  ADD KEY `idx_mouse_cage_rack` (`CRK_UID`),
  ADD KEY `idx_mouse_cage_id` (`MC_ID`),
  ADD KEY `idx_mouse_cage_use` (`MC_USE`);

--
-- 테이블의 인덱스 `MOUSE_LEVEL_CATE`
--
ALTER TABLE `MOUSE_LEVEL_CATE`
  ADD PRIMARY KEY (`ML_UID`);

--
-- 테이블의 인덱스 `MOUSE_USERS`
--
ALTER TABLE `MOUSE_USERS`
  ADD PRIMARY KEY (`MU_UID`);

--
-- 테이블의 인덱스 `ROLE_MENU_PERMISSIONS`
--
ALTER TABLE `ROLE_MENU_PERMISSIONS`
  ADD PRIMARY KEY (`PERMISSION_ID`),
  ADD UNIQUE KEY `unique_role_menu` (`ROLE_ID`,`MENU_ID`),
  ADD KEY `MENU_ID` (`MENU_ID`);

--
-- 테이블의 인덱스 `SMS_RECEIVER`
--
ALTER TABLE `SMS_RECEIVER`
  ADD PRIMARY KEY (`SR_UID`);

--
-- 테이블의 인덱스 `SMS_SEND_LOG`
--
ALTER TABLE `SMS_SEND_LOG`
  ADD PRIMARY KEY (`SSL_UID`);

--
-- 덤프된 테이블의 AUTO_INCREMENT
--

--
-- 테이블의 AUTO_INCREMENT `ACTIVITY_LOG_DATA`
--
ALTER TABLE `ACTIVITY_LOG_DATA`
  MODIFY `AL_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '활동로그고유번호';

--
-- 테이블의 AUTO_INCREMENT `CATE_BUILDING`
--
ALTER TABLE `CATE_BUILDING`
  MODIFY `CB_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '건물 코드', AUTO_INCREMENT=4;

--
-- 테이블의 AUTO_INCREMENT `CATE_RACK`
--
ALTER TABLE `CATE_RACK`
  MODIFY `CRK_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '랙고유번호', AUTO_INCREMENT=6;

--
-- 테이블의 AUTO_INCREMENT `CATE_ROOM`
--
ALTER TABLE `CATE_ROOM`
  MODIFY `CR_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '룸_코드', AUTO_INCREMENT=3;

--
-- 테이블의 AUTO_INCREMENT `EMAIL_RECIVER`
--
ALTER TABLE `EMAIL_RECIVER`
  MODIFY `ER_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '메일수신UID';

--
-- 테이블의 AUTO_INCREMENT `EMAIL_SEND_LOG`
--
ALTER TABLE `EMAIL_SEND_LOG`
  MODIFY `ESL_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '메일발송UID';

--
-- 테이블의 AUTO_INCREMENT `IACUC_CAGE`
--
ALTER TABLE `IACUC_CAGE`
  MODIFY `IC_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '실사용케이지고유번호';

--
-- 테이블의 AUTO_INCREMENT `IACUC_CAGE_ANIMAL`
--
ALTER TABLE `IACUC_CAGE_ANIMAL`
  MODIFY `IA_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '케이지동물고유번호';

--
-- 테이블의 AUTO_INCREMENT `IACUC_CAGE_WORK`
--
ALTER TABLE `IACUC_CAGE_WORK`
  MODIFY `IW_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '케이지작업고유번호';

--
-- 테이블의 AUTO_INCREMENT `IACUC_MASTER`
--
ALTER TABLE `IACUC_MASTER`
  MODIFY `IM_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '동물실험승인고유번호';

--
-- 테이블의 AUTO_INCREMENT `IACUC_USERS`
--
ALTER TABLE `IACUC_USERS`
  MODIFY `IU_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '연구원목록고유번호';

--
-- 테이블의 AUTO_INCREMENT `IACUC_WORK_CATE`
--
ALTER TABLE `IACUC_WORK_CATE`
  MODIFY `WC_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '작업종류고유번호';

--
-- 테이블의 AUTO_INCREMENT `MENU_CATEGORIES`
--
ALTER TABLE `MENU_CATEGORIES`
  MODIFY `CATEGORY_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- 테이블의 AUTO_INCREMENT `MENU_ITEMS`
--
ALTER TABLE `MENU_ITEMS`
  MODIFY `MENU_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- 테이블의 AUTO_INCREMENT `MESSAGES`
--
ALTER TABLE `MESSAGES`
  MODIFY `MSG_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '메시지 UID';

--
-- 테이블의 AUTO_INCREMENT `MESSAGE_ATTACHMENTS`
--
ALTER TABLE `MESSAGE_ATTACHMENTS`
  MODIFY `MA_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '첨부파일 고유번호. 첨부파일 고유번호';

--
-- 테이블의 AUTO_INCREMENT `MESSAGE_THREADS`
--
ALTER TABLE `MESSAGE_THREADS`
  MODIFY `MT_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '스레드 UID';

--
-- 테이블의 AUTO_INCREMENT `MOUSE_CAGE`
--
ALTER TABLE `MOUSE_CAGE`
  MODIFY `MC_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '케이지고유번호';

--
-- 테이블의 AUTO_INCREMENT `MOUSE_LEVEL_CATE`
--
ALTER TABLE `MOUSE_LEVEL_CATE`
  MODIFY `ML_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '직책고유번호', AUTO_INCREMENT=5;

--
-- 테이블의 AUTO_INCREMENT `MOUSE_USERS`
--
ALTER TABLE `MOUSE_USERS`
  MODIFY `MU_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '이용자고유번호', AUTO_INCREMENT=9;

--
-- 테이블의 AUTO_INCREMENT `ROLE_MENU_PERMISSIONS`
--
ALTER TABLE `ROLE_MENU_PERMISSIONS`
  MODIFY `PERMISSION_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- 테이블의 AUTO_INCREMENT `SMS_RECEIVER`
--
ALTER TABLE `SMS_RECEIVER`
  MODIFY `SR_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '문자수신 UID';

--
-- 테이블의 AUTO_INCREMENT `SMS_SEND_LOG`
--
ALTER TABLE `SMS_SEND_LOG`
  MODIFY `SSL_UID` int(11) NOT NULL AUTO_INCREMENT COMMENT '문자발송UID';

--
-- 덤프된 테이블의 제약사항
--

--
-- 테이블의 제약사항 `MENU_ITEMS`
--
ALTER TABLE `MENU_ITEMS`
  ADD CONSTRAINT `MENU_ITEMS_ibfk_1` FOREIGN KEY (`CATEGORY_ID`) REFERENCES `MENU_CATEGORIES` (`CATEGORY_ID`),
  ADD CONSTRAINT `MENU_ITEMS_ibfk_2` FOREIGN KEY (`PARENT_MENU_ID`) REFERENCES `MENU_ITEMS` (`MENU_ID`);

--
-- 테이블의 제약사항 `ROLE_MENU_PERMISSIONS`
--
ALTER TABLE `ROLE_MENU_PERMISSIONS`
  ADD CONSTRAINT `ROLE_MENU_PERMISSIONS_ibfk_1` FOREIGN KEY (`ROLE_ID`) REFERENCES `USER_ROLES` (`ROLE_ID`),
  ADD CONSTRAINT `ROLE_MENU_PERMISSIONS_ibfk_2` FOREIGN KEY (`MENU_ID`) REFERENCES `MENU_ITEMS` (`MENU_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
